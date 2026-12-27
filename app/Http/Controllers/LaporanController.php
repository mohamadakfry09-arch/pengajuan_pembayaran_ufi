<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanController extends Controller
{
    /**
     * Resolusi rentang tanggal berdasarkan parameter request (Tanggal, Hari Ini, Per Bulan, Custom)
     */
    private function resolveDateRange(Request $request): array
    {
        $periode = $request->input('periode');

        // 1. Opsi filter Tanggal spesifik (bisa pilih tanggal berapa saja)
        if ($request->filled('tanggal')) {
            $date = Carbon::parse($request->input('tanggal'))->locale('id');
            $startDate = $date->format('Y-m-d');
            $endDate = $date->format('Y-m-d');
            $periode = 'tanggal';
            $periodeText = $date->isoFormat('D MMMM Y');
        } elseif ($periode === 'hari_ini') {
            $startDate = Carbon::now()->format('Y-m-d');
            $endDate = Carbon::now()->format('Y-m-d');
            $periode = 'tanggal';
            $periodeText = Carbon::now()->locale('id')->isoFormat('D MMMM Y');
        } elseif ($periode === 'bulan_ini') {
            $startDate = Carbon::now()->startOfMonth()->format('Y-m-d');
            $endDate = Carbon::now()->endOfMonth()->format('Y-m-d');
            $periodeText = Carbon::now()->locale('id')->isoFormat('MMMM Y');
        } elseif ($periode === 'semua') {
            $startDate = Carbon::create(2020, 1, 1)->format('Y-m-d');
            $endDate = Carbon::now()->endOfYear()->format('Y-m-d');
            $periodeText = 'Semua Transaksi';
        } elseif ($request->filled('month_year')) {
            try {
                $mDate = Carbon::createFromFormat('Y-m', $request->input('month_year'))->locale('id');
                $startDate = $mDate->copy()->startOfMonth()->format('Y-m-d');
                $endDate = $mDate->copy()->endOfMonth()->format('Y-m-d');
                $periode = 'per_bulan';
                $periodeText = $mDate->isoFormat('MMMM Y');
            } catch (\Exception $e) {
                $startDate = Carbon::now()->startOfMonth()->format('Y-m-d');
                $endDate = Carbon::now()->endOfMonth()->format('Y-m-d');
                $periodeText = Carbon::now()->locale('id')->isoFormat('MMMM Y');
            }
        } elseif ($request->filled('start_date') && $request->filled('end_date')) {
            $startDate = $request->input('start_date');
            $endDate = $request->input('end_date');
            if ($startDate === $endDate) {
                $periode = 'tanggal';
                $periodeText = Carbon::parse($startDate)->locale('id')->isoFormat('D MMMM Y');
            } elseif (Carbon::parse($startDate)->format('Y-m-01') === $startDate && Carbon::parse($endDate)->format('Y-m-t') === $endDate && Carbon::parse($startDate)->format('Y-m') === Carbon::parse($endDate)->format('Y-m')) {
                $periodeText = 'Bulan ' . Carbon::parse($startDate)->locale('id')->isoFormat('MMMM Y');
            } else {
                $periodeText = Carbon::parse($startDate)->locale('id')->isoFormat('D MMMM Y') . ' s/d ' . Carbon::parse($endDate)->locale('id')->isoFormat('D MMMM Y');
            }
        } else {
            // Default: rentang dari awal tahun hingga akhir bulan berjalan
            $startDate = Carbon::now()->startOfYear()->format('Y-m-d');
            $endDate = Carbon::now()->endOfMonth()->format('Y-m-d');
            $periodeText = Carbon::parse($startDate)->locale('id')->isoFormat('D MMMM Y') . ' s/d ' . Carbon::parse($endDate)->locale('id')->isoFormat('D MMMM Y');
        }

        return [$startDate, $endDate, $periode, $periodeText];
    }

    /**
     * Tampilkan Halaman Laporan Pengajuan Pembayaran (Mockup 9)
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        [$startDate, $endDate, $periode, $periodeText] = $this->resolveDateRange($request);

        $query = Pengajuan::with(['user', 'details'])
            ->whereBetween('tanggal', [$startDate, $endDate]);

        // Jika Staff, tampilkan pengajuan miliknya saja
        if (!$user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        $allPengajuans = $query->orderBy('tanggal', 'desc')->get();

        // Metrik Ringkasan
        $totalPengajuan = $allPengajuans->count();
        $totalNominal = $allPengajuans->sum('nominal');
        $totalSelesai = $allPengajuans->where('status', 'Selesai')->count();
        $totalDalamProses = $allPengajuans->whereIn('status', ['Menunggu', 'Diproses'])->count();

        // Rekapitulasi Jenis Pengajuan (Online vs Offline)
        $onlineCount = $allPengajuans->where('jenis', 'Online')->count();
        $onlineNominal = $allPengajuans->where('jenis', 'Online')->sum('nominal');

        $offlineCount = $allPengajuans->where('jenis', 'Offline')->count();
        $offlineNominal = $allPengajuans->where('jenis', 'Offline')->sum('nominal');

        return view('laporan.index', compact(
            'user',
            'startDate',
            'endDate',
            'periode',
            'periodeText',
            'totalPengajuan',
            'totalNominal',
            'totalSelesai',
            'totalDalamProses',
            'onlineCount',
            'onlineNominal',
            'offlineCount',
            'offlineNominal',
            'allPengajuans'
        ));
    }

    /**
     * Halaman Cetak Laporan Rekapitulasi (Print View)
     */
    public function cetak(Request $request)
    {
        $user = Auth::user();
        [$startDate, $endDate, $periode, $periodeText] = $this->resolveDateRange($request);

        $query = Pengajuan::with(['user', 'details', 'approver'])
            ->whereBetween('tanggal', [$startDate, $endDate]);

        if (!$user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        $pengajuans = $query->orderBy('tanggal', 'desc')->get();

        $totalNominal = $pengajuans->sum('nominal');
        $onlineNominal = $pengajuans->where('jenis', 'Online')->sum('nominal');
        $offlineNominal = $pengajuans->where('jenis', 'Offline')->sum('nominal');

        return view('laporan.cetak', compact(
            'user',
            'startDate',
            'endDate',
            'periode',
            'periodeText',
            'pengajuans',
            'totalNominal',
            'onlineNominal',
            'offlineNominal'
        ));
    }
}
