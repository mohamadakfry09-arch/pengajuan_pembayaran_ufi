<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Rekapitulasi Pengajuan Pembayaran - PT Universal Furniture Industries</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            background: #f1f5f9;
            color: #1e293b;
            padding: 24px 20px 80px 20px;
            font-size: 13px;
        }

        .print-toolbar {
            max-width: 900px;
            margin: 0 auto 20px auto;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .toolbar-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .toolbar-filter-card {
            background: #ffffff;
            border: 1.5px solid #cbd5e1;
            padding: 8px 14px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.04);
            flex-wrap: wrap;
        }

        .periode-label {
            font-size: 12px;
            font-weight: 700;
            color: #475569;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .date-picker-wrap {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .input-date {
            height: 32px;
            padding: 0 8px;
            border: 1.5px solid #cbd5e1;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            color: #1e293b;
            background: #f8fafc;
            outline: none;
            cursor: pointer;
            transition: all 0.2s;
        }

        .input-date:focus, .input-date:hover {
            border-color: #881337;
            background: #ffffff;
        }

        .input-date.active {
            border-color: #881337;
            background: #fff1f2;
            color: #881337;
        }

        .btn-period {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            color: #475569;
            background: #f1f5f9;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
        }

        .btn-period:hover {
            background: #e2e8f0;
            color: #0f172a;
        }

        .btn-period.active {
            background: #881337;
            color: #ffffff;
            font-weight: 700;
            box-shadow: 0 2px 6px rgba(136, 19, 55, 0.3);
        }

        .month-picker-wrap {
            display: flex;
            align-items: center;
            gap: 6px;
            padding-left: 8px;
            border-left: 1px solid #e2e8f0;
        }

        .input-month {
            height: 32px;
            padding: 0 8px;
            border: 1.5px solid #cbd5e1;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            color: #1e293b;
            background: #f8fafc;
            outline: none;
            cursor: pointer;
            transition: all 0.2s;
        }

        .input-month:focus, .input-month:hover {
            border-color: #881337;
            background: #ffffff;
        }

        .btn-print {
            background: linear-gradient(135deg, #881337 0%, #700c2a 100%);
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
            box-shadow: 0 4px 10px rgba(136, 19, 55, 0.25);
        }

        .btn-print:hover {
            background: #700c2a;
            transform: translateY(-1px);
            box-shadow: 0 6px 14px rgba(136, 19, 55, 0.35);
        }

        .btn-back {
            background: #ffffff;
            color: #475569;
            border: 1.5px solid #cbd5e1;
            padding: 9px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
        }

        .btn-back:hover {
            background: #f8fafc;
            color: #0f172a;
        }

        .paper-sheet {
            max-width: 900px;
            margin: 0 auto;
            background: #ffffff;
            color: #000000;
            padding: 36px 30px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            border: 1px solid #cbd5e1;
            box-sizing: border-box;
        }

        .paper-sheet, .paper-sheet * {
            color: #000000 !important;
        }

        .kop-surat {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 2px solid #000000;
            padding-bottom: 16px;
            margin-bottom: 24px;
        }

        .kop-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .kop-logo {
            width: 48px;
            height: 48px;
            color: #e11d48;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 34px;
        }

        .kop-title h1 {
            font-size: 17px;
            font-weight: 800;
            color: #000000;
        }

        .kop-title p {
            font-size: 11.5px;
            color: #000000;
        }

        .report-header {
            text-align: center;
            margin-bottom: 24px;
        }

        .report-header h2 {
            font-size: 16px;
            font-weight: 800;
            text-transform: uppercase;
            color: #000000;
            margin-bottom: 4px;
        }

        .report-header p {
            font-size: 13px;
            color: #000000;
            font-weight: 500;
        }

        .section-title {
            font-size: 13.5px;
            font-weight: 700;
            color: #000000;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
            table-layout: auto;
        }

        .data-table th {
            background: #f1f5f9;
            padding: 6px 5px;
            font-weight: 700;
            font-size: 11px;
            color: #000000;
            text-transform: uppercase;
            border: 1px solid #cbd5e1;
            text-align: left;
            letter-spacing: 0.1px;
        }

        .data-table td {
            padding: 6px 5px;
            border: 1px solid #cbd5e1;
            color: #000000;
            font-size: 11.5px;
        }

        .data-table tfoot td {
            font-weight: 800;
            background: #f8fafc;
            color: #000000;
        }

        .sign-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            text-align: center;
            margin-top: 32px;
            page-break-inside: avoid;
        }

        .sign-box-title {
            font-size: 12px;
            color: #000000;
            margin-bottom: 50px;
        }

        .sign-line {
            font-size: 13px;
            font-weight: 800;
            color: #000000;
            border-top: 1.5px solid #000000;
            padding-top: 6px;
            display: inline-block;
            min-width: 180px;
        }

        @page {
            size: portrait;
            margin: 10mm 12mm;
        }

        @media print {
            @page {
                size: portrait;
                margin: 10mm 12mm;
            }
            body {
                background: #ffffff;
                padding: 0;
            }
            .print-toolbar {
                display: none !important;
            }
            .paper-sheet {
                border: none;
                box-shadow: none;
                padding: 0;
                max-width: 100%;
            }
            .data-table th {
                padding: 5px 6px !important;
                font-size: 10.5px !important;
            }
            .data-table td {
                padding: 5px 6px !important;
                font-size: 10.5px !important;
            }
        }
    </style>
