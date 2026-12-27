@extends('layouts.app')

@section('title', $user->isAdmin() ? 'Dashboard Administrator' : 'Dashboard Staff')

@push('styles')
<style>
    /* ================= DASHBOARD HERO BANNER (MAROON & WHITE) ================= */
    .dashboard-hero {
        background: linear-gradient(135deg, #4c0519 0%, #700c2a 50%, #881337 100%);
        border-radius: var(--radius-xl);
        padding: 30px 36px;
        margin-bottom: 28px;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        box-shadow: 0 12px 28px -5px rgba(136, 19, 55, 0.3), 0 8px 10px -6px rgba(136, 19, 55, 0.15);
        border: 1px solid rgba(255, 255, 255, 0.15);
        position: relative;
        overflow: hidden;
    }

    .dashboard-hero::before {
        content: "";
        position: absolute;
        top: -60px;
        right: -60px;
        width: 240px;
        height: 240px;
        background: radial-gradient(circle, rgba(251, 113, 133, 0.3) 0%, rgba(251, 113, 133, 0) 70%);
        border-radius: 50%;
        pointer-events: none;
    }

    .hero-badge-live {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 700;
        color: #fecdd3;
        margin-bottom: 10px;
    }

    .hero-title {
        font-size: 24px;
        font-weight: 800;
        letter-spacing: -0.4px;
        color: #ffffff;
        margin-bottom: 6px;
    }

    .hero-subtitle {
        font-size: 13.5px;
        color: #fecdd3;
        max-width: 580px;
        line-height: 1.5;
    }

    .hero-action-group {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-shrink: 0;
    }

    .btn-hero-primary {
        background: #ffffff;
        color: #881337;
        border: none;
        padding: 11px 22px;
        border-radius: var(--radius-sm);
        font-size: 13.5px;
        font-weight: 800;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.25);
        transition: var(--transition);
    }

    .btn-hero-primary:hover {
        background: #fff1f2;
        color: #700c2a;
        transform: translateY(-2px);
        box-shadow: 0 8px 22px rgba(0, 0, 0, 0.3);
    }

    .btn-hero-outline {
        background: rgba(255, 255, 255, 0.12);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.25);
        padding: 11px 20px;
        border-radius: var(--radius-sm);
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: var(--transition);
        backdrop-filter: blur(8px);
    }

    .btn-hero-outline:hover {
        background: rgba(255, 255, 255, 0.2);
        border-color: rgba(255, 255, 255, 0.4);
        transform: translateY(-1px);
    }

    /* ================= STAT CARDS ================= */
    .stat-cards-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 28px;
    }

    .stat-card {
        background: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-lg);
        padding: 22px 24px;
        box-shadow: var(--shadow-sm);
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        transition: all 0.25s ease;
        position: relative;
        overflow: hidden;
        text-decoration: none;
        color: inherit;
        cursor: pointer;
    }

    .stat-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3.5px;
    }

    .stat-card-blue::before {
        background: linear-gradient(90deg, #881337, #e11d48);
    }

    .stat-card-green::before {
        background: linear-gradient(90deg, #10b981, #34d399);
    }

    .stat-card-orange::before {
        background: linear-gradient(90deg, #f59e0b, #fbbf24);
    }

    .stat-card-purple::before {
        background: linear-gradient(90deg, #881337, #be123c);
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px -6px rgba(0, 0, 0, 0.12), 0 4px 8px -4px rgba(0, 0, 0, 0.06);
        border-color: rgba(136, 19, 55, 0.28);
    }

    .stat-card:hover .stat-icon-box {
        transform: scale(1.1);
    }

    .stat-card:hover .stat-card-trend i.fa-arrow-right {
        transform: translateX(3px);
    }

    .stat-card-title {
        font-size: 12.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: var(--text-muted);
        margin-bottom: 8px;
    }

    .stat-card-value {
        font-family: 'Roboto Mono', 'Consolas', monospace;
        font-size: 34px;
        font-weight: 800;
        color: var(--text-dark);
        line-height: 1;
        margin-bottom: 12px;
        font-feature-settings: 'tnum';
        letter-spacing: -0.5px;
    }

    .stat-card-trend {
        font-size: 12px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 8px;
        border-radius: 6px;
        background: #f1f5f9;
        color: #475569;
        transition: all 0.2s ease;
    }

    .stat-card-trend i.fa-arrow-right {
        transition: transform 0.2s ease;
    }

    .stat-icon-box {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
        transition: transform 0.25s ease;
    }

    .icon-box-blue {
        background: #fff1f2;
        color: #881337;
        box-shadow: 0 4px 10px rgba(136, 19, 55, 0.15);
    }

    .icon-box-green {
        background: #ecfdf5;
        color: #059669;
        box-shadow: 0 4px 10px rgba(5, 150, 105, 0.15);
    }

    .icon-box-orange {
        background: #fffbeb;
        color: #d97706;
        box-shadow: 0 4px 10px rgba(217, 119, 6, 0.15);
    }

    .icon-box-purple {
        background: #f5f3ff;
        color: #7c3aed;
        box-shadow: 0 4px 10px rgba(124, 58, 237, 0.15);
    }

    /* ================= MAIN GRID ================= */
    .dashboard-main-grid {
        display: grid;
        grid-template-columns: 1.8fr 1fr;
        gap: 24px;
    }

    .dashboard-card {
        background: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: var(--transition);
    }

    .dashboard-card:hover {
        box-shadow: var(--shadow-md);
    }

    .dashboard-card-header {
        padding: 20px 24px;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #fafbfc;
    }

    .dashboard-card-title {
        font-size: 15px;
        font-weight: 700;
        color: var(--text-dark);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .dashboard-card-title i {
        color: var(--primary);
    }

    .dashboard-card-body {
        padding: 24px;
        flex: 1;
    }

    /* Tables */
    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }

    .data-table th {
        background: #f8fafc;
        padding: 12px 18px;
        font-weight: 700;
        color: #475569;
        font-size: 11.5px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 1px solid var(--border-color);
    }

    .data-table td {
        padding: 14px 18px;
        border-bottom: 1px solid #f1f5f9;
        color: #334155;
    }

    .data-table tbody tr:hover {
        background: #f8fafc;
    }

    .data-table tbody tr:last-child td {
        border-bottom: none;
    }

    .nominal-badge {
        font-weight: 700;
        color: var(--text-dark);
        font-feature-settings: 'tnum';
        font-size: 13.5px;
    }

    .card-footer-action {
        padding: 14px 24px;
        background: #fafbfc;
        border-top: 1px solid var(--border-color);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .card-footer-action a {
        font-size: 13px;
        font-weight: 700;
        color: var(--primary);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: var(--transition);
    }

    .card-footer-action a:hover {
        gap: 10px;
        color: var(--primary-hover);
    }

    /* Modern Dashboard Chart Styles */
    .chart-legend-wrap {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .chart-legend-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 11.5px;
        font-weight: 600;
        color: #475569;
        padding: 4px 10px;
        background: #ffffff;
        border-radius: 6px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 1px 2px rgba(0,0,0,0.03);
    }

    .legend-color-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        display: inline-block;
    }

    .legend-offline .legend-color-dot {
        background: #881337;
        box-shadow: 0 0 0 2px rgba(136, 19, 55, 0.2);
    }

    .legend-online .legend-color-dot {
        background: #e11d48;
        box-shadow: 0 0 0 2px rgba(225, 29, 72, 0.2);
    }

    .badge-year-chip {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 11.5px;
        font-weight: 700;
        color: #881337;
        background: #fff1f2;
        padding: 4px 10px;
        border-radius: 6px;
        border: 1px solid #fecdd3;
    }

    .year-select-box {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        background: #ffffff;
        border: 1.5px solid #fecdd3;
        border-radius: 8px;
        box-shadow: 0 1px 3px rgba(136, 19, 55, 0.06);
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .year-select-box:hover,
    .year-select-box:focus-within {
        border-color: #881337;
        box-shadow: 0 0 0 3px rgba(136, 19, 55, 0.12);
        background: #fff5f6;
    }

    .year-select-input {
        border: none;
        background: transparent;
        font-size: 12px;
        font-weight: 700;
        color: #881337;
        cursor: pointer;
        outline: none;
        padding: 0;
        font-family: inherit;
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
    }

    .year-select-input option {
        color: #1e293b;
        background: #ffffff;
        font-weight: 600;
    }

    .chart-metrics-row {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
        margin-top: 16px;
        padding-top: 14px;
        border-top: 1px solid #f1f5f9;
    }

    .chart-metric-item {
        display: flex;
        flex-direction: column;
        padding: 9px 12px;
        background: #fafbfc;
        border-radius: 8px;
        border: 1px solid #f1e2e4;
        transition: all 0.2s ease;
    }

    .chart-metric-item:hover {
        background: #ffffff;
        border-color: #e2e8f0;
        box-shadow: 0 2px 6px rgba(0,0,0,0.04);
    }

    .metric-label {
        font-size: 11px;
        color: #64748b;
        font-weight: 600;
        margin-bottom: 2px;
    }

    .metric-val {
        font-size: 16px;
        font-weight: 800;
        color: #1e293b;
        font-family: 'Roboto Mono', monospace;
    }

    .metric-val small {
        font-size: 11px;
        font-weight: 600;
        color: #64748b;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .metric-val.highlight {
        color: #881337;
    }

    @media (max-width: 640px) {
        .chart-legend-wrap {
            display: none;
        }
        .chart-metrics-row {
            grid-template-columns: 1fr;
            gap: 8px;
        }
    }

    /* Empty State Component */
    .empty-state-card {
        text-align: center;
        padding: 48px 24px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .empty-state-icon-circle {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        background: #eff6ff;
        border: 2px dashed #93c5fd;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        color: var(--primary);
        margin-bottom: 18px;
    }

    .empty-state-title {
        font-size: 16px;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 6px;
    }

    .empty-state-desc {
        font-size: 13.5px;
        color: var(--text-muted);
        max-width: 420px;
        line-height: 1.5;
        margin-bottom: 20px;
    }

    /* Donut chart legend */
    .chart-container-donut {
        position: relative;
        height: 220px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .chart-legend-wrap {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin-top: 16px;
    }

    .legend-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 600;
        color: #475569;
    }

    .legend-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
    }

    .dot-online {
        background-color: #881337;
    }

    .dot-offline {
        background-color: #e11d48;
    }

    @media (max-width: 1150px) {
        .stat-cards-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .dashboard-main-grid {
            grid-template-columns: 1fr;
        }
        .dashboard-hero {
            flex-direction: column;
            align-items: flex-start;
        }
    }

    @media (max-width: 640px) {
        .stat-cards-grid {
            grid-template-columns: 1fr;
        }
        .hero-action-group {
            width: 100%;
            flex-direction: column;
        }
        .btn-hero-primary, .btn-hero-outline {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endpush

@section('content')
    <!-- Dashboard Hero Banner -->
    <div class="dashboard-hero">
        <div class="hero-content">
            <div class="hero-badge-live">
                <img src="{{ asset('images/logo-icon.png') }}" alt="Logo" style="height: 15px; width: auto; object-fit: contain; vertical-align: middle;">
                <span>UNIVERSAL FURNITURE INDUSTRIES</span>
            </div>
            @if ($user->isAdmin())
                <h1 class="hero-title">Dashboard Administrasi Keuangan</h1>
                <p class="hero-subtitle">
                    Portal Keuangan & Approval • Monitoring verifikasi, otorisasi, dan rekapitulasi pembayaran operasional.
                </p>
            @else
                <h1 class="hero-title">Dashboard Pengajuan Pembayaran</h1>
                <p class="hero-subtitle">
                    Portal Operasional Divisi Procurement • Pengajuan pembayaran operasional, monitoring transaksi, dan cetak voucher resmi.
                </p>
            @endif
        </div>
        
        <div class="hero-action-group">
            @if(Auth::user()->isStaff())
                <a href="{{ route('pengajuan.create') }}" class="btn-hero-primary">
                    <i class="fa-solid fa-file-circle-plus"></i>
                    <span>Buat Pengajuan</span>
                </a>
                <a href="{{ route('laporan.index', ['mode' => 'cetak']) }}" class="btn-hero-outline" title="Cetak Rekapitulasi Laporan">
                    <i class="fa-solid fa-print"></i>
                    <span>Cetak Laporan</span>
                </a>
            @else
                <a href="{{ route('laporan.index') }}" class="btn-hero-primary">
                    <i class="fa-solid fa-print"></i>
                    <span>Rekap Laporan</span>
                </a>
            @endif
            <a href="{{ route('pengajuan.index') }}" class="btn-hero-outline">
                <i class="fa-solid fa-folder-open"></i>
                <span>Data Pengajuan</span>
            </a>
        </div>
    </div>

    <!-- 4 Modern Stat Cards (Clickable to Filter Pengajuan) -->
    <div class="stat-cards-grid">
        <!-- Total Pengajuan -->
        <a href="{{ route('pengajuan.index') }}" class="stat-card stat-card-blue" title="Klik untuk melihat seluruh data pengajuan">
            <div>
                <div class="stat-card-title">Total Pengajuan</div>
                <div class="stat-card-value">{{ $totalPengajuan }}</div>
                <div class="stat-card-trend">
                    <i class="fa-solid fa-chart-simple" style="color: #881337;"></i>
                    <span>Total Keseluruhan</span>
                    <i class="fa-solid fa-arrow-right" style="font-size: 10px; margin-left: 3px; color: #881337;"></i>
                </div>
            </div>
            <div class="stat-icon-box icon-box-blue">
                <i class="fa-solid fa-folder-tree"></i>
            </div>
        </a>

        <!-- Menunggu Verifikasi -->
        <a href="{{ route('pengajuan.index', ['status' => 'Menunggu']) }}" class="stat-card stat-card-green" title="Klik untuk memfilter pengajuan Menunggu Verifikasi">
            <div>
                <div class="stat-card-title">Menunggu Verifikasi</div>
                <div class="stat-card-value" style="color: #059669;">{{ $menunggu }}</div>
                <div class="stat-card-trend">
                    <i class="fa-regular fa-clock" style="color: #059669;"></i>
                    <span>Perlu Tindakan</span>
                    <i class="fa-solid fa-arrow-right" style="font-size: 10px; margin-left: 3px; color: #059669;"></i>
                </div>
            </div>
            <div class="stat-icon-box icon-box-green">
                <i class="fa-solid fa-hourglass-half"></i>
            </div>
        </a>

        <!-- Proses Pembayaran -->
        <a href="{{ route('pengajuan.index', ['status' => 'Diproses']) }}" class="stat-card stat-card-orange" title="Klik untuk memfilter pengajuan Dalam Proses Pembayaran Kasir & Bank">
            <div>
                <div class="stat-card-title">Proses Pembayaran</div>
                <div class="stat-card-value" style="color: #d97706;">{{ $diproses }}</div>
                <div class="stat-card-trend">
                    <i class="fa-solid fa-money-bill-transfer" style="color: #d97706;"></i>
                    <span>Antrean Kasir / Bank</span>
                    <i class="fa-solid fa-arrow-right" style="font-size: 10px; margin-left: 3px; color: #d97706;"></i>
                </div>
            </div>
            <div class="stat-icon-box icon-box-orange">
                <i class="fa-solid fa-arrows-rotate"></i>
            </div>
        </a>

        <!-- Selesai (Approved) -->
        <a href="{{ route('pengajuan.index', ['status' => 'Selesai']) }}" class="stat-card stat-card-purple" title="Klik untuk memfilter pengajuan Selesai (Approved)">
            <div>
                <div class="stat-card-title">Selesai (Approved)</div>
                <div class="stat-card-value" style="color: #7c3aed;">{{ $selesai }}</div>
                <div class="stat-card-trend">
                    <i class="fa-regular fa-circle-check" style="color: #7c3aed;"></i>
                    <span>Tervalidasi Resmi</span>
                    <i class="fa-solid fa-arrow-right" style="font-size: 10px; margin-left: 3px; color: #7c3aed;"></i>
                </div>
            </div>
            <div class="stat-icon-box icon-box-purple">
                <i class="fa-solid fa-shield-check"></i>
            </div>
        </a>
    </div>

    <!-- Main Content Area -->
    @if ($user->isAdmin())
        {{-- ================= ADMIN DASHBOARD ================= --}}
        <div class="dashboard-main-grid">
            <!-- Left: Pengajuan per Bulan (Bar Chart) -->
            <div class="dashboard-card">
                <div class="dashboard-card-header">
                    <div>
                        <h2 class="dashboard-card-title">
                            <i class="fa-solid fa-chart-column"></i>
                            <span>Grafik Pengajuan per Bulan</span>
                        </h2>
                        <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 2px;">
                            Distribusi riil transaksi pengajuan kas operasional tahun {{ $selectedYear }}
                        </div>
                    </div>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <!-- Pilihan Tahun Dinamis -->
                        <form method="GET" action="{{ route('dashboard') }}" style="margin: 0;">
                            <label class="year-select-box" title="Klik untuk memilih tahun grafik">
                                <i class="fa-regular fa-calendar-days" style="color: var(--primary); font-size: 12px;"></i>
                                <select name="tahun" onchange="this.form.submit()" class="year-select-input">
                                    @foreach ($availableYears as $yr)
                                        <option value="{{ $yr }}" {{ $selectedYear == $yr ? 'selected' : '' }}>
                                            Tahun {{ $yr }}
                                        </option>
                                    @endforeach
                                </select>
                                <i class="fa-solid fa-chevron-down" style="font-size: 10px; color: #881337;"></i>
                            </label>
                        </form>
                    </div>
                </div>
                <div class="dashboard-card-body" style="padding-bottom: 16px;">
                    <!-- Legend Row -->
                    <div style="display: flex; justify-content: flex-end; margin-bottom: 10px;">
                        <div class="chart-legend-wrap">
                            <span class="chart-legend-badge legend-offline">
                                <span class="legend-color-dot"></span> Tunai Offline
                            </span>
                            <span class="chart-legend-badge legend-online">
                                <span class="legend-color-dot"></span> Tunai Online
                            </span>
                        </div>
                    </div>

                    <div style="height: 240px; position: relative;">
                        <canvas id="adminMonthlyChart"></canvas>
                    </div>

                    <!-- Mini Stat Metric Bar (Enterprise SaaS Feel) -->
                    <div class="chart-metrics-row">
                        <div class="chart-metric-item">
                            <span class="metric-label">Total Transaksi ({{ $selectedYear }})</span>
                            <span class="metric-val">{{ $totalTahun }} <small>Pengajuan</small></span>
                        </div>
                        <div class="chart-metric-item">
                            <span class="metric-label">Rata-Rata Bulanan Aktif</span>
                            <span class="metric-val">~{{ $avgPerBulan }} <small>/ Bulan</small></span>
                        </div>
                        <div class="chart-metric-item">
                            <span class="metric-label">{{ $selectedYear == date('Y') ? 'Bulan Berjalan (Sep)' : 'Bulan Tertinggi' }}</span>
                            <span class="metric-val highlight">{{ $bulanAktifCount }} <small>{{ $selectedYear == date('Y') ? 'Aktif' : 'Transaksi' }}</small></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Pengajuan Terbaru Approval Panel -->
            <div class="dashboard-card">
                <div class="dashboard-card-header">
                    <h2 class="dashboard-card-title">
                        <i class="fa-solid fa-bell"></i>
                        <span>Pengajuan Menunggu Approval</span>
                    </h2>
                    <a href="{{ route('pengajuan.index') }}" style="font-size: 12.5px; font-weight: 700; color: var(--primary); text-decoration: none;">Kelola Semua</a>
                </div>
                <div class="dashboard-card-body" style="padding: 0;">
                    @if ($latestPengajuans->count() > 0)
                        <div class="table-responsive">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>No. Pengajuan</th>
                                        <th>Tanggal</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($latestPengajuans as $p)
                                        <tr>
                                            <td>
                                                <a href="{{ route('pengajuan.show', $p->id) }}" style="color: var(--primary); font-weight: 700; text-decoration: none;">
                                                    {{ $p->no_pengajuan }}
                                                </a>
                                            </td>
                                            <td>{{ \Carbon\Carbon::parse($p->tanggal)->format('d/m/Y') }}</td>
                                            <td>
                                                @if (in_array($p->status, ['Selesai', 'Approved', 'Disetujui']))
                                                    <span class="status-badge status-selesai">Disetujui</span>
                                                @elseif ($p->status === 'Diproses')
                                                    <span class="status-badge status-diproses">Diproses</span>
                                                @elseif ($p->status === 'Menunggu')
                                                    <span class="status-badge status-menunggu">Menunggu</span>
                                                @else
                                                    <span class="status-badge status-ditolak">Ditolak</span>
                                                @endif
                                            </td>
                                            <td style="white-space: nowrap;">
                                                <div style="display: flex; align-items: center; gap: 6px;">
                                                    <a href="{{ route('pengajuan.show', $p->id) }}" class="btn-outline" style="padding: 5px 10px; font-size: 12px;" title="Lihat Detail Transaksi">
                                                        <span>Review</span>
                                                        <i class="fa-solid fa-arrow-right" style="font-size: 10px;"></i>
                                                    </a>
                                                    @if ($p->status === 'Menunggu')
                                                        <form action="{{ route('pengajuan.proses', $p->id) }}" method="POST" style="margin: 0; display: inline;" onsubmit="return confirm('Mulai proses pengajuan #{{ $p->no_pengajuan }} ke Kasir/Bank?')">
                                                            @csrf
                                                            <button type="submit" class="btn-outline" style="padding: 5px 8px; font-size: 12px; color: #d97706; background: #fffbeb; border-color: #fde68a;" title="Proses ke Kasir/Bank">
                                                                <i class="fa-solid fa-arrows-rotate"></i>
                                                                <span>Proses</span>
                                                            </button>
                                                        </form>
                                                        <form action="{{ route('pengajuan.approve', $p->id) }}" method="POST" style="margin: 0; display: inline;" onsubmit="return confirm('Setujui langsung pengajuan #{{ $p->no_pengajuan }}?')">
                                                            @csrf
                                                            <button type="submit" class="btn-success" style="padding: 5px 10px; font-size: 12px; border-radius: 6px;" title="Setujui Langsung (Approve)">
                                                                <i class="fa-solid fa-check"></i>
                                                                <span>Setujui</span>
                                                            </button>
                                                        </form>
                                                    @elseif ($p->status === 'Diproses')
                                                        <form action="{{ route('pengajuan.approve', $p->id) }}" method="POST" style="margin: 0; display: inline;" onsubmit="return confirm('Konfirmasi pembayaran selesai untuk pengajuan #{{ $p->no_pengajuan }}?')">
                                                            @csrf
                                                            <button type="submit" class="btn-success" style="padding: 5px 10px; font-size: 12px; border-radius: 6px;" title="Konfirmasi Selesai / Disetujui">
                                                                <i class="fa-solid fa-check-double"></i>
                                                                <span>Selesaikan</span>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="empty-state-card">
                            <div class="empty-state-icon-circle">
                                <i class="fa-regular fa-clipboard-check"></i>
                            </div>
                            <div class="empty-state-title">Semua Beres!</div>
                            <div class="empty-state-desc">Saat ini belum ada pengajuan baru yang menunggu verifikasi dari Admin.</div>
                        </div>
                    @endif
                </div>
                <div class="card-footer-action">
                    <span style="font-size: 12px; color: var(--text-muted);">Status Data: Terverifikasi</span>
                    <a href="{{ route('pengajuan.index') }}">
                        <span>Lihat Semua Data</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

    @else
        {{-- ================= STAFF DASHBOARD ================= --}}
        <div class="dashboard-main-grid">
            <!-- Left: Pengajuan Terbaru Table -->
            <div class="dashboard-card">
                <div class="dashboard-card-header">
                    <h2 class="dashboard-card-title">
                        <i class="fa-solid fa-list-check"></i>
                        <span>Pengajuan Pembayaran Terbaru</span>
                    </h2>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <a href="{{ route('laporan.index', ['mode' => 'cetak']) }}" class="btn-outline" style="padding: 6px 14px; font-size: 12.5px; background: #ffffff; color: #334155; border: 1.5px solid #cbd5e1;" title="Cetak Rekapitulasi Laporan">
                            <i class="fa-solid fa-print" style="color: var(--primary);"></i>
                            <span>Cetak Laporan</span>
                        </a>
                        <a href="{{ route('pengajuan.create') }}" class="btn-primary" style="padding: 6px 14px; font-size: 12.5px;">
                            <i class="fa-solid fa-plus"></i>
                            <span>Pengajuan Baru</span>
                        </a>
                    </div>
                </div>
                <div class="dashboard-card-body" style="padding: 0;">
                    @if ($latestPengajuans->count() > 0)
                        <div class="table-responsive">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>No. Pengajuan</th>
                                        <th>Tanggal</th>
                                        <th>Jenis</th>
                                        <th>Nominal</th>
                                        <th>Status</th>
                                        <th style="width: 80px; text-align: center;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($latestPengajuans as $index => $item)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>
                                                <a href="{{ route('pengajuan.show', $item->id) }}" style="color: var(--primary); font-weight: 700; text-decoration: none;">
                                                    {{ $item->no_pengajuan }}
                                                </a>
                                            </td>
                                            <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                                            <td>
                                                <span style="font-weight: 600; color: #1e293b;">
                                                    {{ $item->jenis }}
                                                </span>
                                            </td>
                                            <td class="nominal-badge">
                                                Rp {{ number_format($item->nominal, 0, ',', '.') }}
                                            </td>
                                            <td>
                                                @if (in_array($item->status, ['Selesai', 'Approved', 'Disetujui']))
                                                    <span class="status-badge status-selesai">Disetujui</span>
                                                @elseif ($item->status === 'Diproses')
                                                    <span class="status-badge status-diproses">Diproses</span>
                                                @elseif ($item->status === 'Menunggu')
                                                    <span class="status-badge status-menunggu">Menunggu</span>
                                                @else
                                                    <span class="status-badge status-ditolak">Ditolak</span>
                                                @endif
                                            </td>
                                            <td style="text-align: center; white-space: nowrap;">
                                                <a href="{{ route('pengajuan.show', $item->id) }}" class="btn-outline" style="padding: 4px 8px; font-size: 11.5px;" title="Lihat Detail">
                                                    <i class="fa-regular fa-eye"></i>
                                                </a>
                                                <a href="{{ route('pengajuan.cetak', $item->id) }}" target="_blank" class="btn-outline" style="padding: 4px 8px; font-size: 11.5px; color: #881337; background: #fff1f2; border-color: #fecdd3; margin-left: 3px;" title="Cetak Bukti Transaksi">
                                                    <i class="fa-solid fa-print"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <!-- Polished Empty State for Staff -->
                        <div class="empty-state-card">
                            <div class="empty-state-icon-circle">
                                <i class="fa-solid fa-file-invoice-dollar"></i>
                            </div>
                            <div class="empty-state-title">Belum Ada Pengajuan Pembayaran</div>
                            <div class="empty-state-desc">
                                Anda belum memiliki riwayat pengajuan pembayaran operasional. Mulai buat pengajuan baru untuk pembelian barang, operasional pabrik, atau ekspedisi.
                            </div>
                            <a href="{{ route('pengajuan.create') }}" class="btn-primary">
                                <i class="fa-solid fa-plus"></i>
                                <span>Buat Pengajuan Pertama</span>
                            </a>
                        </div>
                    @endif
                </div>
                <div class="card-footer-action">
                    <span style="font-size: 12px; color: var(--text-muted);">
                        Menampilkan {{ $latestPengajuans->count() }} data pengajuan terbaru
                    </span>
                    <a href="{{ route('pengajuan.index') }}">
                        <span>Lihat Semua Pengajuan</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- Right: Komposisi Donut Chart & Panel Cetak Laporan Cepat -->
            <div style="display: flex; flex-direction: column; gap: 20px;">
                <div class="dashboard-card">
                    <div class="dashboard-card-header">
                        <h2 class="dashboard-card-title">
                            <i class="fa-solid fa-chart-pie"></i>
                            <span>Komposisi Pengajuan</span>
                        </h2>
                        <span style="font-size: 11.5px; font-weight: 700; color: #64748b; background: #f1f5f9; padding: 2px 8px; border-radius: 4px;">Online vs Offline</span>
                    </div>
                    <div class="dashboard-card-body" style="display: flex; flex-direction: column; justify-content: center; align-items: center;">
                        @if ($totalPengajuan > 0)
                            <div class="chart-container-donut" style="width: 100%;">
                                <canvas id="staffDonutChart"></canvas>
                            </div>
                            <div class="chart-legend-wrap">
                                <div class="legend-item">
                                    <span class="legend-dot dot-online"></span>
                                    <span>Online (<strong>{{ $onlineCount }}</strong>)</span>
                                </div>
                                <div class="legend-item">
                                    <span class="legend-dot dot-offline"></span>
                                    <span>Offline (<strong>{{ $offlineCount }}</strong>)</span>
                                </div>
                            </div>
                        @else
                            <!-- Empty State for Chart -->
                            <div class="empty-state-card" style="padding: 30px 10px;">
                                <div style="width: 140px; height: 140px; border-radius: 50%; border: 12px solid #f1f5f9; border-top-color: #881337; display: flex; align-items: center; justify-content: center; margin-bottom: 16px;">
                                    <i class="fa-solid fa-chart-pie" style="font-size: 32px; color: #94a3b8;"></i>
                                </div>
                                <div class="empty-state-title" style="font-size: 14px;">Siap Merekam Data</div>
                                <div class="empty-state-desc" style="font-size: 12.5px; margin-bottom: 0;">
                                    Grafik rasio Online vs Offline akan muncul secara otomatis saat pengajuan dibuat.
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Panel Cetak Laporan Cepat Staff -->
                <div class="dashboard-card">
                    <div class="dashboard-card-header">
                        <h2 class="dashboard-card-title">
                            <i class="fa-solid fa-print" style="color: var(--primary);"></i>
                            <span>Cetak Laporan Pengajuan</span>
                        </h2>
                        <span style="font-size: 11px; font-weight: 700; color: #881337; background: #fff1f2; padding: 2px 8px; border-radius: 4px; border: 1px solid #fecdd3;">Staff Procurement</span>
                    </div>
                    <div class="dashboard-card-body" style="display: flex; flex-direction: column; gap: 12px;">
                        <p style="font-size: 12.5px; color: var(--text-muted); margin-bottom: 2px;">
                            Cetak atau ekspor rekapitulasi data transaksi pembayaran resmi PT Universal Furniture Industries:
                        </p>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                            <a href="{{ route('laporan.cetak', ['periode' => 'hari_ini']) }}" target="_blank" class="btn-outline" style="padding: 10px 12px; font-size: 12.5px; font-weight: 700; justify-content: center; background: #ffffff; border: 1.5px solid #cbd5e1; border-radius: 8px;">
                                <i class="fa-regular fa-clock" style="color: #881337;"></i>
                                <span>Cetak Hari Ini</span>
                            </a>
                            <a href="{{ route('laporan.cetak', ['periode' => 'bulan_ini']) }}" target="_blank" class="btn-outline" style="padding: 10px 12px; font-size: 12.5px; font-weight: 700; justify-content: center; background: #ffffff; border: 1.5px solid #cbd5e1; border-radius: 8px;">
                                <i class="fa-regular fa-calendar-days" style="color: #881337;"></i>
                                <span>Cetak Bulan Ini</span>
                            </a>
                        </div>

                        <a href="{{ route('laporan.index') }}" class="btn-primary" style="padding: 10px 14px; font-size: 13px; font-weight: 700; justify-content: center; border-radius: 8px; margin-top: 2px;">
                            <i class="fa-solid fa-file-invoice"></i>
                            <span>Buka Rekapitulasi Lengkap</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
<script>
    @if ($user->isAdmin())
        // Bar Chart Admin: Pengajuan per Bulan
        const ctxBar = document.getElementById('adminMonthlyChart');
        if (ctxBar) {
            new Chart(ctxBar.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                    datasets: [
                        {
                            label: 'Tunai Offline',
                            data: @json($offlineMonthly),
                            backgroundColor: '#881337',
                            hoverBackgroundColor: '#700c2a',
                            borderRadius: { topLeft: 5, topRight: 5, bottomLeft: 0, bottomRight: 0 },
                            barPercentage: 0.62,
                            categoryPercentage: 0.65,
                        },
                        {
                            label: 'Tunai Online',
                            data: @json($onlineMonthly),
                            backgroundColor: '#e11d48',
                            hoverBackgroundColor: '#be123c',
                            borderRadius: { topLeft: 5, topRight: 5, bottomLeft: 0, bottomRight: 0 },
                            barPercentage: 0.62,
                            categoryPercentage: 0.65,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'index',
                        intersect: false,
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            titleColor: '#ffffff',
                            bodyColor: '#e2e8f0',
                            padding: 12,
                            cornerRadius: 8,
                            titleFont: { family: "'Plus Jakarta Sans', sans-serif", size: 12, weight: '700' },
                            bodyFont: { family: "'Plus Jakarta Sans', sans-serif", size: 12 },
                            usePointStyle: true,
                            callbacks: {
                                label: function(context) {
                                    return ' ' + context.dataset.label + ': ' + context.parsed.y + ' Pengajuan';
                                },
                                footer: function(tooltipItems) {
                                    let sum = 0;
                                    tooltipItems.forEach(function(tooltipItem) {
                                        sum += tooltipItem.parsed.y;
                                    });
                                    return 'Total: ' + sum + ' Pengajuan';
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            suggestedMax: Math.max(5, {{ (!empty($monthlyCounts) ? max($monthlyCounts) : 0) + 2 }}),
                            ticks: {
                                precision: 0,
                                stepSize: 1,
                                color: '#64748b',
                                font: { family: "'Plus Jakarta Sans', sans-serif", size: 11, weight: '600' }
                            },
                            grid: {
                                color: '#f1f5f9',
                                drawBorder: false,
                            },
                            border: {
                                dash: [4, 4],
                                display: false
                            }
                        },
                        x: {
                            grid: { display: false },
                            ticks: {
                                color: '#64748b',
                                font: { family: "'Plus Jakarta Sans', sans-serif", size: 11, weight: '600' }
                            }
                        }
                    }
                }
            });
        }
    @else
        // Staff Donut Chart
        @if ($totalPengajuan > 0)
            const ctxDonut = document.getElementById('staffDonutChart');
            if (ctxDonut) {
                new Chart(ctxDonut.getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: ['Online', 'Offline'],
                        datasets: [{
                            data: [{{ $onlineCount }}, {{ $offlineCount }}],
                            backgroundColor: ['#881337', '#e11d48'],
                            borderWidth: 3,
                            borderColor: '#ffffff',
                            hoverOffset: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '72%',
                        plugins: {
                            legend: { display: false }
                        }
                    }
                });
            }
        @endif
    @endif
</script>
@endpush
