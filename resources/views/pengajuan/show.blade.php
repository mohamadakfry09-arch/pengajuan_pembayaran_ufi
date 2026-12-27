@extends('layouts.app')

@section('title', 'Detail Pengajuan #' . $pengajuan->no_pengajuan)

@push('styles')
<style>
    .detail-header-block {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
        flex-wrap: wrap;
        gap: 16px;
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

    .page-title-row {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .page-title-row h1 {
        font-size: 22px;
        font-weight: 800;
        color: var(--text-dark);
        letter-spacing: -0.3px;
    }

    .header-actions {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* Cards Grid */
    .detail-grid {
        display: grid;
        grid-template-columns: 1fr 1.6fr;
        gap: 24px;
        margin-bottom: 24px;
    }

    .detail-card {
        background: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        padding: 24px;
    }

    .detail-card-title {
        font-size: 15px;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 18px;
        display: flex;
        align-items: center;
        gap: 8px;
        border-bottom: 1px solid #f1f5f9;
        padding-bottom: 12px;
    }

    .info-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .info-item {
        display: grid;
        grid-template-columns: 140px 1fr;
        font-size: 13.5px;
        align-items: center;
    }

    .info-label {
        color: var(--text-muted);
        font-weight: 500;
    }

    .info-value {
        color: var(--text-dark);
        font-weight: 600;
    }

    /* Table inside Detail */
    .detail-table-wrap {
        border: 1px solid var(--border-color);
        border-radius: 8px;
        overflow: hidden;
    }

    .detail-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }

    .detail-table th {
        background: #f8fafc;
        padding: 12px 16px;
        font-weight: 700;
        font-size: 12px;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        border-bottom: 1px solid var(--border-color);
    }

    .detail-table td {
        padding: 12px 16px;
        border-bottom: 1px solid #f1f5f9;
        color: #334155;
    }

    .detail-table tfoot td {
        background: #f8fafc;
        font-weight: 700;
        padding: 14px 16px;
        border-top: 1px solid var(--border-color);
    }

    /* Riwayat Status (Audit Trail - Mockup 8) */
    .timeline-card {
        background: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        padding: 24px;
    }

    .timeline-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
    }

    .timeline-table th {
        background: #f8fafc;
        padding: 10px 16px;
        font-weight: 700;
        font-size: 12px;
        color: #475569;
        text-transform: uppercase;
        border-bottom: 1px solid var(--border-color);
        text-align: left;
    }

    .timeline-table td {
        padding: 12px 16px;
        border-bottom: 1px solid #f1f5f9;
        color: #334155;
    }

    /* Modal Styling */
    .modal-backdrop {
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background: rgba(15, 23, 42, 0.6);
        backdrop-filter: blur(4px);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 1000;
    }

    .modal-box {
        background: #ffffff;
        width: 100%;
        max-width: 480px;
        border-radius: 16px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        overflow: hidden;
        animation: scaleUp 0.2s ease;
    }

    @keyframes scaleUp {
        from { transform: scale(0.95); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }

    .modal-header {
        padding: 20px 24px;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .modal-header h3 {
        font-size: 16px;
        font-weight: 700;
        color: var(--text-dark);
    }

    .modal-body {
        padding: 20px 24px;
    }

    .modal-footer {
        padding: 16px 24px;
        background: #f8fafc;
        border-top: 1px solid var(--border-color);
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }

    @media (max-width: 900px) {
        .detail-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
    <!-- Header Block with Title, Status & Actions -->
    <div class="detail-header-block">
        <div>
            <div class="breadcrumb-nav">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <i class="fa-solid fa-chevron-right" style="font-size: 10px;"></i>
                <a href="{{ route('pengajuan.index') }}">Pengajuan Pembayaran</a>
                <i class="fa-solid fa-chevron-right" style="font-size: 10px;"></i>
                <span>Detail</span>
            </div>
            <div class="page-title-row">
                <h1>Detail Pengajuan #{{ $pengajuan->no_pengajuan }}</h1>
                @if (in_array($pengajuan->status, ['Selesai', 'Approved', 'Disetujui']))
                    <span class="status-badge status-selesai" style="font-size: 13px; padding: 5px 12px;">
                        <i class="fa-solid fa-circle-check"></i>
                        Disetujui (Approved)
                    </span>
                @elseif ($pengajuan->status === 'Diproses')
                    <span class="status-badge status-diproses" style="font-size: 13px; padding: 5px 12px;">
                        <i class="fa-solid fa-arrows-rotate fa-spin"></i>
                        Sedang Diproses (Kasir/Bank)
                    </span>
                @elseif ($pengajuan->status === 'Menunggu')
                    <span class="status-badge status-menunggu" style="font-size: 13px; padding: 5px 12px;">
                        <i class="fa-regular fa-clock"></i>
                        Menunggu Verifikasi {{ $pengajuan->hasRejectionHistory() ? '(Revisi)' : '' }}
                    </span>
                @else
                    <span class="status-badge status-ditolak" style="font-size: 13px; padding: 5px 12px;">
                        <i class="fa-solid fa-circle-xmark"></i>
                        Ditolak
                    </span>
                @endif
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="header-actions">
            <a href="{{ route('pengajuan.index') }}" class="btn-outline">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali</span>
            </a>

            {{-- FITUR EDIT & AJUKAN ULANG JIKA STATUS DITOLAK --}}
            @if ($pengajuan->isRejected() && ($user->isAdmin() || $pengajuan->user_id === $user->id))
                <a href="{{ route('pengajuan.edit', $pengajuan->id) }}" class="btn-primary" style="background: #2563eb; border-color: #2563eb; display: inline-flex; align-items: center; gap: 8px; text-decoration: none;">
                    <i class="fa-solid fa-pen-to-square"></i>
                    <span>Edit & Ajukan Ulang</span>
                </a>
            @endif

            {{-- FITUR APPROVAL / PROSES KASIR (ADMIN ONLY) --}}
            @if ($user->isAdmin() && in_array($pengajuan->status, ['Menunggu', 'Diproses']))
                <!-- Tombol Tolak -->
                <button type="button" class="btn-danger" onclick="openRejectModal()">
                    <i class="fa-solid fa-xmark"></i>
                    <span>Tolak</span>
                </button>

                @if ($pengajuan->status === 'Menunggu')
                    <!-- Tombol Proses Kasir / Bank -->
                    <button type="button" class="btn-warning" onclick="openProsesModal()" style="background: #d97706; color: #ffffff; border: none; padding: 10px 18px; border-radius: var(--radius-sm); font-size: 13.5px; font-weight: 700; display: inline-flex; align-items: center; gap: 8px; cursor: pointer; transition: var(--transition);">
                        <i class="fa-solid fa-arrows-rotate"></i>
                        <span>Proses ke Kasir/Bank</span>
                    </button>

                    <!-- Tombol Setujui Langsung -->
                    <button type="button" class="btn-success" onclick="openApproveModal()">
                        <i class="fa-solid fa-check"></i>
                        <span>Setujui Langsung</span>
                    </button>
                @else
                    <!-- Jika status Diproses, tampilkan tombol Konfirmasi Selesai -->
                    <button type="button" class="btn-success" onclick="openApproveModal()" style="background: #10b981; color: #ffffff; border: none; padding: 10px 18px; border-radius: var(--radius-sm); font-size: 13.5px; font-weight: 700; display: inline-flex; align-items: center; gap: 8px; cursor: pointer; transition: var(--transition);">
                        <i class="fa-solid fa-check-double"></i>
                        <span>Konfirmasi Selesai / Disetujui</span>
                    </button>
                @endif
            @endif

            {{-- FITUR CETAK: Jika status Approved (Selesai), tombol Cetak Laporan aktif! --}}
            @if ($pengajuan->isApproved())
                <a href="{{ route('pengajuan.cetak', $pengajuan->id) }}" target="_blank" class="btn-primary">
                    <i class="fa-solid fa-print"></i>
                    <span>Cetak Laporan / Bukti Pengajuan</span>
                </a>
            @endif
        </div>
    </div>

    @if ($pengajuan->isRejected())
        <!-- Banner Informasi Pengajuan Ditolak & Tombol Edit -->
        <div style="background: #fef2f2; border: 1.5px solid #fecaca; border-left: 5px solid #dc2626; border-radius: 10px; padding: 18px 22px; margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; box-shadow: 0 2px 6px rgba(220, 38, 38, 0.08);">
            <div style="display: flex; align-items: center; gap: 14px;">
                <div style="width: 44px; height: 44px; border-radius: 12px; background: #fee2e2; color: #dc2626; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0;">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <div>
                    <div style="font-weight: 800; font-size: 15px; color: #991b1b; margin-bottom: 4px;">
                        Pengajuan Ini Ditolak oleh Admin
                    </div>
                    <div style="font-size: 13.5px; color: #b91c1c; line-height: 1.5;">
                        <strong>Catatan Admin / Alasan:</strong> {{ $pengajuan->catatan_admin ?: 'Tidak memenuhi syarat dokumen.' }}
                    </div>
                    @if ($user->isAdmin() || $pengajuan->user_id === $user->id)
                        <div style="font-size: 12.5px; color: #7f1d1d; margin-top: 4px;">
                            Anda dapat memperbaiki data rincian di bawah ini lalu mengirimkannya kembali. Riwayat status penolakan ini tetap akan tersimpan lengkap di sistem.
                        </div>
                    @endif
                </div>
            </div>
            @if ($user->isAdmin() || $pengajuan->user_id === $user->id)
                <a href="{{ route('pengajuan.edit', $pengajuan->id) }}" class="btn-primary" style="background: #dc2626; border-color: #dc2626; padding: 10px 20px; font-size: 13.5px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-pen-to-square"></i>
                    <span>Edit Pengajuan Sekarang</span>
                </a>
            @endif
        </div>
    @endif

    @if ($pengajuan->status === 'Diproses')
        <!-- Banner Informasi Sedang Diproses -->
        <div style="background: #fffbeb; border: 1.5px solid #fde68a; border-left: 5px solid #d97706; border-radius: 10px; padding: 16px 20px; margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; box-shadow: 0 2px 6px rgba(217, 119, 6, 0.08);">
            <div style="display: flex; align-items: center; gap: 14px;">
                <div style="width: 44px; height: 44px; border-radius: 12px; background: #fef3c7; color: #d97706; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0;">
                    <i class="fa-solid fa-arrows-rotate fa-spin"></i>
                </div>
                <div>
                    <div style="font-weight: 800; font-size: 15px; color: #92400e; margin-bottom: 3px;">
                        Pengajuan Sedang Dalam Proses Kasir / Transfer Bank
                    </div>
                    <div style="font-size: 13px; color: #b45309;">
                        Catatan: {{ $pengajuan->catatan_admin ?: 'Berkas telah diperiksa dan saat ini sedang menunggu antrean pencairan dana.' }}
                    </div>
                </div>
            </div>
            @if ($user->isAdmin())
                <button type="button" class="btn-success" onclick="openApproveModal()" style="padding: 9px 16px; font-size: 13px;">
                    <i class="fa-solid fa-check-double"></i>
                    <span>Konfirmasi Pembayaran Selesai</span>
                </button>
            @endif
        </div>
    @endif

    <!-- 2 Column Layout: Informasi Pengajuan & Detail Transaksi (Mockup 8) -->
    <div class="detail-grid">
        <!-- Card 1: Informasi Pengajuan -->
        <div class="detail-card">
            <h2 class="detail-card-title">
                <i class="fa-regular fa-file-lines" style="color: var(--primary);"></i>
                <span>Informasi Pengajuan</span>
            </h2>

            <div class="info-list">
                <div class="info-item">
                    <span class="info-label">No. Pengajuan</span>
                    <span class="info-value">{{ $pengajuan->no_pengajuan }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Tanggal</span>
                    <span class="info-value">{{ \Carbon\Carbon::parse($pengajuan->tanggal)->format('d/m/Y') }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Jenis Pengajuan</span>
                    <span class="info-value" style="color: var(--primary);">{{ $pengajuan->jenis }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Kode Transaksi</span>
                    <span class="info-value">{{ $pengajuan->kode_transaksi }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Pemohon (Staff)</span>
                    <span class="info-value">{{ $pengajuan->user->nama ?? '-' }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Dokumen Pendukung</span>
                    <span class="info-value">
                        @if ($pengajuan->dokumen_pendukung)
                            <a href="{{ route('pengajuan.dokumen', $pengajuan->id) }}" target="_blank" style="color: var(--primary); font-weight: 600; text-decoration: underline;">
                                <i class="fa-solid fa-paperclip"></i> Lihat / Unduh Dokumen
                            </a>
                        @else
                            <span style="color: #9ca3af;">Tidak ada dokumen</span>
                        @endif
                    </span>
                </div>
                @if ($pengajuan->catatan_admin)
                    <div class="info-item" style="align-items: flex-start;">
                        <span class="info-label">Catatan Admin</span>
                        <span class="info-value" style="color: {{ $pengajuan->isRejected() ? '#dc2626' : '#15803d' }};">
                            {{ $pengajuan->catatan_admin }}
                        </span>
                    </div>
                @endif
                @if ($pengajuan->approved_at)
                    <div class="info-item">
                        <span class="info-label">Waktu Approval</span>
                        <span class="info-value">{{ $pengajuan->approved_at->format('d/m/Y H:i') }}</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- Card 2: Detail Transaksi Table -->
        <div class="detail-card">
            <h2 class="detail-card-title">
                <i class="fa-solid fa-list" style="color: var(--primary);"></i>
                <span>Detail Transaksi</span>
            </h2>

            <div class="detail-table-wrap">
                <table class="detail-table">
                    <thead>
                        @if ($pengajuan->jenis === 'Offline')
                            <tr>
                                <th style="width: 40px; text-align: center;">No</th>
                                <th>No. PO</th>
                                <th>Pick Up / Drop</th>
                                <th>Ekspedisi</th>
                                <th>Top Up</th>
                                <th>Kode Jenis</th>
                                <th style="text-align: right;">Nominal</th>
                            </tr>
                        @else
                            <tr>
                                <th style="width: 40px; text-align: center;">No</th>
                                <th>No. PO / Rincian</th>
                                <th>Ekspedisi</th>
                                <th>Metode</th>
                                <th style="text-align: right;">Nominal</th>
                            </tr>
                        @endif
                    </thead>
                    <tbody>
                        @forelse ($pengajuan->details as $index => $detail)
                            <tr>
                                <td style="text-align: center;">{{ $index + 1 }}</td>
                                @if ($pengajuan->jenis === 'Offline')
                                    <td><strong>{{ $detail->no_po ?? '-' }}</strong></td>
                                    <td>
                                        <span class="status-badge {{ ($detail->pick_up_drop ?? '') === 'PICK UP' ? 'status-menunggu' : 'status-diproses' }}" style="font-size: 11px; padding: 2px 8px;">
                                            {{ $detail->pick_up_drop ?? '-' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span style="font-weight: 600; color: #1e293b;">{{ $detail->ekspedisi ?? '-' }}</span>
                                    </td>
                                    <td>
                                        <span style="font-weight: 600; color: #0284c7;">{{ $detail->metode ?? 'TUNAI' }}</span>
                                    </td>
                                    <td>
                                        <span style="background: #f1f5f9; padding: 2px 8px; border-radius: 4px; font-weight: 700; font-size: 11.5px;">
                                            {{ $detail->kode_transaksi ?? $pengajuan->kode_transaksi }}
                                        </span>
                                    </td>
                                @else
                                    <td>
                                        <strong>{{ $detail->no_po ?? '-' }}</strong>
                                        <div style="font-size: 12px; color: var(--text-muted);">{{ $detail->keterangan }}</div>
                                    </td>
                                    <td>{{ $detail->ekspedisi ?? '-' }}</td>
                                    <td>{{ $detail->metode ?? '-' }}</td>
                                @endif
                                <td style="text-align: right; font-family: 'Roboto Mono', 'Consolas', monospace; font-weight: 700; color: #0f172a;">
                                    Rp {{ number_format($detail->nominal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $pengajuan->jenis === 'Offline' ? 7 : 5 }}" style="text-align: center; color: var(--text-muted); padding: 20px;">
                                    Tidak ada rincian item.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="{{ $pengajuan->jenis === 'Offline' ? 6 : 4 }}" style="text-align: right; font-weight: 700;">Total Pengajuan</td>
                            <td style="text-align: right; font-family: 'Roboto Mono', 'Consolas', monospace; font-size: 15px; color: var(--primary); font-weight: 800;">
                                Rp {{ number_format($pengajuan->nominal, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- Card 3: Riwayat Status (Mockup 8) -->
    <div class="timeline-card">
        <h2 class="detail-card-title" style="margin-bottom: 16px;">
            <i class="fa-solid fa-clock-rotate-left" style="color: var(--primary);"></i>
            <span>Riwayat Status</span>
        </h2>

        <div style="overflow-x: auto;">
            <table class="timeline-table">
                <thead>
                    <tr>
                        <th style="width: 180px;">Tanggal & Waktu</th>
                        <th style="width: 220px;">Status</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengajuan->histories as $history)
                        <tr>
                            <td style="font-weight: 600; color: #475569; white-space: nowrap;">
                                {{ \Carbon\Carbon::parse($history->created_at)->format('d/m/Y H:i') }}
                            </td>
                            <td>
                                @if (in_array($history->status, ['Disetujui (Approved)', 'Selesai', 'Approved']))
                                    <span class="status-badge status-selesai">
                                        <i class="fa-solid fa-circle-check"></i>
                                        <span>{{ $history->status }}</span>
                                    </span>
                                @elseif ($history->status === 'Sedang Diproses' || $history->status === 'Diproses')
                                    <span class="status-badge status-diproses">
                                        <i class="fa-solid fa-arrows-rotate"></i>
                                        <span>{{ $history->status }}</span>
                                    </span>
                                @elseif ($history->status === 'Ditolak')
                                    <span class="status-badge status-ditolak">
                                        <i class="fa-solid fa-circle-xmark"></i>
                                        <span>{{ $history->status }}</span>
                                    </span>
                                @elseif ($history->status === 'Pengajuan Direvisi')
                                    <span class="status-badge" style="background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; font-size: 11.5px; padding: 3px 10px;">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                        <span>{{ $history->status }}</span>
                                    </span>
                                @elseif ($history->status === 'Pengajuan Dibuat')
                                    <span class="status-badge" style="background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; font-size: 11.5px; padding: 3px 10px;">
                                        <i class="fa-regular fa-file-lines"></i>
                                        <span>{{ $history->status }}</span>
                                    </span>
                                @else
                                    <span class="status-badge status-menunggu">
                                        <i class="fa-regular fa-clock"></i>
                                        <span>{{ $history->status }}</span>
                                    </span>
                                @endif
                            </td>
                            <td style="color: #334155; line-height: 1.45;">
                                {!! nl2br(e($history->keterangan)) !!}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($pengajuan->created_at)->format('d/m/Y H:i') }}</td>
                            <td>
                                <span class="status-badge" style="background: #f1f5f9; color: #475569;">Pengajuan Dibuat</span>
                            </td>
                            <td>Dibuat oleh {{ $pengajuan->user->nama ?? 'Staff' }}</td>
                        </tr>
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($pengajuan->created_at)->addMinutes(1)->format('d/m/Y H:i') }}</td>
                            <td>
                                <span class="status-badge status-menunggu">Menunggu Verifikasi</span>
                            </td>
                            <td>Menunggu persetujuan Admin</td>
                        </tr>
                        @if ($pengajuan->approved_at)
                            <tr>
                                <td>{{ $pengajuan->approved_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    @if ($pengajuan->status === 'Selesai')
                                        <span class="status-badge status-selesai">Disetujui (Approved)</span>
                                    @else
                                        <span class="status-badge status-ditolak">Ditolak</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($pengajuan->status === 'Selesai')
                                        Disetujui oleh Administrator. Bukti laporan pembayaran siap dicetak.
                                    @else
                                        Ditolak oleh Administrator. Alasan: <em>{{ $pengajuan->catatan_admin }}</em>
                                    @endif
                                </td>
                            </tr>
                        @endif
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Persetujuan (Approve) -->
    <div class="modal-backdrop" id="approveModal">
        <div class="modal-box">
            <div class="modal-header" style="background: #f0fdf4; border-bottom: 1px solid #bbf7d0;">
                <h3 style="color: #166534; display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-circle-check" style="color: #16a34a;"></i>
                    <span>Setujui Pengajuan #{{ $pengajuan->no_pengajuan }}</span>
                </h3>
                <button type="button" onclick="closeApproveModal()" style="background:none; border:none; font-size:18px; cursor:pointer; color:var(--text-muted);">&times;</button>
            </div>
            <form action="{{ route('pengajuan.approve', $pengajuan->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px 16px; margin-bottom: 16px;">
                        <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 4px;">Total Nominal yang Disetujui:</div>
                        <div style="font-size: 20px; font-weight: 800; color: #881337; font-family: 'Roboto Mono', 'Consolas', monospace;">Rp {{ number_format($pengajuan->nominal, 0, ',', '.') }}</div>
                    </div>
                    <p style="font-size: 13.5px; color: var(--text-muted); margin-bottom: 14px;">
                        Dengan menyetujui pengajuan ini, status transaksi akan diperbarui menjadi <strong>Disetujui (Approved)</strong> dan tombol Cetak Laporan/Bukti resmi langsung aktif.
                    </p>
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <label style="font-size: 13px; font-weight: 600; color: #334155;">Catatan Verifikasi (Opsional)</label>
                        <textarea 
                            name="catatan_admin" 
                            rows="3" 
                            style="width: 100%; border: 1.5px solid var(--border-color); border-radius: 8px; padding: 10px; font-size: 13.5px; outline: none;" 
                            placeholder="Pengajuan telah diperiksa dan disetujui."
                        >Pengajuan telah diperiksa dan disetujui.</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-outline" onclick="closeApproveModal()">Batal</button>
                    <button type="submit" class="btn-success">
                        <i class="fa-solid fa-check"></i>
                        <span>Ya, Setujui Sekarang</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Proses Kasir / Bank (Option A Workflow) -->
    <div class="modal-backdrop" id="prosesModal">
        <div class="modal-box">
            <div class="modal-header">
                <h3>Proses Pengajuan #{{ $pengajuan->no_pengajuan }} ke Kasir/Bank</h3>
                <button type="button" onclick="closeProsesModal()" style="background:none; border:none; font-size:18px; cursor:pointer; color:var(--text-muted);">&times;</button>
            </div>
            <form action="{{ route('pengajuan.proses', $pengajuan->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div style="background: #fffbeb; border: 1px solid #fde68a; border-radius: 8px; padding: 12px 14px; margin-bottom: 14px;">
                        <div style="font-size: 12px; font-weight: 700; color: #92400e; text-transform: uppercase; letter-spacing: 0.5px;">Status Akan Berubah: Sedang Diproses</div>
                        <div style="font-size: 18px; font-weight: 800; color: #b45309; margin-top: 4px; font-family: 'Roboto Mono', 'Consolas', monospace;">Rp {{ number_format($pengajuan->nominal, 0, ',', '.') }}</div>
                    </div>
                    <p style="font-size: 13.5px; color: var(--text-muted); margin-bottom: 14px; line-height: 1.5;">
                        Status transaksi akan dialihkan ke <strong>Sedang Diproses (Kasir/Bank)</strong>. Ini menandakan bahwa berkas sudah diverifikasi dan saat ini sedang menunggu antrean pencairan dana di Kasir atau transfer Bank.
                    </p>
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <label style="font-size: 13px; font-weight: 600; color: #334155;">Catatan Proses / Informasi Kasir (Opsional)</label>
                        <textarea 
                            name="catatan_admin" 
                            rows="3" 
                            style="width: 100%; border: 1.5px solid var(--border-color); border-radius: 8px; padding: 10px; font-size: 13.5px; outline: none;" 
                            placeholder="Contoh: Dokumen lengkap, sedang dalam antrean transfer bank Mandiri / kasir."
                        >Dokumen telah diverifikasi dan sedang dalam proses kasir/bank.</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-outline" onclick="closeProsesModal()">Batal</button>
                    <button type="submit" class="btn-warning" style="background: #d97706; color: #ffffff; border: none; padding: 10px 18px; border-radius: 8px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 7px;">
                        <i class="fa-solid fa-arrows-rotate"></i>
                        <span>Mulai Proses Kasir / Bank</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Penolakan Admin -->
    <div class="modal-backdrop" id="rejectModal">
        <div class="modal-box">
            <div class="modal-header">
                <h3>Tolak Pengajuan #{{ $pengajuan->no_pengajuan }}</h3>
                <button type="button" onclick="closeRejectModal()" style="background:none; border:none; font-size:18px; cursor:pointer; color:var(--text-muted);">&times;</button>
            </div>
            <form action="{{ route('pengajuan.reject', $pengajuan->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p style="font-size: 13.5px; color: var(--text-muted); margin-bottom: 14px;">
                        Silakan masukkan alasan atau catatan penolakan untuk disampaikan kepada Staff pemohon.
                    </p>
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <label style="font-size: 13px; font-weight: 600; color: #334155;">Alasan Penolakan</label>
                        <textarea 
                            name="catatan_admin" 
                            rows="4" 
                            style="width: 100%; border: 1.5px solid var(--border-color); border-radius: 8px; padding: 10px; font-size: 13.5px; outline: none;" 
                            placeholder="Contoh: Dokumen pendukung belum lengkap atau nominal tidak sesuai PO." 
                            required
                        ></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-outline" onclick="closeRejectModal()">Batal</button>
                    <button type="submit" class="btn-danger">Tolak Pengajuan</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function openProsesModal() {
        document.getElementById('prosesModal').style.display = 'flex';
    }

    function closeProsesModal() {
        document.getElementById('prosesModal').style.display = 'none';
    }

    function openApproveModal() {
        document.getElementById('approveModal').style.display = 'flex';
    }

    function closeApproveModal() {
        document.getElementById('approveModal').style.display = 'none';
    }

    function openRejectModal() {
        document.getElementById('rejectModal').style.display = 'flex';
    }

    function closeRejectModal() {
        document.getElementById('rejectModal').style.display = 'none';
    }

    window.addEventListener('click', function(e) {
        const prosModal = document.getElementById('prosesModal');
        const appModal = document.getElementById('approveModal');
        const rejModal = document.getElementById('rejectModal');
        if (e.target === prosModal) closeProsesModal();
        if (e.target === appModal) closeApproveModal();
        if (e.target === rejModal) closeRejectModal();
    });
</script>
@endpush
