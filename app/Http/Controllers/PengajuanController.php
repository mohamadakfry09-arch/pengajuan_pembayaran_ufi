<?php

namespace App\Http\Controllers;

use App\Models\JenisTransaksi;
use App\Models\Pengajuan;
use App\Models\PengajuanDetail;
use App\Models\PengajuanHistory;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PengajuanController extends Controller
{
    /**
     * Tampilkan daftar pengajuan pembayaran (Mockup 4)
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Pengajuan::with(['user', 'details'])->latest();

        // Jika Staff, tampilkan pengajuannya sendiri
        if (!$user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        // Filter Pencarian Menyeluruh (No. Pengajuan, No. PO, Pemohon, Jenis, Status, Nominal, dll.)
        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            // Bersihkan format nominal jika user mengetik angka atau format uang (misal: "2.500.000" atau "Rp 500.000")
            $numericSearch = preg_replace('/[^0-9]/', '', $search);

            $query->where(function ($q) use ($search, $numericSearch) {
                $q->where('no_pengajuan', 'like', "%{$search}%")
                  ->orWhere('kode_transaksi', 'like', "%{$search}%")
                  ->orWhere('jenis', 'like', "%{$search}%")
                  ->orWhere('status', 'like', "%{$search}%")
                  ->orWhere('catatan_admin', 'like', "%{$search}%")
                  ->orWhereDate('tanggal', 'like', "%{$search}%");

                if (!empty($numericSearch) && is_numeric($numericSearch)) {
                    $q->orWhere('nominal', 'like', "%{$numericSearch}%");
                }

                // Cari berdasarkan Pemohon / User
                $q->orWhereHas('user', function ($uq) use ($search) {
                    $uq->where('nama', 'like', "%{$search}%")
                       ->orWhere('username', 'like', "%{$search}%");
                });

                // Cari di detail transaksi (No. PO, Keterangan, Ekspedisi, Pick Up/Drop, Metode)
                $q->orWhereHas('details', function ($dq) use ($search, $numericSearch) {
                    $dq->where('no_po', 'like', "%{$search}%")
                       ->orWhere('keterangan', 'like', "%{$search}%")
                       ->orWhere('ekspedisi', 'like', "%{$search}%")
                       ->orWhere('pick_up_drop', 'like', "%{$search}%")
                       ->orWhere('metode', 'like', "%{$search}%")
                       ->orWhere('kode_transaksi', 'like', "%{$search}%");

                    if (!empty($numericSearch) && is_numeric($numericSearch)) {
                        $dq->orWhere('nominal', 'like', "%{$numericSearch}%");
                    }
                });
            });
        }

        // Live / AJAX Search JSON Endpoint
        if ($request->ajax() || $request->has('live')) {
            $results = $query->take(8)->get()->map(function ($p) {
                $poList = $p->details->pluck('no_po')->filter()->implode(', ');
                return [
                    'id' => $p->id,
                    'no_pengajuan' => $p->no_pengajuan,
                    'jenis' => $p->jenis,
                    'tanggal' => Carbon::parse($p->tanggal)->format('d/m/Y'),
                    'nominal' => 'Rp ' . number_format($p->nominal, 0, ',', '.'),
                    'status' => $p->status,
                    'no_po' => $poList ?: '-',
                    'pemohon' => $p->user->nama ?? '-',
                    'url' => route('pengajuan.show', $p->id),
                    'cetak_url' => route('pengajuan.cetak', $p->id),
                ];
            });

            return response()->json([
                'success' => true,
                'count' => $results->count(),
                'data' => $results,
            ]);
        }

        // Filter Status
        if ($request->filled('status') && $request->input('status') !== 'Semua Status') {
            $statusInput = $request->input('status');
            if (in_array($statusInput, ['Selesai', 'Approved', 'Disetujui'])) {
                $query->whereIn('status', ['Selesai', 'Approved', 'Disetujui']);
            } elseif (in_array($statusInput, ['Menunggu', 'Pending'])) {
                $query->whereIn('status', ['Menunggu', 'Pending']);
            } elseif (in_array($statusInput, ['Diproses', 'Proses'])) {
                $query->whereIn('status', ['Diproses', 'Proses']);
            } else {
                $query->where('status', $statusInput);
            }
        }

        $pengajuans = $query->paginate(6)->withQueryString();

        return view('pengajuan.index', compact('pengajuans', 'user'));
    }

    /**
     * Tampilkan formulir pengajuan baru (Mockup 3)
     */
    public function create()
    {
        $jenisTransaksis = JenisTransaksi::all();
        $today = Carbon::now()->format('Y-m-d');
        
        return view('pengajuan.create', compact('jenisTransaksis', 'today'));
    }

    /**
     * Simpan pengajuan pembayaran baru beserta detail transaksi
     */
    public function store(Request $request)
    {
        $request->validate([
            'jenis' => 'required|in:Online,Offline',
            'tanggal' => 'required|date',
            'kode_transaksi' => 'required|string',
            'items' => 'required|array|min:1',
            'items.*.no_po' => 'required|string',
            'items.*.nominal' => 'required|numeric|min:0',
            'dokumen_pendukung' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ], [
            'jenis.required' => 'Pilih jenis pengajuan (Online atau Offline).',
            'tanggal.required' => 'Tanggal pengajuan wajib diisi.',
            'kode_transaksi.required' => 'Pilih kode jenis transaksi.',
            'items.required' => 'Minimal tambahkan satu item transaksi.',
            'items.*.no_po.required' => 'Nomor PO wajib diisi.',
            'items.*.nominal.required' => 'Nominal item transaksi wajib diisi.',
            'dokumen_pendukung.mimes' => 'Dokumen pendukung harus berformat PDF, JPG, atau PNG.',
            'dokumen_pendukung.max' => 'Ukuran dokumen pendukung maksimal 2 MB.',
        ]);

        DB::beginTransaction();
        try {
            // Buat nomor pengajuan otomatis unik (contoh: 0108-2026)
            $year = Carbon::parse($request->tanggal)->format('Y');
            $countThisYear = Pengajuan::whereYear('tanggal', $year)->count() + 1;
            $noPengajuan = sprintf('%04d-%s', 100 + $countThisYear, $year);

            // Cek keunikan
            while (Pengajuan::where('no_pengajuan', $noPengajuan)->exists()) {
                $countThisYear++;
                $noPengajuan = sprintf('%04d-%s', 100 + $countThisYear, $year);
            }

            // Hitung total nominal dari item-item transaksi
            $totalNominal = 0;
            foreach ($request->items as $item) {
                $totalNominal += floatval($item['nominal'] ?? 0);
            }

            $dokumenPath = null;
            if ($request->hasFile('dokumen_pendukung')) {
                $dokumenPath = $request->file('dokumen_pendukung')->store('dokumen_pengajuan', 'local');
            }

            $pengajuan = Pengajuan::create([
                'no_pengajuan' => $noPengajuan,
                'jenis' => $request->jenis,
                'tanggal' => $request->tanggal,
                'kode_transaksi' => $request->kode_transaksi,
                'nominal' => $totalNominal > 0 ? $totalNominal : floatval($request->nominal ?? 0),
                'dokumen_pendukung' => $dokumenPath,
                'status' => 'Menunggu',
                'user_id' => Auth::id(),
            ]);

            foreach ($request->items as $item) {
                PengajuanDetail::create([
                    'pengajuan_id' => $pengajuan->id,
                    'no_po' => $item['no_po'],
                    'pick_up_drop' => $item['pick_up_drop'] ?? null,
                    'keterangan' => $item['keterangan'] ?? (!empty($item['pick_up_drop']) ? 'Pengiriman ' . $item['pick_up_drop'] : 'Operasional Pembayaran'),
                    'ekspedisi' => $item['ekspedisi'] ?? '-',
                    'metode' => $item['metode'] ?? ($request->jenis === 'Online' ? 'TRANSFER' : 'TUNAI'),
                    'kode_transaksi' => $item['kode_transaksi'] ?? $request->kode_transaksi,
                    'nominal' => floatval($item['nominal']),
                ]);
            }

            // Catat Riwayat Status Awal
            $pemohonNama = Auth::user()->nama ?? 'Staff';
            PengajuanHistory::create([
                'pengajuan_id' => $pengajuan->id,
                'status' => 'Pengajuan Dibuat',
                'keterangan' => 'Dibuat oleh ' . $pemohonNama,
                'user_id' => Auth::id(),
            ]);

            PengajuanHistory::create([
                'pengajuan_id' => $pengajuan->id,
                'status' => 'Menunggu Verifikasi',
                'keterangan' => 'Menunggu persetujuan Admin',
                'user_id' => Auth::id(),
            ]);

            DB::commit();

            return redirect()->route('pengajuan.index')
                ->with('success', "Pengajuan #{$noPengajuan} berhasil disimpan dan dikirim ke Admin untuk verifikasi.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal menyimpan pengajuan: ' . $e->getMessage());
        }
    }

    /**
     * Tampilkan detail pengajuan (Mockup 8)
     */
    public function show($id)
    {
        $pengajuan = Pengajuan::with(['user', 'details', 'approver', 'histories.user'])->findOrFail($id);
        $user = Auth::user();

        // Otorisasi: Staff hanya boleh melihat pengajuan miliknya, Admin bisa melihat semua
        if (!$user->isAdmin() && $pengajuan->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses ke pengajuan ini.');
        }

        return view('pengajuan.show', compact('pengajuan', 'user'));
    }

    /**
     * Tampilkan formulir edit pengajuan (khusus pengajuan berstatus Ditolak)
     */
    public function edit($id)
    {
        $pengajuan = Pengajuan::with(['user', 'details', 'histories'])->findOrFail($id);
        $user = Auth::user();

        // Otorisasi: Staff hanya boleh mengedit pengajuannya sendiri, Admin boleh mengedit semua
        if (!$user->isAdmin() && $pengajuan->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengedit pengajuan ini.');
        }

        // Hanya pengajuan yang berstatus Ditolak yang dapat diedit (atau Admin jika dibutuhkan)
        if (!$pengajuan->isRejected() && !$user->isAdmin()) {
            return redirect()->route('pengajuan.show', $pengajuan->id)
                ->with('error', 'Hanya pengajuan dengan status Ditolak yang dapat diedit dan diajukan ulang.');
        }

        $jenisTransaksis = JenisTransaksi::all();

        return view('pengajuan.edit', compact('pengajuan', 'jenisTransaksis', 'user'));
    }

    /**
     * Simpan pembaruan pengajuan (edit) dan ajukan ulang ke status Menunggu Verifikasi
     * Riwayat status penolakan sebelumnya tetap tersimpan di tabel pengajuan_histories
     */
    public function update(Request $request, $id)
    {
        $pengajuan = Pengajuan::with(['details', 'histories'])->findOrFail($id);
        $user = Auth::user();

        // Otorisasi
        if (!$user->isAdmin() && $pengajuan->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengedit pengajuan ini.');
        }

        if (!$pengajuan->isRejected() && !$user->isAdmin()) {
            return redirect()->route('pengajuan.show', $pengajuan->id)
                ->with('error', 'Hanya pengajuan berstatus Ditolak yang dapat diperbarui.');
        }

        $request->validate([
            'jenis' => 'required|in:Online,Offline',
            'tanggal' => 'required|date',
            'kode_transaksi' => 'required|string',
            'items' => 'required|array|min:1',
            'items.*.no_po' => 'required|string',
            'items.*.nominal' => 'required|numeric|min:0',
            'dokumen_pendukung' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ], [
            'jenis.required' => 'Pilih jenis pengajuan (Online atau Offline).',
            'tanggal.required' => 'Tanggal pengajuan wajib diisi.',
            'kode_transaksi.required' => 'Pilih kode jenis transaksi.',
            'items.required' => 'Minimal tambahkan satu item transaksi.',
            'items.*.no_po.required' => 'Nomor PO wajib diisi.',
            'items.*.nominal.required' => 'Nominal item transaksi wajib diisi.',
            'dokumen_pendukung.mimes' => 'Dokumen pendukung harus berformat PDF, JPG, atau PNG.',
            'dokumen_pendukung.max' => 'Ukuran dokumen pendukung maksimal 2 MB.',
        ]);

        DB::beginTransaction();
        try {
            // Hitung total nominal dari item-item transaksi
            $totalNominal = 0;
            foreach ($request->items as $item) {
                $totalNominal += floatval($item['nominal'] ?? 0);
            }

            // Simpan catatan penolakan lama sebagai referensi jika perlu
            $oldCatatan = $pengajuan->catatan_admin;

            $dokumenPath = $pengajuan->dokumen_pendukung;
            if ($request->hasFile('dokumen_pendukung')) {
                if ($dokumenPath && Storage::disk('local')->exists($dokumenPath)) {
                    Storage::disk('local')->delete($dokumenPath);
                }
                $dokumenPath = $request->file('dokumen_pendukung')->store('dokumen_pengajuan', 'local');
            }

            // Perbarui data pengajuan: Status diubah kembali ke 'Menunggu' agar Admin dapat memverifikasi ulang
            // Catatan admin di-reset pada baris pengajuan utama, namun riwayat penolakan sebelumnya TETAP AMAN di pengajuan_histories
            $pengajuan->update([
                'jenis' => $request->jenis,
                'tanggal' => $request->tanggal,
                'kode_transaksi' => $request->kode_transaksi,
                'nominal' => $totalNominal > 0 ? $totalNominal : floatval($request->nominal ?? 0),
                'dokumen_pendukung' => $dokumenPath,
                'status' => 'Menunggu',
                'catatan_admin' => null, // Reset untuk putaran review baru
                'approved_at' => null,
                'approved_by' => null,
            ]);

            // Ganti rincian detail transaksi
            $pengajuan->details()->delete();

            foreach ($request->items as $item) {
                PengajuanDetail::create([
                    'pengajuan_id' => $pengajuan->id,
                    'no_po' => $item['no_po'],
                    'pick_up_drop' => $item['pick_up_drop'] ?? null,
                    'keterangan' => $item['keterangan'] ?? (!empty($item['pick_up_drop']) ? 'Pengiriman ' . $item['pick_up_drop'] : 'Operasional Pembayaran'),
                    'ekspedisi' => $item['ekspedisi'] ?? '-',
                    'metode' => $item['metode'] ?? ($request->jenis === 'Online' ? 'TRANSFER' : 'TUNAI'),
                    'kode_transaksi' => $item['kode_transaksi'] ?? $request->kode_transaksi,
                    'nominal' => floatval($item['nominal']),
                ]);
            }

            // Catat ke Riwayat Status (Audit Trail)
            // 1. Pengajuan Direvisi
            PengajuanHistory::create([
                'pengajuan_id' => $pengajuan->id,
                'status' => 'Pengajuan Direvisi',
                'keterangan' => 'Pengajuan diperbarui dan diajukan ulang oleh ' . ($user->nama ?? 'Staff'),
                'user_id' => $user->id,
            ]);

            // 2. Menunggu Verifikasi Kembali
            PengajuanHistory::create([
                'pengajuan_id' => $pengajuan->id,
                'status' => 'Menunggu Verifikasi',
                'keterangan' => 'Menunggu persetujuan Admin kembali setelah perbaikan',
                'user_id' => $user->id,
            ]);

            DB::commit();

            return redirect()->route('pengajuan.show', $pengajuan->id)
                ->with('success', "Pengajuan #{$pengajuan->no_pengajuan} berhasil diperbarui dan dikirim ulang untuk diverifikasi Admin.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal memperbarui pengajuan: ' . $e->getMessage());
        }
    }

    /**
     * Ubah status pengajuan menjadi Sedang Diproses (Kasir / Bank)
     */
    public function proses(Request $request, $id)
    {
        $pengajuan = Pengajuan::findOrFail($id);
        $user = Auth::user();

        $catatan = $request->input('catatan_admin') ?: 'Pengajuan telah diperiksa dan sedang dalam antrean proses kasir/bank.';

        $pengajuan->update([
            'status' => 'Diproses',
            'catatan_admin' => $catatan,
            'approved_at' => Carbon::now(),
            'approved_by' => $user ? $user->id : 1,
        ]);

        // Catat ke Riwayat Status
        PengajuanHistory::create([
            'pengajuan_id' => $pengajuan->id,
            'status' => 'Sedang Diproses',
            'keterangan' => 'Pengajuan diproses ke Kasir / Bank. ' . ($catatan ? 'Catatan: ' . $catatan : ''),
            'user_id' => $user ? $user->id : 1,
        ]);

        $message = "Pengajuan #{$pengajuan->no_pengajuan} berhasil diperbarui menjadi Sedang Diproses (Kasir/Bank).";

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'status' => 'Diproses',
            ]);
        }

        return redirect()->back()->with('success', $message);
    }

    /**
     * Setujui pengajuan pembayaran (Approve)
     */
    public function approve(Request $request, $id)
    {
        $pengajuan = Pengajuan::findOrFail($id);
        $user = Auth::user();

        $catatan = $request->input('catatan_admin') ?: 'Pengajuan telah disetujui dan pembayaran berhasil diproses.';

        $pengajuan->update([
            'status' => 'Selesai', // Selesai / Approved
            'catatan_admin' => $catatan,
            'approved_at' => Carbon::now(),
            'approved_by' => $user ? $user->id : 1,
        ]);

        // Catat ke Riwayat Status
        PengajuanHistory::create([
            'pengajuan_id' => $pengajuan->id,
            'status' => 'Disetujui (Approved)',
            'keterangan' => 'Disetujui oleh Administrator. ' . ($catatan ?: 'Bukti laporan pembayaran siap dicetak.'),
            'user_id' => $user ? $user->id : 1,
        ]);

        $message = "Pengajuan #{$pengajuan->no_pengajuan} berhasil disetujui (Approved). Tombol Cetak Bukti/Laporan sekarang aktif!";

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'status' => 'Selesai',
            ]);
        }

        return redirect()->back()->with('success', $message);
    }

    /**
     * Tolak pengajuan pembayaran (Reject)
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'catatan_admin' => 'required|string|min:3',
        ], [
            'catatan_admin.required' => 'Mohon sertakan alasan penolakan.',
        ]);

        $pengajuan = Pengajuan::findOrFail($id);
        $user = Auth::user();

        $alasan = $request->input('catatan_admin');

        $pengajuan->update([
            'status' => 'Ditolak',
            'catatan_admin' => $alasan,
            'approved_at' => Carbon::now(),
            'approved_by' => $user ? $user->id : 1,
        ]);

        // Catat ke Riwayat Status
        PengajuanHistory::create([
            'pengajuan_id' => $pengajuan->id,
            'status' => 'Ditolak',
            'keterangan' => 'Ditolak oleh Administrator. Alasan: ' . $alasan,
            'user_id' => $user ? $user->id : 1,
        ]);

        $message = "Pengajuan #{$pengajuan->no_pengajuan} telah ditolak.";

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'status' => 'Ditolak',
            ]);
        }

        return redirect()->back()->with('success', $message);
    }

    /**
     * Cetak Bukti / Laporan Pengajuan Pembayaran (Khusus yang Approved / Selesai)
     */
    public function cetak($id)
    {
        $pengajuan = Pengajuan::with(['user', 'details', 'approver'])->findOrFail($id);
        $user = Auth::user();

        if (!$user->isAdmin() && $pengajuan->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses untuk mencetak pengajuan ini.');
        }

        // Hanya pengajuan yang disetujui yang dapat dicetak
        if (!$pengajuan->isApproved() && !$user->isAdmin()) {
            return redirect()->route('pengajuan.show', $pengajuan->id)
                ->with('error', 'Laporan / Bukti hanya dapat dicetak setelah pengajuan disetujui (Approved) oleh Admin.');
        }

        $terbilang = $this->terbilang($pengajuan->nominal) . ' Rupiah';

        return view('pengajuan.cetak', compact('pengajuan', 'terbilang'));
    }

    /**
     * Lihat / unduh dokumen pendukung privat (hanya pemilik pengajuan & Admin)
     */
    public function dokumen($id)
    {
        $pengajuan = Pengajuan::findOrFail($id);
        $user = Auth::user();

        if (!$user->isAdmin() && $pengajuan->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses untuk membuka dokumen pengajuan ini.');
        }

        if (!$pengajuan->dokumen_pendukung || !Storage::disk('local')->exists($pengajuan->dokumen_pendukung)) {
            abort(404, 'Dokumen pendukung tidak ditemukan.');
        }

        return Storage::disk('local')->response($pengajuan->dokumen_pendukung);
    }

    /**
     * Helper konversi angka nominal ke teks terbilang bahasa Indonesia
     */
    private function terbilang($nilai)
    {
        $nilai = abs($nilai);
        $huruf = ["", "Satu", "Dua", "Tiga", "Empat", "Lima", "Enam", "Tujuh", "Delapan", "Sembilan", "Sepuluh", "Sebelas"];
        $bagi = "";

        if ($nilai < 12) {
            $bagi = " " . $huruf[$nilai];
        } else if ($nilai < 20) {
            $bagi = $this->terbilang($nilai - 10) . " Belas";
        } else if ($nilai < 100) {
            $bagi = $this->terbilang(floor($nilai / 10)) . " Puluh" . $this->terbilang($nilai % 10);
        } else if ($nilai < 200) {
            $bagi = " Seratus" . $this->terbilang($nilai - 100);
        } else if ($nilai < 1000) {
            $bagi = $this->terbilang(floor($nilai / 100)) . " Ratus" . $this->terbilang($nilai % 100);
        } else if ($nilai < 2000) {
            $bagi = " Seribu" . $this->terbilang($nilai - 1000);
        } else if ($nilai < 1000000) {
            $bagi = $this->terbilang(floor($nilai / 1000)) . " Ribu" . $this->terbilang($nilai % 1000);
        } else if ($nilai < 1000000000) {
            $bagi = $this->terbilang(floor($nilai / 1000000)) . " Juta" . $this->terbilang($nilai % 1000000);
        } else if ($nilai < 1000000000000) {
            $bagi = $this->terbilang(floor($nilai / 1000000000)) . " Milyar" . $this->terbilang(fmod($nilai, 1000000000));
        } else {
            $bagi = "Jumlah terlalu besar";
        }

        return trim($bagi);
    }
}
