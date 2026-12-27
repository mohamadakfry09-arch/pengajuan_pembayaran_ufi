<?php

namespace App\Http\Controllers;

use App\Models\KasKecil;
use App\Models\Pengajuan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman dashboard ringkasan (Mockup 2 untuk Staff, Mockup 5 untuk Admin)
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            // Data untuk Admin
            $totalPengajuan = Pengajuan::count();
            $menunggu = Pengajuan::whereIn('status', ['Menunggu', 'Pending'])->count();
            $diproses = Pengajuan::whereIn('status', ['Diproses', 'Proses'])->count();
            $selesai = Pengajuan::whereIn('status', ['Selesai', 'Approved', 'Disetujui'])->count();
            $ditolak = Pengajuan::where('status', 'Ditolak')->count();
            $totalNominal = Pengajuan::whereIn('status', ['Selesai', 'Approved', 'Disetujui'])->sum('nominal');
            $latestPengajuans = Pengajuan::with('user')->latest()->take(6)->get();

            // Pilihan Tahun untuk Grafik: Diawali dengan 2026
            $startYear = 2026;
            $currentYear = (int) Carbon::now()->format('Y');
            $selectedYear = (int) $request->get('tahun', $startYear);

            // Ambil tahun dari transaksi riil yang >= 2026 (kompatibel MySQL, PostgreSQL, & SQLite)
            $dbYears = Pengajuan::whereNotNull('tanggal')
                ->pluck('tanggal')
                ->map(fn($d) => (int) Carbon::parse($d)->format('Y'))
                ->filter(fn($y) => $y >= $startYear)
                ->unique()
                ->values()
                ->toArray();

            // Sediakan daftar tahun dimulai dari 2026 hingga 2030
            $futureYears = range($startYear, max(2030, (int) Carbon::now()->format('Y') + 2));
            $availableYears = array_values(array_unique(array_merge([$startYear], $dbYears, $futureYears)));
            sort($availableYears); // Urutan dimulai dari 2026, 2027, 2028, 2029, 2030

            // Data grafik bulanan untuk Admin (Jan - Des) MURNI DARI DATA INPUT TRANSAKSI RIIL
            $chartLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

            $onlineMonthly = [];
            $offlineMonthly = [];
            $monthlyCounts = [];

            for ($m = 1; $m <= 12; $m++) {
                $dbOnline = Pengajuan::whereYear('tanggal', $selectedYear)
                    ->whereMonth('tanggal', $m)
                    ->where('jenis', 'Online')
                    ->count();

                $dbOffline = Pengajuan::whereYear('tanggal', $selectedYear)
                    ->whereMonth('tanggal', $m)
                    ->where('jenis', 'Offline')
                    ->count();

                $onlineMonthly[] = $dbOnline;
                $offlineMonthly[] = $dbOffline;
                $monthlyCounts[] = $dbOnline + $dbOffline;
            }

            $totalTahun = array_sum($monthlyCounts);
            $activeMonths = array_filter($monthlyCounts, fn($c) => $c > 0);
            $avgPerBulan = count($activeMonths) > 0 ? round($totalTahun / count($activeMonths), 1) : 0;
            
            $currentMonth = (int) Carbon::now()->format('m');
            $bulanAktifCount = ($selectedYear === $currentYear) ? ($monthlyCounts[$currentMonth - 1] ?? 0) : (!empty($monthlyCounts) ? max($monthlyCounts) : 0);

            return view('dashboard', compact(
                'user',
                'totalPengajuan',
                'menunggu',
                'diproses',
                'selesai',
                'ditolak',
                'totalNominal',
                'latestPengajuans',
                'chartLabels',
                'selectedYear',
                'availableYears',
                'onlineMonthly',
                'offlineMonthly',
                'monthlyCounts',
                'totalTahun',
                'avgPerBulan',
                'bulanAktifCount'
            ));
        } else {
            // Data untuk Staff
            $totalPengajuan = Pengajuan::where('user_id', $user->id)->count();
            $menunggu = Pengajuan::where('user_id', $user->id)->whereIn('status', ['Menunggu', 'Pending'])->count();
            $diproses = Pengajuan::where('user_id', $user->id)->whereIn('status', ['Diproses', 'Proses'])->count();
            $selesai = Pengajuan::where('user_id', $user->id)->whereIn('status', ['Selesai', 'Approved', 'Disetujui'])->count();
            $ditolak = Pengajuan::where('user_id', $user->id)->where('status', 'Ditolak')->count();
            $totalNominal = Pengajuan::where('user_id', $user->id)->whereIn('status', ['Selesai', 'Approved', 'Disetujui'])->sum('nominal');
            $latestPengajuans = Pengajuan::where('user_id', $user->id)->latest()->take(6)->get();

            // Hitung jenis pengajuan Online vs Offline untuk Donut Chart
            $onlineCount = Pengajuan::where('user_id', $user->id)->where('jenis', 'Online')->count();
            $offlineCount = Pengajuan::where('user_id', $user->id)->where('jenis', 'Offline')->count();

            // Fallback jika belum ada data agar donut chart tetap tampil cantik sesuai mockup
            if ($onlineCount === 0 && $offlineCount === 0) {
                $onlineCount = 7;
                $offlineCount = 5;
            }

            return view('dashboard', compact(
                'user',
                'totalPengajuan',
                'menunggu',
                'diproses',
                'selesai',
                'ditolak',
                'totalNominal',
                'latestPengajuans',
                'onlineCount',
                'offlineCount'
            ));
        }
    }
}