</head>
<body>
    <div class="print-toolbar">
        <div class="toolbar-top">
            <a href="{{ route('laporan.index') }}" class="btn-back">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali ke Rekapitulasi</span>
            </a>

            <button type="button" class="btn-print" onclick="window.print()">
                <i class="fa-solid fa-print"></i>
                <span>Cetak / Ekspor PDF</span>
            </button>
        </div>

        <div class="toolbar-filter-card">
            <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                <span class="periode-label"><i class="fa-regular fa-calendar-days"></i> Periode:</span>
                
                <div class="date-picker-wrap">
                    <form action="{{ route('laporan.cetak') }}" method="GET" id="dateFilterForm" style="display: inline-flex; align-items: center; gap: 4px; margin: 0;">
                        <input type="date" name="tanggal" id="filterTanggal" 
                               class="input-date {{ ($startDate === $endDate) ? 'active' : '' }}" 
                               value="{{ ($startDate === $endDate) ? $startDate : date('Y-m-d') }}" 
                               onchange="document.getElementById('dateFilterForm').submit()" 
                               title="Pilih Tanggal Transaksi (Bisa cari tanggal apa saja)">
                    </form>
                </div>
                
                <a href="{{ route('laporan.cetak', ['periode' => 'bulan_ini']) }}" 
                   class="btn-period {{ ($periode === 'bulan_ini' || ($startDate === \Carbon\Carbon::now()->startOfMonth()->format('Y-m-d') && $endDate === \Carbon\Carbon::now()->endOfMonth()->format('Y-m-d') && $startDate !== $endDate)) ? 'active' : '' }}">
                    Bulan Ini
                </a>

                <div class="month-picker-wrap">
                    <span style="font-size: 11.5px; color: #475569; font-weight: 700;">Per Bulan:</span>
                    <form action="{{ route('laporan.cetak') }}" method="GET" id="monthForm" style="display: inline-flex; align-items: center; margin: 0;">
                        <input type="month" name="month_year" class="input-month" 
                               value="{{ \Carbon\Carbon::parse($startDate)->format('Y-m') }}" 
                               onchange="document.getElementById('monthForm').submit()" 
                               title="Pilih Bulan & Tahun untuk Dicetak">
                    </form>
                </div>

                <a href="{{ route('laporan.cetak', ['periode' => 'semua']) }}" 
                   class="btn-period {{ $periode === 'semua' ? 'active' : '' }}">
                    Semua Data
                </a>
            </div>
        </div>
    </div>

    <div class="paper-sheet">
        <!-- KOP -->
        <div class="kop-surat">
            <div class="kop-left">
                <div class="kop-logo">
                    <img src="{{ asset('images/logo-icon.png') }}" alt="Logo UFI" style="height: 48px; width: auto; object-fit: contain;">
                </div>
                <div class="kop-title">
                    <h1>PT UNIVERSAL FURNITURE INDUSTRIES</h1>
                    <p>Sistem Informasi Pengajuan Pembayaran Operasional</p>
                </div>
            </div>
            <div style="font-size: 11px; color: #000000; text-align: right; line-height: 1.5;">
                Dicetak pada: {{ \Carbon\Carbon::now()->locale('id')->isoFormat('D MMMM Y, HH:mm') }} WIB<br>
                Oleh: {{ Auth::user()->nama }} ({{ ucfirst(Auth::user()->role) }})
            </div>
        </div>

        <!-- Header -->
        <div class="report-header">
            <h2>LAPORAN PENGAJUAN PEMBAYARAN</h2>
            <p>Periode: {{ str_replace('Tanggal ', '', $periodeText) }}</p>
        </div>

        <!-- Rekapitulasi Table -->
        <div class="section-title">I. Rekapitulasi Pengajuan</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 40px; text-align: center;">No</th>
                    <th>Jenis Pengajuan</th>
                    <th style="text-align: center; width: 140px;">Jumlah Pengajuan</th>
                    <th style="text-align: right; width: 220px;">Total Nominal (Rp)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="text-align: center; color: #000000;">1</td>
                    <td style="color: #000000;">Online</td>
                    <td style="text-align: center; color: #000000;">{{ $pengajuans->where('jenis', 'Online')->count() }}</td>
                    <td style="text-align: right; font-family: monospace; font-weight: 700; color: #000000;">
                        {{ number_format($onlineNominal, 0, ',', '.') }}
                    </td>
                </tr>
                <tr>
                    <td style="text-align: center; color: #000000;">2</td>
                    <td style="color: #000000;">Offline</td>
                    <td style="text-align: center; color: #000000;">{{ $pengajuans->where('jenis', 'Offline')->count() }}</td>
                    <td style="text-align: right; font-family: monospace; font-weight: 700; color: #000000;">
                        {{ number_format($offlineNominal, 0, ',', '.') }}
                    </td>
                </tr>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="2" style="text-align: right; font-weight: 800; color: #000000;">TOTAL:</td>
                    <td style="text-align: center; font-weight: 800; color: #000000;">{{ $pengajuans->count() }}</td>
                    <td style="text-align: right; font-family: monospace; font-weight: 800; color: #000000;">
                        Rp {{ number_format($totalNominal, 0, ',', '.') }}
                    </td>
                </tr>
            </tfoot>
        </table>

        <!-- Daftar Rincian -->
        <div class="section-title">II. Daftar Transaksi Pengajuan</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 32px; text-align: center;">No</th>
                    <th style="text-align: center; white-space: nowrap;">No. Pengajuan</th>
                    <th style="text-align: center; white-space: nowrap;">Tanggal</th>
                    <th style="text-align: center;">Jenis</th>
                    <th style="text-align: center;">Pick Up / Drop</th>
                    <th style="text-align: center;">Ekspedisi</th>
                    <th style="text-align: center;">Top Up</th>
                    <th style="text-align: center;">Kode Jenis Transaksi</th>
                    <th style="text-align: right; white-space: nowrap;">Nominal (Rp)</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pengajuans as $i => $item)
                    @php
                        $firstDetail = $item->details->first();

                        // Pick Up / Drop
                        $pickUpDrops = $item->details->pluck('pick_up_drop')->filter()->unique();
                        $pickUpDropVal = $pickUpDrops->isNotEmpty() ? $pickUpDrops->implode(', ') : ($firstDetail->pick_up_drop ?? '-');

                        // Ekspedisi
                        $ekspedisis = $item->details->pluck('ekspedisi')->filter(fn($val) => $val && $val !== '-')->unique();
                        $ekspedisiVal = $ekspedisis->isNotEmpty() ? $ekspedisis->implode(', ') : ($firstDetail->ekspedisi ?? '-');

                        // Top Up (Metode)
                        $topUps = $item->details->pluck('metode')->filter()->unique();
                        $topUpVal = $topUps->isNotEmpty() ? $topUps->implode(', ') : ($firstDetail->metode ?? '-');

                        // Kode Jenis Transaksi
                        $kodeTransaksis = $item->details->pluck('kode_transaksi')->filter()->unique();
                        $kodeVal = $kodeTransaksis->isNotEmpty() ? $kodeTransaksis->implode(', ') : ($item->kode_transaksi ?? '-');
                    @endphp
                    <tr>
                        <td style="text-align: center; color: #000000;">{{ $i + 1 }}</td>
                        <td style="text-align: center; font-weight: 700; white-space: nowrap; color: #000000;">{{ $item->no_pengajuan }}</td>
                        <td style="text-align: center; white-space: nowrap; color: #000000;">{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                        <td style="text-align: center; color: #000000;">
                            <span style="font-weight: 600; color: #000000;">{{ $item->jenis }}</span>
                        </td>
                        <td style="text-align: center; color: #000000;">
                            @if($pickUpDropVal !== '-')
                                <span style="font-weight: 700; font-size: 11px; color: #000000;">
                                    {{ $pickUpDropVal }}
                                </span>
                            @else
                                <span style="color: #000000;">-</span>
                            @endif
                        </td>
                        <td style="text-align: center; color: #000000;">
                            @if($ekspedisiVal !== '-')
                                <span style="font-weight: 600; color: #000000;">{{ $ekspedisiVal }}</span>
                            @else
                                <span style="color: #000000;">-</span>
                            @endif
                        </td>
                        <td style="text-align: center; color: #000000;">
                            @if($topUpVal !== '-')
                                <span style="font-weight: 700; color: #000000;">
                                    {{ $topUpVal }}
                                </span>
                            @else
                                <span style="color: #000000;">-</span>
                            @endif
                        </td>
                        <td style="text-align: center; color: #000000;">
                            <span style="font-family: monospace; font-weight: 700; font-size: 11px; color: #000000;">
                                {{ $kodeVal }}
                            </span>
                        </td>
                        <td style="text-align: right; font-family: monospace; font-weight: 700; white-space: nowrap; color: #000000;">
                            {{ number_format($item->nominal, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align: center; color: #000000; padding: 20px;">Tidak ada data pengajuan dalam periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="8" style="text-align: right; font-weight: 800; color: #000000;">TOTAL:</td>
                    <td style="text-align: right; font-family: monospace; color: #000000; font-weight: 800; white-space: nowrap;">
                        Rp {{ number_format($totalNominal, 0, ',', '.') }}
                    </td>
                </tr>
            </tfoot>
        </table>

        <!-- Signature -->
        <div class="sign-grid">
            <div>
                <div class="sign-box-title" style="color: #000000;">Dibuat Oleh,</div>
                <div class="sign-line" style="color: #000000; border-top-color: #000000;">{{ Auth::user()->nama }}</div>
                <div style="font-size: 11px; color: #000000; margin-top: 3px;">{{ Auth::user()->isAdmin() ? 'Finance & Administration' : 'Staff Procurement' }}</div>
            </div>
            <div>
                <div class="sign-box-title" style="color: #000000;">Mengetahui & Menyetujui,</div>
                <div class="sign-line" style="color: #000000; border-top-color: #000000;">Pimpinan Perusahaan</div>
                <div style="font-size: 11px; color: #000000; margin-top: 3px;">Direktur / Management</div>
            </div>
        </div>
    </div>
</body>
</html>
