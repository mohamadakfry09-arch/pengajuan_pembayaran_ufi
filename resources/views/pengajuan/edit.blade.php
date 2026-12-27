@extends('layouts.app')

@section('title', 'Edit & Ajukan Ulang Pengajuan #' . $pengajuan->no_pengajuan)

@push('styles')
<style>
    .create-page-header {
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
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

    .create-title-wrap h1 {
        font-size: 22px;
        font-weight: 800;
        color: var(--text-dark);
        letter-spacing: -0.4px;
        margin-bottom: 4px;
    }

    .create-title-wrap p {
        font-size: 13.5px;
        color: var(--text-muted);
    }

    /* Rejection Notice Banner */
    .rejection-notice-box {
        background: #fff1f2;
        border: 1.5px solid #fecdd3;
        border-left: 5px solid #e11d48;
        border-radius: var(--radius-lg);
        padding: 20px 24px;
        margin-bottom: 24px;
        display: flex;
        align-items: flex-start;
        gap: 16px;
        box-shadow: 0 2px 8px rgba(225, 29, 72, 0.06);
    }

    .rejection-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: #ffe4e6;
        color: #e11d48;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .rejection-content h3 {
        font-size: 15px;
        font-weight: 800;
        color: #9f1239;
        margin-bottom: 4px;
    }

    .rejection-content .rejection-reason {
        font-size: 13.5px;
        color: #be123c;
        margin-bottom: 6px;
        line-height: 1.5;
    }

    .rejection-content .rejection-hint {
        font-size: 12.5px;
        color: #881337;
        opacity: 0.9;
    }

    .form-card {
        background: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        padding: 28px;
        margin-bottom: 24px;
        transition: var(--transition);
    }

    .form-card:hover {
        box-shadow: var(--shadow-md);
    }

    .form-card-title {
        font-size: 15px;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 22px;
        display: flex;
        align-items: center;
        gap: 10px;
        padding-bottom: 12px;
        border-bottom: 1px solid #f1f5f9;
    }

    .form-card-title i {
        color: var(--primary);
    }

    .form-grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 22px 28px;
    }

    .form-field {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .form-label {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        letter-spacing: 0.2px;
    }

    /* Segmented Option Cards for Online / Offline */
    .segmented-radio-wrap {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
    }

    .radio-card-option {
        position: relative;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 18px;
        border: 1.5px solid var(--border-color);
        border-radius: var(--radius-sm);
        cursor: pointer;
        transition: var(--transition);
        background: #ffffff;
    }

    .radio-card-option input[type="radio"] {
        accent-color: var(--primary);
        width: 17px;
        height: 17px;
        cursor: pointer;
    }

    .radio-card-option:hover {
        border-color: #cbd5e1;
        background: #f8fafc;
    }

    .radio-card-option:has(input:checked) {
        border-color: var(--primary);
        background: #fff1f2;
        box-shadow: 0 0 0 1px var(--primary);
    }

    .radio-card-label {
        display: flex;
        flex-direction: column;
    }

    .radio-card-title {
        font-size: 13.5px;
        font-weight: 700;
        color: var(--text-dark);
    }

    .radio-card-sub {
        font-size: 11px;
        color: var(--text-muted);
    }

    .custom-input, .custom-select {
        height: 44px;
        padding: 0 14px;
        border: 1.5px solid var(--border-color);
        border-radius: var(--radius-sm);
        font-size: 13.5px;
        color: var(--text-dark);
        background: #ffffff;
        outline: none;
        transition: var(--transition);
        width: 100%;
    }

    .custom-input:focus, .custom-select:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px var(--primary-ring);
    }

    /* Data Transaksi Table */
    .transaksi-table-wrap {
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        overflow: hidden;
        margin-bottom: 16px;
        box-shadow: var(--shadow-xs);
    }

    .transaksi-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
    }

    .transaksi-table th {
        background: #f8fafc;
        padding: 12px 18px;
        font-weight: 700;
        font-size: 11.5px;
        color: #475569;
        text-align: left;
        border-bottom: 1px solid var(--border-color);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .transaksi-table td {
        padding: 12px 18px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .transaksi-table tbody tr:hover {
        background: #fafbfc;
    }

    .transaksi-table tbody tr:last-child td {
        border-bottom: none;
    }

    .table-input {
        height: 40px;
        padding: 0 12px;
        border: 1.5px solid var(--border-color);
        border-radius: var(--radius-sm);
        font-size: 13px;
        width: 100%;
        outline: none;
        transition: var(--transition);
        background: #ffffff;
    }

    .table-input:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px var(--primary-ring);
    }

    .table-select {
        height: 40px;
        padding: 0 10px;
        border: 1.5px solid var(--border-color);
        border-radius: var(--radius-sm);
        font-size: 13px;
        width: 100%;
        outline: none;
        transition: var(--transition);
        background: #ffffff;
        cursor: pointer;
        color: var(--text-dark);
    }

    .table-select:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px var(--primary-ring);
    }

    .btn-delete-row {
        background: #fee2e2;
        color: #dc2626;
        border: 1px solid #fecaca;
        width: 36px;
        height: 36px;
        border-radius: var(--radius-sm);
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: var(--transition);
    }

    .btn-delete-row:hover {
        background: #dc2626;
        color: #ffffff;
        transform: scale(1.05);
    }

    .btn-add-item {
        background: #fff1f2;
        color: var(--primary);
        border: 1.5px dashed #fecdd3;
        padding: 10px 18px;
        border-radius: var(--radius-sm);
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: var(--transition);
    }

    .btn-add-item:hover {
        background: var(--primary);
        color: #ffffff;
        border-style: solid;
        border-color: var(--primary);
    }

    .total-calc-bar {
        margin-top: 14px;
        padding: 14px 20px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: var(--radius-sm);
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 13.5px;
    }

    .total-calc-val {
        font-size: 18px;
        font-weight: 800;
        color: var(--text-dark);
        font-feature-settings: 'tnum';
    }

    /* Form Actions */
    .form-action-footer {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 14px;
        margin-top: 28px;
    }

    @media (max-width: 768px) {
        .form-grid-2 {
            grid-template-columns: 1fr;
        }
        .segmented-radio-wrap {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
    <div class="create-page-header">
        <div>
            <div class="breadcrumb-nav">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <i class="fa-solid fa-chevron-right" style="font-size: 10px;"></i>
                <a href="{{ route('pengajuan.index') }}">Pengajuan Pembayaran</a>
                <i class="fa-solid fa-chevron-right" style="font-size: 10px;"></i>
                <a href="{{ route('pengajuan.show', $pengajuan->id) }}">Detail #{{ $pengajuan->no_pengajuan }}</a>
                <i class="fa-solid fa-chevron-right" style="font-size: 10px;"></i>
                <span>Edit Pengajuan</span>
            </div>
            <div class="create-title-wrap">
                <h1>Edit & Ajukan Ulang Pengajuan #{{ $pengajuan->no_pengajuan }}</h1>
                <p>Perbaiki rincian transaksi dan kirimkan kembali pengajuan untuk diverifikasi oleh Admin.</p>
            </div>
        </div>
        <a href="{{ route('pengajuan.show', $pengajuan->id) }}" class="btn-outline">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Detail</span>
        </a>
    </div>

    <!-- Alert Banner: Informasi Penolakan Admin -->
    @if ($pengajuan->catatan_admin || $pengajuan->isRejected())
        <div class="rejection-notice-box">
            <div class="rejection-icon">
                <i class="fa-solid fa-circle-exclamation"></i>
            </div>
            <div class="rejection-content">
                <h3>Catatan Penolakan dari Admin</h3>
                <div class="rejection-reason">
                    <strong>Alasan / Koreksi:</strong> "{{ $pengajuan->catatan_admin ?: 'Silakan perbaiki berkas atau data rincian transaksi.' }}"
                </div>
                <div class="rejection-hint">
                    <i class="fa-solid fa-info-circle"></i> Seluruh riwayat penolakan sebelumnya <strong>tetap tersimpan</strong> di tabel Riwayat Status. Setelah disimpan, pengajuan ini akan otomatis beralih ke status <strong>Menunggu Verifikasi</strong> agar Admin dapat memeriksa kembali perbaikan Anda.
                </div>
            </div>
        </div>
    @endif

    <form action="{{ route('pengajuan.update', $pengajuan->id) }}" method="POST" enctype="multipart/form-data" id="pengajuanForm">
        @csrf
        @method('PUT')

        <!-- Card 1: Informasi Utama Pengajuan -->
        <div class="form-card">
            <h2 class="form-card-title">
                <i class="fa-solid fa-file-invoice"></i>
                <span>Informasi Pengajuan</span>
            </h2>

            <div class="form-grid-2">
                <!-- Jenis Pengajuan -->
                <div class="form-field">
                    <label class="form-label">Jenis Pengajuan Transaksi</label>
                    <div class="segmented-radio-wrap">
                        <label class="radio-card-option">
                            <input type="radio" name="jenis" value="Offline" {{ old('jenis', $pengajuan->jenis) === 'Offline' ? 'checked' : '' }} onchange="toggleJenisPengajuan(this.value)">
                            <div class="radio-card-label">
                                <span class="radio-card-title"><i class="fa-solid fa-money-bill-wave" style="color: #059669; margin-right: 4px;"></i> Tunai Offline</span>
                                <span class="radio-card-sub">Formulir V (Pick Up/Drop, Ekspedisi)</span>
                            </div>
                        </label>
                        <label class="radio-card-option">
                            <input type="radio" name="jenis" value="Online" {{ old('jenis', $pengajuan->jenis) === 'Online' ? 'checked' : '' }} onchange="toggleJenisPengajuan(this.value)">
                            <div class="radio-card-label">
                                <span class="radio-card-title"><i class="fa-solid fa-globe" style="color: #2563eb; margin-right: 4px;"></i> Tunai Online</span>
                                <span class="radio-card-sub">Transfer Bank / E-Banking</span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Tanggal Pengajuan -->
                <div class="form-field">
                    <label class="form-label" for="tanggal">Tanggal Pengajuan</label>
                    <input 
                        type="date" 
                        name="tanggal" 
                        id="tanggal" 
                        class="custom-input" 
                        value="{{ old('tanggal', \Carbon\Carbon::parse($pengajuan->tanggal)->format('Y-m-d')) }}" 
                        required
                    >
                </div>

                <!-- Kode Jenis Transaksi -->
                <div class="form-field">
                    <label class="form-label" for="kode_transaksi">Kode Jenis Transaksi</label>
                    <select name="kode_transaksi" id="kode_transaksi" class="custom-select" required onchange="handleKodeChange(this)">
                        <option value="">-- Pilih Kode Jenis Transaksi --</option>
                        @foreach ($jenisTransaksis as $jt)
                            <option value="{{ $jt->kode }}" data-nama="{{ $jt->nama_jenis }}" {{ old('kode_transaksi', $pengajuan->kode_transaksi) == $jt->kode ? 'selected' : '' }}>
                                {{ $jt->kode }} — {{ $jt->nama_jenis }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Nominal Total -->
                <div class="form-field">
                    <label class="form-label" for="nominal">Total Nominal Keseluruhan (Rp)</label>
                    <input 
                        type="number" 
                        name="nominal" 
                        id="nominal" 
                        class="custom-input" 
                        placeholder="Ketik total nominal (Rp)" 
                        value="{{ old('nominal', round($pengajuan->nominal)) }}"
                        min="0"
                        required
                    >
                </div>

                <!-- Dokumen Pendukung -->
                <div class="form-field" style="grid-column: 1 / -1;">
                    <label class="form-label" for="dokumen_pendukung">Dokumen Pendukung (Opsional, PDF/JPG/PNG maks. 2 MB)</label>
                    <input
                        type="file"
                        name="dokumen_pendukung"
                        id="dokumen_pendukung"
                        class="custom-input"
                        accept=".pdf,.jpg,.jpeg,.png"
                    >
                    @if ($pengajuan->dokumen_pendukung)
                        <span style="font-size: 0.78rem; color: #4b5563; margin-top: 4px;">
                            File saat ini: <a href="{{ route('pengajuan.dokumen', $pengajuan->id) }}" target="_blank" style="color: #9e1c24; font-weight: 600;">Lihat Dokumen</a> (biarkan kosong jika tidak ingin mengganti).
                        </span>
                    @endif
                    @error('dokumen_pendukung')
                        <span style="color: #dc2626; font-size: 0.78rem; margin-top: 4px;">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Card 2: Rincian Item Transaksi -->
        <div class="form-card">
            <h2 class="form-card-title" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-list-check"></i>
                    <span>Rincian Item Transaksi</span>
                </div>
                <div id="jenisModeBadge">
                    <!-- Populated by JS -->
                </div>
            </h2>

            <div class="transaksi-table-wrap" style="overflow-x: auto;">
                <table class="transaksi-table" id="tableTransaksi">
                    <thead id="theadTransaksi">
                        <!-- Populated by JS -->
                    </thead>
                    <tbody id="tbodyTransaksi">
                        <!-- Populated by JS -->
                    </tbody>
                </table>
            </div>

            <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px;">
                <button type="button" class="btn-add-item" onclick="addRow()">
                    <i class="fa-solid fa-plus"></i>
                    <span>Tambah Baris Transaksi</span>
                </button>

                <div class="total-calc-bar" style="margin-top: 0; min-width: 280px;">
                    <span style="font-weight: 600; color: #64748b;">Akumulasi Rincian:</span>
                    <span class="total-calc-val" id="displayAkumulasi">Rp 0</span>
                </div>
            </div>
        </div>

        <!-- Form Action Footer -->
        <div class="form-action-footer">
            <a href="{{ route('pengajuan.show', $pengajuan->id) }}" class="btn-outline" style="padding: 11px 24px;">Batal</a>
            <button type="submit" class="btn-primary" style="padding: 11px 32px; background: #2563eb; border-color: #2563eb;">
                <i class="fa-solid fa-paper-plane"></i>
                <span>Simpan Perubahan & Ajukan Ulang</span>
            </button>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    let rowIndex = 0;
    
    // Data rincian yang sudah tersimpan sebelumnya
    const initialDetails = @json($pengajuan->details);

    function getCurrentJenis() {
        const checked = document.querySelector('input[name="jenis"]:checked');
        return checked ? checked.value : '{{ $pengajuan->jenis }}';
    }

    function getHeaderHtml(jenis) {
        if (jenis === 'Offline') {
            return `
                <tr>
                    <th style="width: 45px; text-align: center;">No</th>
                    <th style="min-width: 170px;">No. PO (Ketik Manual)</th>
                    <th style="min-width: 140px;">Pick Up / Drop</th>
                    <th style="min-width: 140px;">Ekspedisi</th>
                    <th style="min-width: 120px;">Top Up</th>
                    <th style="min-width: 150px;">Kode Jenis Transaksi</th>
                    <th style="min-width: 160px;">Nominal (Rp)</th>
                    <th style="width: 50px; text-align: center;">Aksi</th>
                </tr>
            `;
        } else {
            return `
                <tr>
                    <th style="width: 45px; text-align: center;">No</th>
                    <th style="min-width: 200px;">No. Purchase Order (PO)</th>
                    <th style="min-width: 220px;">Keterangan / Keperluan</th>
                    <th style="min-width: 160px;">Kode Jenis Transaksi</th>
                    <th style="min-width: 180px;">Nominal (Rp)</th>
                    <th style="width: 50px; text-align: center;">Aksi</th>
                </tr>
            `;
        }
    }

    function getRowHtml(idx, no, jenis, values = {}) {
        const po = values.no_po || '';
        const nominal = values.nominal ? Math.round(values.nominal) : '';
        const pickUpDrop = values.pick_up_drop || 'PICK UP';
        const ekspedisi = values.ekspedisi || 'TIKI';
        const metode = values.metode || 'TUNAI';
        const kodeTransaksi = values.kode_transaksi || (document.getElementById('kode_transaksi')?.value || '{{ $pengajuan->kode_transaksi }}');
        const keterangan = values.keterangan || '';

        if (jenis === 'Offline') {
            return `
                <td class="row-number" style="font-weight: 700; text-align: center; color: #64748b;">${no}</td>
                <td>
                    <input type="text" name="items[${idx}][no_po]" class="table-input item-po" value="${po}" placeholder="Ketik Manual (cth: INDOAPPAREL)" required>
                </td>
                <td>
                    <select name="items[${idx}][pick_up_drop]" class="table-select item-pickup">
                        <option value="PICK UP" ${pickUpDrop === 'PICK UP' ? 'selected' : ''}>PICK UP</option>
                        <option value="DROP" ${pickUpDrop === 'DROP' ? 'selected' : ''}>DROP</option>
                    </select>
                </td>
                <td>
                    <select name="items[${idx}][ekspedisi]" class="table-select item-ekspedisi">
                        <option value="TIKI" ${ekspedisi === 'TIKI' ? 'selected' : ''}>TIKI</option>
                        <option value="GOSEND" ${ekspedisi === 'GOSEND' ? 'selected' : ''}>GOSEND</option>
                        <option value="JNE" ${ekspedisi === 'JNE' ? 'selected' : ''}>JNE</option>
                        <option value="J&T" ${ekspedisi === 'J&T' ? 'selected' : ''}>J&T</option>
                        <option value="SiCepat" ${ekspedisi === 'SiCepat' ? 'selected' : ''}>SiCepat</option>
                        <option value="GrabExpress" ${ekspedisi === 'GrabExpress' ? 'selected' : ''}>GrabExpress</option>
                        <option value="Lainnya" ${ekspedisi === 'Lainnya' ? 'selected' : ''}>Lainnya</option>
                    </select>
                </td>
                <td>
                    <select name="items[${idx}][metode]" class="table-select item-metode">
                        <option value="TUNAI" ${metode === 'TUNAI' ? 'selected' : ''}>TUNAI</option>
                        <option value="SIJAGO" ${metode === 'SIJAGO' ? 'selected' : ''}>SIJAGO</option>
                    </select>
                </td>
                <td>
                    <select name="items[${idx}][kode_transaksi]" class="table-select item-kode">
                        <option value="1" ${kodeTransaksi === '1' ? 'selected' : ''}>1 (Cash In Advance)</option>
                        <option value="2" ${kodeTransaksi === '2' ? 'selected' : ''}>2 (Delivery Order)</option>
                        <option value="3" ${kodeTransaksi === '3' ? 'selected' : ''}>3 (Settlement)</option>
                        <option value="4" ${kodeTransaksi === '4' ? 'selected' : ''}>4 (Other)</option>
                    </select>
                </td>
                <td>
                    <input type="number" name="items[${idx}][nominal]" class="table-input item-nominal" value="${nominal}" placeholder="Ketik nominal..." min="0" oninput="calculateTotal()" required>
                </td>
                <td style="text-align: center;">
                    <button type="button" class="btn-delete-row" onclick="removeRow(this)" title="Hapus Baris">
                        <i class="fa-regular fa-trash-can"></i>
                    </button>
                </td>
            `;
        } else {
            return `
                <td class="row-number" style="font-weight: 700; text-align: center; color: #64748b;">${no}</td>
                <td>
                    <input type="text" name="items[${idx}][no_po]" class="table-input item-po" value="${po}" placeholder="Ketik No. PO (cth: PO-001)" required>
                </td>
                <td>
                    <input type="text" name="items[${idx}][keterangan]" class="table-input item-keterangan" value="${keterangan}" placeholder="Keterangan pengajuan transfer">
                </td>
                <td>
                    <input type="text" name="items[${idx}][kode_transaksi]" class="table-input item-kode" value="${kodeTransaksi}" placeholder="Kode transaksi" readonly style="background: #f8fafc;">
                </td>
                <td>
                    <input type="number" name="items[${idx}][nominal]" class="table-input item-nominal" value="${nominal}" placeholder="Ketik nominal..." min="0" oninput="calculateTotal()" required>
                </td>
                <td style="text-align: center;">
                    <button type="button" class="btn-delete-row" onclick="removeRow(this)" title="Hapus Baris">
                        <i class="fa-regular fa-trash-can"></i>
                    </button>
                </td>
            `;
        }
    }

    function toggleJenisPengajuan(newJenis, rowsData = null) {
        let currentRows = rowsData;
        
        if (!currentRows) {
            currentRows = [];
            document.querySelectorAll('#tbodyTransaksi tr').forEach((tr) => {
                currentRows.push({
                    no_po: tr.querySelector('.item-po')?.value || '',
                    nominal: tr.querySelector('.item-nominal')?.value || '',
                    pick_up_drop: tr.querySelector('.item-pickup')?.value || 'PICK UP',
                    ekspedisi: tr.querySelector('.item-ekspedisi')?.value || 'TIKI',
                    metode: tr.querySelector('.item-metode')?.value || 'TUNAI',
                    kode_transaksi: tr.querySelector('.item-kode')?.value || '',
                    keterangan: tr.querySelector('.item-keterangan')?.value || '',
                });
            });
        }

        if (currentRows.length === 0) {
            currentRows.push({});
        }

        // Update Table Header
        document.getElementById('theadTransaksi').innerHTML = getHeaderHtml(newJenis);

        // Re-render Rows
        const tbody = document.getElementById('tbodyTransaksi');
        tbody.innerHTML = '';
        currentRows.forEach((val, i) => {
            const tr = document.createElement('tr');
            tr.setAttribute('data-row', i + 1);
            tr.innerHTML = getRowHtml(i, i + 1, newJenis, val);
            tbody.appendChild(tr);
        });
        rowIndex = currentRows.length;

        // Update header banner / badge
        const badgeEl = document.getElementById('jenisModeBadge');
        if (badgeEl) {
            if (newJenis === 'Offline') {
                badgeEl.innerHTML = '<span class="status-badge status-diproses" style="font-size: 11.5px; padding: 5px 12px; font-weight: 700;"><i class="fa-solid fa-money-bill-wave"></i> Formulir V: Tunai Offline</span>';
            } else {
                badgeEl.innerHTML = '<span class="status-badge status-menunggu" style="font-size: 11.5px; padding: 5px 12px; font-weight: 700;"><i class="fa-solid fa-globe"></i> Pengajuan Transfer Online</span>';
            }
        }

        calculateTotal();
    }

    function addRow() {
        const jenis = getCurrentJenis();
        const tbody = document.getElementById('tbodyTransaksi');
        const rowsCount = tbody.querySelectorAll('tr').length;
        const nextNo = rowsCount + 1;

        const tr = document.createElement('tr');
        tr.setAttribute('data-row', nextNo);
        tr.innerHTML = getRowHtml(rowIndex, nextNo, jenis);
        tbody.appendChild(tr);
        rowIndex++;
        calculateTotal();
    }

    function removeRow(btn) {
        const tbody = document.getElementById('tbodyTransaksi');
        if (tbody.querySelectorAll('tr').length <= 1) {
            alert('Minimal harus ada 1 baris rincian transaksi.');
            return;
        }
        btn.closest('tr').remove();
        reindexRows();
        calculateTotal();
    }

    function reindexRows() {
        const rows = document.querySelectorAll('#tbodyTransaksi tr');
        rows.forEach((row, i) => {
            row.querySelector('.row-number').innerText = i + 1;
        });
    }

    function calculateTotal() {
        let sum = 0;
        let hasValue = false;
        document.querySelectorAll('.item-nominal').forEach(input => {
            const val = parseFloat(input.value);
            if (!isNaN(val) && val > 0) {
                sum += val;
                hasValue = true;
            }
        });

        const displayEl = document.getElementById('displayAkumulasi');
        if (displayEl) {
            displayEl.innerText = hasValue ? 'Rp ' + sum.toLocaleString('id-ID') : 'Rp 0';
        }

        const nominalInput = document.getElementById('nominal');
        if (nominalInput && hasValue) {
            nominalInput.value = sum;
        }
    }

    function handleKodeChange(selectEl) {
        const kode = selectEl.value;

        if (getCurrentJenis() === 'Online') {
            document.querySelectorAll('.item-kode').forEach(input => {
                if (kode) {
                    input.value = kode;
                }
            });
        }
    }

    // Initialize on page load with existing details
    document.addEventListener('DOMContentLoaded', function() {
        const initData = (initialDetails && initialDetails.length > 0) ? initialDetails : null;
        toggleJenisPengajuan(getCurrentJenis(), initData);

        const nominalInput = document.getElementById('nominal');
        if (nominalInput) {
            nominalInput.addEventListener('input', function() {
                const totalVal = parseFloat(this.value);
                const itemInputs = document.querySelectorAll('.item-nominal');
                if (itemInputs.length === 1 && (!itemInputs[0].value || itemInputs[0].value == 0)) {
                    itemInputs[0].value = this.value || '';
                }
                const displayEl = document.getElementById('displayAkumulasi');
                if (displayEl) {
                    displayEl.innerText = (!isNaN(totalVal) && totalVal > 0) 
                        ? 'Rp ' + totalVal.toLocaleString('id-ID') 
                        : 'Rp 0';
                }
            });
        }
    });
</script>
@endpush
