@extends('layouts.app')

@section('title', 'Kode Jenis Transaksi')

@push('styles')
<style>
    .page-header-block {
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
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
    }

    .table-card {
        background: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
    }

    .custom-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }

    .custom-table th {
        background: #f8fafc;
        padding: 14px 20px;
        font-weight: 700;
        font-size: 12.5px;
        color: #475569;
        text-transform: uppercase;
        border-bottom: 1px solid var(--border-color);
    }

    .custom-table td {
        padding: 16px 20px;
        border-bottom: 1px solid #f1f5f9;
        color: #334155;
    }

    .custom-table tbody tr:hover {
        background: #f8fafc;
    }

    .btn-action-icon {
        width: 32px;
        height: 32px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        cursor: pointer;
        transition: var(--transition);
        font-size: 13px;
    }

    .btn-edit-icon {
        background: #eff6ff;
        color: #2563eb;
    }

    .btn-edit-icon:hover {
        background: #2563eb;
        color: #ffffff;
    }

    .btn-delete-icon {
        background: #fef2f2;
        color: #dc2626;
    }

    .btn-delete-icon:hover {
        background: #dc2626;
        color: #ffffff;
    }

    /* Modal */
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
        max-width: 460px;
        border-radius: 14px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        overflow: hidden;
    }

    .modal-header {
        padding: 18px 24px;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .modal-header h3 {
        font-size: 16px;
        font-weight: 700;
    }

    .modal-body {
        padding: 20px 24px;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .modal-footer {
        padding: 16px 24px;
        background: #f8fafc;
        border-top: 1px solid var(--border-color);
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }

    .form-input {
        width: 100%;
        height: 42px;
        padding: 0 12px;
        border: 1.5px solid var(--border-color);
        border-radius: 8px;
        font-size: 13.5px;
        outline: none;
    }

    .form-input:focus {
        border-color: var(--primary);
    }
</style>
@endpush

@section('content')
    <div class="page-header-block">
        <div>
            <div class="breadcrumb-nav">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <i class="fa-solid fa-chevron-right" style="font-size: 10px;"></i>
                <span>Master Data</span>
                <i class="fa-solid fa-chevron-right" style="font-size: 10px;"></i>
                <span>Kode Jenis Transaksi</span>
            </div>
            <h1 class="page-title">Kode Jenis Transaksi</h1>
        </div>

        <button type="button" class="btn-primary" onclick="openCreateModal()">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Kode</span>
        </button>
    </div>

    <div class="table-card">
        <table class="custom-table">
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Kode</th>
                    <th>Nama Jenis Transaksi</th>
                    <th>Nominal Default</th>
                    <th style="width: 100px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($jenisTransaksis as $index => $jt)
                    <tr>
                        <td>{{ $jenisTransaksis->firstItem() + $index }}</td>
                        <td style="font-family: monospace; font-size: 14px; font-weight: 700; color: #1e293b;">
                            {{ $jt->kode }}
                        </td>
                        <td style="font-weight: 600;">{{ $jt->nama_jenis }}</td>
                        <td style="font-family: monospace; font-weight: 700; color: var(--primary);">
                            Rp {{ number_format($jt->nominal_default, 0, ',', '.') }}
                        </td>
                        <td style="text-align: center;">
                            <div style="display: flex; justify-content: center; gap: 8px;">
                                <button type="button" class="btn-action-icon btn-edit-icon" onclick="openEditModal({{ $jt->id }}, '{{ $jt->kode }}', '{{ $jt->nama_jenis }}', {{ $jt->nominal_default }})" title="Ubah Data">
                                    <i class="fa-regular fa-pen-to-square"></i>
                                </button>
                                <form action="{{ route('master.jenis-transaksi.destroy', $jt->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kode transaksi ini?')" style="margin: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action-icon btn-delete-icon" title="Hapus Data">
                                        <i class="fa-regular fa-trash-can"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 30px; color: var(--text-muted);">
                            Belum ada data kode transaksi tersimpan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if ($jenisTransaksis->total() > 0)
            <div class="pagination-bar">
                <div class="pagination-info">
                    <span class="pagination-info-badge">
                        <i class="fa-solid fa-receipt"></i>
                    </span>
                    <span>Menampilkan <strong>{{ $jenisTransaksis->firstItem() }}</strong> &ndash; <strong>{{ $jenisTransaksis->lastItem() }}</strong> dari <strong>{{ $jenisTransaksis->total() }}</strong> data jenis transaksi</span>
                </div>
                @if ($jenisTransaksis->hasPages())
                    <div class="pagination-controls">
                        {{ $jenisTransaksis->links() }}
                    </div>
                @endif
            </div>
        @endif
    </div>

    <!-- Modal Tambah Kode -->
    <div class="modal-backdrop" id="modalCreate">
        <div class="modal-box">
            <div class="modal-header">
                <h3>Tambah Kode Jenis Transaksi</h3>
                <button type="button" onclick="closeModal('modalCreate')" style="background:none; border:none; font-size:18px; cursor:pointer;">&times;</button>
            </div>
            <form action="{{ route('master.jenis-transaksi.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div>
                        <label style="font-size: 13px; font-weight: 600; margin-bottom: 6px; display: block;">Kode Transaksi</label>
                        <input type="text" name="kode" class="form-input" placeholder="Contoh: 901234567894" required>
                    </div>
                    <div>
                        <label style="font-size: 13px; font-weight: 600; margin-bottom: 6px; display: block;">Nama Jenis Transaksi</label>
                        <input type="text" name="nama_jenis" class="form-input" placeholder="Contoh: Operasional Logistik" required>
                    </div>
                    <div>
                        <label style="font-size: 13px; font-weight: 600; margin-bottom: 6px; display: block;">Nominal Default (Rp)</label>
                        <input type="number" name="nominal_default" class="form-input" placeholder="0" min="0" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-outline" onclick="closeModal('modalCreate')">Batal</button>
                    <button type="submit" class="btn-primary">Simpan Kode</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Ubah Kode -->
    <div class="modal-backdrop" id="modalEdit">
        <div class="modal-box">
            <div class="modal-header">
                <h3>Ubah Kode Jenis Transaksi</h3>
                <button type="button" onclick="closeModal('modalEdit')" style="background:none; border:none; font-size:18px; cursor:pointer;">&times;</button>
            </div>
            <form id="formEditJT" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div>
                        <label style="font-size: 13px; font-weight: 600; margin-bottom: 6px; display: block;">Kode Transaksi</label>
                        <input type="text" name="kode" id="edit_kode" class="form-input" required>
                    </div>
                    <div>
                        <label style="font-size: 13px; font-weight: 600; margin-bottom: 6px; display: block;">Nama Jenis Transaksi</label>
                        <input type="text" name="nama_jenis" id="edit_nama_jenis" class="form-input" required>
                    </div>
                    <div>
                        <label style="font-size: 13px; font-weight: 600; margin-bottom: 6px; display: block;">Nominal Default (Rp)</label>
                        <input type="number" name="nominal_default" id="edit_nominal_default" class="form-input" min="0" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-outline" onclick="closeModal('modalEdit')">Batal</button>
                    <button type="submit" class="btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function openCreateModal() {
        document.getElementById('modalCreate').style.display = 'flex';
    }

    function openEditModal(id, kode, nama, nominal) {
        document.getElementById('edit_kode').value = kode;
        document.getElementById('edit_nama_jenis').value = nama;
        document.getElementById('edit_nominal_default').value = nominal;
        document.getElementById('formEditJT').action = `/master/jenis-transaksi/${id}`;
        document.getElementById('modalEdit').style.display = 'flex';
    }

    function closeModal(id) {
        document.getElementById(id).style.display = 'none';
    }
</script>
@endpush
