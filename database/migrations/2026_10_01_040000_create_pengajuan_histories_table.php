<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pengajuan_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajuan_id')->constrained('pengajuans')->onDelete('cascade');
            $table->string('status', 50);
            $table->text('keterangan')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // Migrasikan riwayat status yang sudah ada dari tabel pengajuans
        $pengajuans = DB::table('pengajuans')
            ->leftJoin('users as pemohon', 'pengajuans.user_id', '=', 'pemohon.id')
            ->select('pengajuans.*', 'pemohon.nama as nama_pemohon')
            ->get();

        foreach ($pengajuans as $p) {
            $pemohonNama = $p->nama_pemohon ?: 'Staff';
            $createdAt = $p->created_at ?: now();

            // 1. Pengajuan Dibuat
            DB::table('pengajuan_histories')->insert([
                'pengajuan_id' => $p->id,
                'status' => 'Pengajuan Dibuat',
                'keterangan' => 'Dibuat oleh ' . $pemohonNama,
                'user_id' => $p->user_id,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            // 2. Menunggu Verifikasi
            $menungguTime = Carbon::parse($createdAt)->addSeconds(5);
            DB::table('pengajuan_histories')->insert([
                'pengajuan_id' => $p->id,
                'status' => 'Menunggu Verifikasi',
                'keterangan' => 'Menunggu persetujuan Admin',
                'user_id' => $p->user_id,
                'created_at' => $menungguTime,
                'updated_at' => $menungguTime,
            ]);

            // 3. Approval / Proses / Tolak jika ada
            if (!empty($p->approved_at)) {
                $statusText = 'Disetujui (Approved)';
                $keterangan = 'Disetujui oleh Administrator. Bukti laporan pembayaran siap dicetak.';

                if ($p->status === 'Diproses') {
                    $statusText = 'Sedang Diproses';
                    $keterangan = 'Diproses ke Kasir / Bank. ' . ($p->catatan_admin ? 'Catatan: ' . $p->catatan_admin : '');
                } elseif ($p->status === 'Ditolak') {
                    $statusText = 'Ditolak';
                    $keterangan = 'Ditolak oleh Administrator. Alasan: ' . ($p->catatan_admin ?: 'Tidak memenuhi syarat');
                } elseif (!empty($p->catatan_admin)) {
                    $keterangan = $p->catatan_admin;
                }

                DB::table('pengajuan_histories')->insert([
                    'pengajuan_id' => $p->id,
                    'status' => $statusText,
                    'keterangan' => trim($keterangan),
                    'user_id' => $p->approved_by,
                    'created_at' => $p->approved_at,
                    'updated_at' => $p->approved_at,
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuan_histories');
    }
};
