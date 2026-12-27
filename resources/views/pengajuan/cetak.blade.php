<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Pembayaran #{{ $pengajuan->no_pengajuan }} - PT Universal Furniture Industries</title>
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
            padding: 30px 20px;
            font-size: 13.5px;
        }

        .print-toolbar {
            max-width: 800px;
            margin: 0 auto 20px auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .btn-print {
            background: #1d68d8;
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
            box-shadow: 0 4px 10px rgba(29, 104, 216, 0.3);
        }

        .btn-back {
            background: #ffffff;
            color: #475569;
            border: 1px solid #cbd5e1;
            padding: 10px 18px;
            border-radius: 8px;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        /* Printable Sheet Paper Layout (A4 format) */
        .paper-sheet {
            max-width: 800px;
            margin: 0 auto;
            background: #ffffff;
            padding: 48px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            border: 1px solid #e2e8f0;
            position: relative;
        }

        /* Company Kop Surat */
        .kop-surat {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 2.5px solid #0f172a;
            padding-bottom: 16px;
            margin-bottom: 24px;
        }

        .kop-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .kop-logo {
            width: 54px;
            height: 54px;
            color: #e11d48;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
        }

        .kop-title h1 {
            font-size: 18px;
            font-weight: 800;
            letter-spacing: 0.5px;
            color: #0f172a;
            line-height: 1.2;
        }

        .kop-title p {
            font-size: 12px;
            color: #64748b;
            margin-top: 2px;
        }

        .kop-badge-approved {
            border: 2px solid #10b981;
            color: #059669;
            padding: 6px 14px;
            border-radius: 6px;
            font-weight: 800;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* Document Title */
        .document-title {
            text-align: center;
            margin-bottom: 24px;
        }

        .document-title h2 {
            font-size: 17px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #0f172a;
        }

        .document-title span {
            font-size: 13px;
            color: #64748b;
        }

        /* Meta Grid */
        .meta-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px 30px;
            margin-bottom: 24px;
            background: #f8fafc;
            padding: 16px 20px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }

        .meta-row {
            display: grid;
            grid-template-columns: 120px 1fr;
            font-size: 13px;
        }

        .meta-label {
            color: #64748b;
            font-weight: 600;
        }

        .meta-value {
            color: #0f172a;
            font-weight: 700;
        }

        /* Transaction Table */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .items-table th {
            background: #f1f5f9;
            padding: 10px 14px;
            font-weight: 700;
            font-size: 12px;
            color: #334155;
            text-transform: uppercase;
            border: 1px solid #cbd5e1;
            text-align: left;
        }

        .items-table td {
            padding: 10px 14px;
            border: 1px solid #cbd5e1;
            color: #1e293b;
        }

        .items-table tfoot td {
            font-weight: 800;
            background: #f8fafc;
        }

        /* Terbilang Box */
        .terbilang-box {
            background: #f8fafc;
            border: 1px dashed #cbd5e1;
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 36px;
            font-size: 12.5px;
        }

        .terbilang-box strong {
            color: #475569;
        }

        .terbilang-box span {
            font-style: italic;
            font-weight: 700;
            color: #0f172a;
        }

        /* Signature Section */
        .signature-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 20px;
            text-align: center;
            margin-top: 30px;
        }

        .sign-title {
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
            margin-bottom: 60px;
        }

        .sign-name {
            font-size: 13px;
            font-weight: 800;
            color: #0f172a;
            border-top: 1px solid #0f172a;
            padding-top: 6px;
            display: inline-block;
            min-width: 160px;
        }

        .sign-role {
            font-size: 11px;
            color: #64748b;
            margin-top: 2px;
        }

        @page {
            size: portrait;
            margin: 12mm 15mm;
        }

        @media print {
            @page {
                size: portrait;
                margin: 12mm 15mm;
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
        }
    </style>
</head>
<body>
    <!-- Action Bar (Hidden when printed) -->
    <div class="print-toolbar">
        <a href="{{ route('pengajuan.show', $pengajuan->id) }}" class="btn-back">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Detail</span>
        </a>
        <button type="button" class="btn-print" onclick="window.print()">
            <i class="fa-solid fa-print"></i>
            <span>Cetak / Download PDF</span>
        </button>
    </div>

    <!-- Paper Sheet Document -->
    <div class="paper-sheet">
        <!-- Header / KOP -->
        <div class="kop-surat">
            <div class="kop-left">
                <div class="kop-logo">
                    <img src="{{ asset('images/logo-icon.png') }}" alt="Logo UFI" style="height: 52px; width: auto; object-fit: contain;">
                </div>
                <div class="kop-title">
                    <h1>PT UNIVERSAL FURNITURE INDUSTRIES</h1>
                    <p>Outdoor Furniture Manufacturing & Exporter</p>
                    <p style="font-size: 11px; color: #94a3b8;">Kawasan Industri Modern Cikande, Serang - Banten | Telp: (0254) 401-889</p>
                </div>
            </div>
            <div class="kop-badge-approved">
                <i class="fa-solid fa-circle-check"></i>
                <span>APPROVED</span>
            </div>
        </div>

        <!-- Document Title -->
        <div class="document-title">
            <h2>FORMULIR PENGAJUAN PEMBAYARAN</h2>
            <span>Nomor Dokumen: {{ $pengajuan->no_pengajuan }}</span>
        </div>

        <!-- Meta Data Grid -->
        <div class="meta-grid">
            <div class="meta-row">
                <span class="meta-label">Tanggal Pengajuan</span>
                <span class="meta-value">: {{ \Carbon\Carbon::parse($pengajuan->tanggal)->isoFormat('D MMMM Y') }}</span>
            </div>
            <div class="meta-row">
                <span class="meta-label">Metode / Jenis</span>
                <span class="meta-value">: Tunai {{ $pengajuan->jenis }}</span>
            </div>
            <div class="meta-row">
                <span class="meta-label">Kode Transaksi</span>
                <span class="meta-value">: {{ $pengajuan->kode_transaksi }}</span>
            </div>
            <div class="meta-row">
                <span class="meta-label">Pemohon (Staff)</span>
                <span class="meta-value">: {{ $pengajuan->user->nama ?? '-' }}</span>
            </div>
            <div class="meta-row">
                <span class="meta-label">Disetujui Oleh</span>
                <span class="meta-value">: {{ $pengajuan->approver->nama ?? 'Administrator' }}</span>
            </div>
            <div class="meta-row">
                <span class="meta-label">Waktu Persetujuan</span>
                <span class="meta-value">: {{ $pengajuan->approved_at ? $pengajuan->approved_at->isoFormat('D MMMM Y, HH:mm') : '-' }}</span>
            </div>
        </div>

        <!-- Itemized Transaction Table -->
        <table class="items-table">
            <thead>
                @if ($pengajuan->jenis === 'Offline')
                    <tr>
                        <th style="width: 35px; text-align: center;">No</th>
                        <th style="width: 140px;">No PO</th>
                        <th style="width: 110px;">Pick Up / Drop</th>
                        <th style="width: 100px;">Ekspedisi</th>
                        <th style="width: 90px;">Top Up</th>
                        <th style="width: 120px;">Kode Jenis Transaksi</th>
                        <th style="text-align: right; width: 130px;">Nominal (Rp)</th>
                    </tr>
                @else
                    <tr>
                        <th style="width: 40px; text-align: center;">No</th>
                        <th>No. PO</th>
                        <th>Keterangan / Penggunaan Dana</th>
                        <th>Ekspedisi</th>
                        <th>Metode</th>
                        <th style="text-align: right;">Nominal (Rp)</th>
                    </tr>
                @endif
            </thead>
            <tbody>
                @foreach ($pengajuan->details as $idx => $d)
                    <tr>
                        <td style="text-align: center;">{{ $idx + 1 }}</td>
                        @if ($pengajuan->jenis === 'Offline')
                            <td style="font-weight: 700;">{{ $d->no_po ?? '-' }}</td>
                            <td>{{ $d->pick_up_drop ?? '-' }}</td>
                            <td style="font-weight: 600;">{{ $d->ekspedisi ?? '-' }}</td>
                            <td>{{ $d->metode ?? 'TUNAI' }}</td>
                            <td style="text-align: center;">{{ $d->kode_transaksi ?? $pengajuan->kode_transaksi }}</td>
                        @else
                            <td style="font-weight: 700;">{{ $d->no_po ?? '-' }}</td>
                            <td>{{ $d->keterangan }}</td>
                            <td>{{ $d->ekspedisi ?? '-' }}</td>
                            <td>{{ $d->metode ?? '-' }}</td>
                        @endif
                        <td style="text-align: right; font-family: monospace; font-weight: 700;">
                            {{ number_format($d->nominal, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="{{ $pengajuan->jenis === 'Offline' ? 6 : 5 }}" style="text-align: right; font-size: 13px; font-weight: 700;">TOTAL PENGAJUAN:</td>
                    <td style="text-align: right; font-family: monospace; font-size: 13.5px; color: #1d68d8; font-weight: 700;">
                        Rp {{ number_format($pengajuan->nominal, 0, ',', '.') }}
                    </td>
                </tr>
                @if ($pengajuan->isApproved())
                    <tr>
                        <td colspan="{{ $pengajuan->jenis === 'Offline' ? 6 : 5 }}" style="text-align: right; font-size: 13px; font-weight: 700; color: #059669;">NILAI YANG DISETUJUI:</td>
                        <td style="text-align: right; font-family: monospace; font-size: 13.5px; color: #059669; font-weight: 800;">
                            Rp {{ number_format($pengajuan->nominal, 0, ',', '.') }}
                        </td>
                    </tr>
                @endif
            </tfoot>
        </table>

        <!-- Terbilang Box -->
        <div class="terbilang-box">
            <strong>Terbilang:</strong> <span>{{ $terbilang }}</span>
        </div>

        <!-- Signature Section (3 Pihak) -->
        <div class="signature-grid">
            <div>
                <div class="sign-title">Diajukan Oleh:</div>
                <div class="sign-name">{{ $pengajuan->user->nama ?? 'Staff Pemohon' }}</div>
                <div class="sign-role">Staff Procurement</div>
            </div>

            <div>
                <div class="sign-title">Disetujui Oleh:</div>
                <div class="sign-name">{{ $pengajuan->approver->nama ?? 'Administrator' }}</div>
                <div class="sign-role">Management / Admin</div>
            </div>

            <div>
                <div class="sign-title">Mengetahui / Dibayarkan:</div>
                <div class="sign-name">Keuangan / Kasir</div>
                <div class="sign-role">Finance & Accounting</div>
            </div>
        </div>
    </div>
</body>
</html>
