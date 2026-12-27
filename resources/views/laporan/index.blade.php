@extends('layouts.app')

@section('title', request('mode') === 'cetak' ? 'Cetak Laporan Pengajuan' : 'Laporan Rekapitulasi Pengajuan')

@push('styles')
<style>
    .page-header-block {
        margin-bottom: 24px;
    }

    .breadcrumb-nav {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12.5px;
        color: var(--text-muted);
        margin-bottom: 6px;
    }

    .breadcrumb-nav a {
        color: var(--text-muted);
        text-decoration: none;
    }

    .page-title {
        font-size: 22px;
        font-weight: 800;
        color: var(--text-dark);
        letter-spacing: -0.3px;
    }

    /* Filter Form Bar (Mockup 9) */
    .filter-card {
        background: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-lg);
        padding: 16px 22px;
        margin-bottom: 24px;
        box-shadow: var(--shadow-sm);
        display: flex;
        align-items: flex-end;
        gap: 20px;
        flex-wrap: wrap;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .filter-label {
        font-size: 12.5px;
        font-weight: 600;
        color: #475569;
    }

    .filter-date-input {
        height: 42px;
        padding: 0 14px;
        border: 1.5px solid var(--border-color);
        border-radius: 8px;
        font-size: 13.5px;
        background: #f8fafc;
        outline: none;
        color: #1e293b;
    }

    .filter-date-input:focus {
        background: #ffffff;
        border-color: var(--primary);
    }

    /* Summary Stat Cards (Mockup 9) */
    .report-stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 24px;
    }

    .report-stat-card {
        background: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-lg);
        padding: 20px;
        box-shadow: var(--shadow-sm);
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .stat-badge-num {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 18px;
        flex-shrink: 0;
    }

    .stat-meta-title {
        font-size: 12.5px;
        color: var(--text-muted);
        font-weight: 600;
        margin-bottom: 4px;
    }

    .stat-meta-val {
        font-size: 20px;
        font-weight: 800;
        color: var(--text-dark);
        line-height: 1.1;
    }

    /* Rekapitulasi Table (Mockup 9) */
    .report-table-card {
        background: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        padding: 24px;
        margin-bottom: 24px;
    }

    .report-card-title {
        font-size: 15px;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .rekap-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
    }

    .rekap-table th {
        background: #f8fafc;
        padding: 12px 18px;
        font-weight: 700;
        font-size: 12.5px;
        color: #475569;
        text-align: left;
        border-bottom: 1px solid var(--border-color);
    }

    .rekap-table td {
        padding: 14px 18px;
        border-bottom: 1px solid #f1f5f9;
        color: #334155;
    }

    .rekap-table tfoot td {
        font-weight: 800;
        background: #f8fafc;
        border-top: 2px solid var(--border-color);
    }

    .btn-download-report {
        background: var(--primary);
        color: #ffffff;
        border: none;
        padding: 11px 22px;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        transition: var(--transition);
        box-shadow: 0 4px 12px rgba(136, 19, 55, 0.25);
    }

    .btn-download-report:hover {
        background: var(--primary-hover);
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(136, 19, 55, 0.35);
    }

    @media (max-width: 900px) {
        .report-stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 600px) {
        .report-stats-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
    <div class="page-header-block">
        <div class="breadcrumb-nav">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <i class="fa-solid fa-chevron-right" style="font-size: 10px;"></i>
            <span>Laporan</span>
            <i class="fa-solid fa-chevron-right" style="font-size: 10px;"></i>
            <span>{{ request('mode') === 'cetak' ? 'Cetak Laporan' : 'Laporan Rekapitulasi' }}</span>
        </div>
        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
            <div>
                <h1 class="page-title">{{ request('mode') === 'cetak' ? 'Cetak Laporan Pengajuan' : 'Laporan Rekapitulasi Pengajuan' }}</h1>
                <p style="font-size: 13px; color: var(--text-muted); margin-top: 2px;">Periode: <strong>{{ $periodeText ?? (\Carbon\Carbon::parse($startDate)->isoFormat('D MMMM Y') . ' s/d ' . \Carbon\Carbon::parse($endDate)->isoFormat('D MMMM Y')) }}</strong></p>
            </div>
            <a href="{{ route('laporan.cetak', ['start_date' => $startDate, 'end_date' => $endDate, 'periode' => $periode]) }}" target="_blank" class="btn-download-report">
                <i class="fa-solid fa-print"></i>
                <span>Cetak / Ekspor Laporan</span>
            </a>
        </div>
    </div>

    @if(request('mode') === 'cetak')
        <!-- Banner Khusus Mode Cetak Laporan -->
        <div class="card" style="background: linear-gradient(135deg, #4c0519 0%, #700c2a 50%, #881337 100%); border: none; border-radius: 16px; padding: 22px 28px; margin-bottom: 24px; color: #ffffff; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px; box-shadow: 0 10px 24px -4px rgba(136, 19, 55, 0.25);">
            <div>
                <div style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px; background: rgba(255, 255, 255, 0.15); border-radius: 999px; font-size: 11.5px; font-weight: 700; color: #fecdd3; margin-bottom: 8px;">
                    <i class="fa-solid fa-print"></i>
                    <span>MENU CETAK LAPORAN</span>
                </div>
                <h2 style="font-size: 18px; font-weight: 800; color: #ffffff; margin-bottom: 4px;">Pusat Cetak Laporan Cepat</h2>
                <p style="font-size: 13px; color: #fecdd3; margin: 0;">Pilih tombol di samping untuk langsung mencetak dokumen rekapitulasi resmi pada tab baru:</p>
            </div>
            <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                <form action="{{ route('laporan.cetak') }}" method="GET" target="_blank" style="display: inline-flex; align-items: center; gap: 6px; background: #ffffff; padding: 6px 12px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); margin: 0;">
                    <span style="font-size: 12px; font-weight: 700; color: #881337;">Cetak Tanggal:</span>
                    <input type="date" name="tanggal" value="{{ ($startDate === $endDate) ? $startDate : date('Y-m-d') }}" style="height: 32px; padding: 0 8px; border: 1.5px solid #cbd5e1; border-radius: 6px; font-size: 12px; font-weight: 700; outline: none; cursor: pointer;">
                    <button type="submit" style="background: #881337; color: #ffffff; border: none; padding: 7px 12px; border-radius: 6px; font-size: 12px; font-weight: 700; cursor: pointer;" title="Cetak Laporan Tanggal Tersebut">
                        <i class="fa-solid fa-print"></i>
                        <span>Cetak</span>
                    </button>
                </form>
                <a href="{{ route('laporan.cetak', ['periode' => 'bulan_ini']) }}" target="_blank" style="background: #ffffff; color: #881337; padding: 10px 18px; border-radius: 8px; font-size: 13px; font-weight: 800; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.2);">
                    <i class="fa-regular fa-calendar-days"></i>
                    <span>Cetak Bulan Ini</span>
                </a>
            </div>
        </div>
    @endif

    <!-- Quick Period & Date Range Filter Bar (Mockup 9) -->
    <div class="filter-card">
        <form action="{{ route('laporan.index') }}" method="GET" style="display: flex; align-items: flex-end; gap: 16px; flex-wrap: wrap; width: 100%;">
            @if(request('mode'))
                <input type="hidden" name="mode" value="{{ request('mode') }}">
            @endif
            <div style="display: flex; flex-direction: column; gap: 6px;">
                <label class="filter-label" for="filter_tanggal">Pilih Tanggal Spesifik</label>
                <input type="date" name="tanggal" id="filter_tanggal" class="filter-date-input" 
                       value="{{ ($startDate === $endDate) ? $startDate : '' }}" 
                       onchange="this.form.submit()" title="Pilih Tanggal Spesifik untuk Menampilkan Transaksi">
            </div>

            <div style="display: flex; flex-direction: column; gap: 6px;">
                <label class="filter-label">Periode Cepat</label>
                <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                    <a href="{{ route('laporan.index', array_merge(request()->query(), ['periode' => 'bulan_ini', 'tanggal' => null])) }}" 
                       class="btn-outline" 
                       style="height: 42px; padding: 0 16px; font-size: 13px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; {{ ($periode === 'bulan_ini' || ($startDate === \Carbon\Carbon::now()->startOfMonth()->format('Y-m-d') && $endDate === \Carbon\Carbon::now()->endOfMonth()->format('Y-m-d') && $startDate !== $endDate)) ? 'background: #881337; color: #ffffff; border-color: #881337;' : '' }}">
                        <i class="fa-regular fa-calendar-days"></i>
                        <span>Bulan Ini</span>
                    </a>
                    <a href="{{ route('laporan.index', array_merge(request()->query(), ['periode' => 'semua', 'tanggal' => null])) }}" 
                       class="btn-outline" 
                       style="height: 42px; padding: 0 16px; font-size: 13px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; {{ $periode === 'semua' ? 'background: #881337; color: #ffffff; border-color: #881337;' : '' }}">
                        <span>Semua</span>
                    </a>
                </div>
            </div>

            <div style="display: flex; flex-direction: column; gap: 6px;">
                <label class="filter-label" for="month_year">Per Bulan (Pilih Bulan)</label>
                <input type="month" name="month_year" id="month_year" class="filter-date-input" 
                       value="{{ \Carbon\Carbon::parse($startDate)->format('Y-m') }}" 
                       onchange="this.form.submit()" title="Pilih Bulan">
            </div>

            <div class="filter-group">
                <label class="filter-label" for="start_date">Rentang: Tanggal Awal</label>
                <input type="date" name="start_date" id="start_date" class="filter-date-input" value="{{ $startDate }}">
            </div>

            <div class="filter-group">
                <label class="filter-label" for="end_date">Tanggal Akhir</label>
                <input type="date" name="end_date" id="end_date" class="filter-date-input" value="{{ $endDate }}">
            </div>

            <button type="submit" class="btn-primary" style="height: 42px; padding: 0 20px;">
                <i class="fa-solid fa-filter"></i>
                <span>Tampilkan</span>
            </button>
        </form>
    </div>

    <!-- 4 Summary Metric Cards (Mockup 9) -->
    <div class="report-stats-grid">
        <div class="report-stat-card">
            <div class="stat-badge-num" style="background: #fff1f2; color: #881337;">
                <i class="fa-regular fa-folder-open"></i>
            </div>
            <div>
                <div class="stat-meta-title">Total Pengajuan</div>
                <div class="stat-meta-val">{{ $totalPengajuan }}</div>
            </div>
        </div>

        <div class="report-stat-card">
            <div class="stat-badge-num" style="background: #ecfdf5; color: #059669;">
                <i class="fa-solid fa-money-bill-wave"></i>
            </div>
            <div>
                <div class="stat-meta-title">Total Nominal</div>
                <div class="stat-meta-val" style="font-size: 16px; font-family: monospace;">
                    Rp {{ number_format($totalNominal, 0, ',', '.') }}
                </div>
            </div>
        </div>

        <div class="report-stat-card">
            <div class="stat-badge-num" style="background: #f5f3ff; color: #7c3aed;">
                <i class="fa-regular fa-circle-check"></i>
            </div>
            <div>
                <div class="stat-meta-title">Selesai (Approved)</div>
                <div class="stat-meta-val">{{ $totalSelesai }}</div>
            </div>
        </div>

        <div class="report-stat-card">
            <div class="stat-badge-num" style="background: #fff7ed; color: #ea580c;">
                <i class="fa-regular fa-clock"></i>
            </div>
            <div>
                <div class="stat-meta-title">Dalam Proses</div>
                <div class="stat-meta-val">{{ $totalDalamProses }}</div>
            </div>
        </div>
    </div>

    <!-- Table 1: Rekapitulasi Pengajuan (Mockup 9) -->
    <div class="report-table-card">
        <div class="report-card-title">
            <span>Rekapitulasi Pengajuan</span>
        </div>

        <table class="rekap-table">
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Jenis Pengajuan</th>
                    <th style="text-align: center; width: 140px;">Jumlah</th>
                    <th style="text-align: right; width: 220px;">Nominal</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td style="font-weight: 600;">Online</td>
                    <td style="text-align: center;">{{ $onlineCount }}</td>
                    <td style="text-align: right; font-family: monospace; font-weight: 700;">
                        Rp {{ number_format($onlineNominal, 0, ',', '.') }}
                    </td>
                </tr>
                <tr>
                    <td>2</td>
                    <td style="font-weight: 600;">Offline</td>
                    <td style="text-align: center;">{{ $offlineCount }}</td>
                    <td style="text-align: right; font-family: monospace; font-weight: 700;">
                        Rp {{ number_format($offlineNominal, 0, ',', '.') }}
                    </td>
                </tr>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="2">Total</td>
                    <td style="text-align: center;">{{ $totalPengajuan }}</td>
                    <td style="text-align: right; font-family: monospace; font-size: 14.5px; color: var(--primary);">
                        Rp {{ number_format($totalNominal, 0, ',', '.') }}
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>

    <!-- Table 2: Rincian Daftar Pengajuan Pembayaran -->
    <div class="report-table-card">
        <div class="report-card-title">
            <span>Rincian Pengajuan Periode Terpilih</span>
        </div>

        <div style="overflow-x: auto;">
            <table class="rekap-table">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>No. Pengajuan</th>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Pick Up / Drop</th>
                        <th>Ekspedisi</th>
                        <th>Top Up</th>
                        <th>Kode Jenis</th>
                        <th>Nominal</th>
                        <th style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($allPengajuans as $idx => $item)
                        @php
                            $firstDetail = $item->details->first();
                            $pickUpDrops = $item->details->pluck('pick_up_drop')->filter()->unique();
                            $pickUpDropVal = $pickUpDrops->isNotEmpty() ? $pickUpDrops->implode(', ') : ($firstDetail->pick_up_drop ?? '-');

                            $ekspedisis = $item->details->pluck('ekspedisi')->filter(fn($val) => $val && $val !== '-')->unique();
                            $ekspedisiVal = $ekspedisis->isNotEmpty() ? $ekspedisis->implode(', ') : ($firstDetail->ekspedisi ?? '-');

                            $topUps = $item->details->pluck('metode')->filter()->unique();
                            $topUpVal = $topUps->isNotEmpty() ? $topUps->implode(', ') : ($firstDetail->metode ?? '-');

                            $kodeTransaksis = $item->details->pluck('kode_transaksi')->filter()->unique();
                            $kodeVal = $kodeTransaksis->isNotEmpty() ? $kodeTransaksis->implode(', ') : ($item->kode_transaksi ?? '-');
                        @endphp
                        <tr>
                            <td>{{ $idx + 1 }}</td>
                            <td>
                                <a href="{{ route('pengajuan.show', $item->id) }}" style="font-weight: 700; color: var(--primary); text-decoration: none;">
                                    {{ $item->no_pengajuan }}
                                </a>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                            <td>
                                <span style="font-weight: 600; padding: 2px 7px; border-radius: 4px; background: #f1f5f9; font-size: 12px;">
                                    {{ $item->jenis }}
                                </span>
                            </td>
                            <td>
                                @if($pickUpDropVal !== '-')
                                    <span class="status-badge {{ $pickUpDropVal === 'PICK UP' ? 'status-menunggu' : 'status-diproses' }}" style="font-size: 11px; padding: 2px 7px;">
                                        {{ $pickUpDropVal }}
                                    </span>
                                @else
                                    <span style="color: var(--text-muted);">-</span>
                                @endif
                            </td>
                            <td>
                                @if($ekspedisiVal !== '-')
                                    <span style="font-weight: 600; font-size: 12.5px;">{{ $ekspedisiVal }}</span>
                                @else
                                    <span style="color: var(--text-muted);">-</span>
                                @endif
                            </td>
                            <td>
                                @if($topUpVal !== '-')
                                    <span style="font-weight: 700; font-size: 12px; color: {{ $topUpVal === 'TUNAI' ? '#059669' : ($topUpVal === 'SIJAGO' ? '#0284c7' : '#2563eb') }};">
                                        {{ $topUpVal }}
                                    </span>
                                @else
                                    <span style="color: var(--text-muted);">-</span>
                                @endif
                            </td>
                            <td>
                                <span style="background: #f1f5f9; padding: 2px 6px; border-radius: 4px; font-weight: 700; font-size: 11.5px; font-family: monospace;">
                                    {{ $kodeVal }}
                                </span>
                            </td>
                            <td style="font-family: monospace; font-weight: 700; white-space: nowrap;">
                                Rp {{ number_format($item->nominal, 0, ',', '.') }}
                            </td>
                            <td style="text-align: center; white-space: nowrap;">
                                @if ($item->isApproved())
                                    <a href="{{ route('pengajuan.cetak', $item->id) }}" target="_blank" class="btn-outline" style="padding: 4px 10px; font-size: 12px;" title="Cetak Bukti Pengajuan">
                                        <i class="fa-solid fa-print"></i>
                                        <span>Cetak</span>
                                    </a>
                                @else
                                    <a href="{{ route('pengajuan.show', $item->id) }}" class="btn-outline" style="padding: 4px 10px; font-size: 12px;">
                                        <i class="fa-regular fa-eye"></i>
                                        <span>Lihat</span>
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" style="text-align: center; color: var(--text-muted); padding: 30px;">
                                Tidak ada data pengajuan dalam rentang tanggal ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
