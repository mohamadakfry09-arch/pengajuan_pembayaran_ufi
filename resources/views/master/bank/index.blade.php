@extends('layouts.app')

@section('title', 'Data Bank')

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
                <span>Data Bank</span>
            </div>
            <h1 class="page-title">Data Bank</h1>
        </div>

        <button type="button" class="btn-primary" onclick="openCreateModal()">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Bank</span>
        </button>
    </div>

    <div class="table-card">
        <table class="custom-table">
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Nama Bank</th>
                    <th>No. Rekening</th>
                    <th>Atas Nama</th>
                    <th style="width: 100px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($banks as $index => $bank)
                    <tr>
                        <td>{{ $banks->firstItem() + $index }}</td>
                        <td style="font-weight: 700; color: #1e293b;">{{ $bank->nama_bank }}</td>
                        <td style="font-family: monospace; font-size: 14px;">{{ $bank->no_rekening }}</td>
                        <td>{{ $bank->atas_nama }}</td>
                        <td style="text-align: center;">
                            <div style="display: flex; justify-content: center; gap: 8px;">
                                <button type="button" class="btn-action-icon btn-edit-icon" onclick="openEditModal({{ $bank->id }}, '{{ $bank->nama_bank }}', '{{ $bank->no_rekening }}', '{{ $bank->atas_nama }}')" title="Ubah Data">
                                    <i class="fa-regular fa-pen-to-square"></i>
                                </button>
                                <form action="{{ route('master.bank.destroy', $bank->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus bank ini?')" style="margin: 0;">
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
                            Belum ada data bank tersimpan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if ($banks->total() > 0)
            <div class="pagination-bar">
                <div class="pagination-info">
                    <span class="pagination-info-badge">
                        <i class="fa-solid fa-building-columns"></i>
                    </span>
                    <span>Menampilkan <strong>{{ $banks->firstItem() }}</strong> &ndash; <strong>{{ $banks->lastItem() }}</strong> dari <strong>{{ $banks->total() }}</strong> data bank</span>
                </div>
                @if ($banks->hasPages())
                    <div class="pagination-controls">
                        {{ $banks->links() }}
                    </div>
                @endif
            </div>
        @endif
    </div>

    <!-- Modal Tambah Bank -->
    <div class="modal-backdrop" id="modalCreate">
        <div class="modal-box">
            <div class="modal-header">
                <h3>Tambah Data Bank</h3>
                <button type="button" onclick="closeModal('modalCreate')" style="background:none; border:none; font-size:18px; cursor:pointer;">&times;</button>
            </div>
            <form action="{{ route('master.bank.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div>
                        <label style="font-size: 13px; font-weight: 600; margin-bottom: 6px; display: block;">Nama Bank</label>
                        <input type="text" name="nama_bank" class="form-input" placeholder="Contoh: BCA, Mandiri, BNI" required>
                    </div>
                    <div>
                        <label style="font-size: 13px; font-weight: 600; margin-bottom: 6px; display: block;">Nomor Rekening</label>
                        <input type="text" name="no_rekening" class="form-input" placeholder="Masukkan nomor rekening" required>
                    </div>
                    <div>
                        <label style="font-size: 13px; font-weight: 600; margin-bottom: 6px; display: block;">Atas Nama</label>
                        <input type="text" name="atas_nama" class="form-input" value="PT Universal Furniture" placeholder="Nama pemilik rekening" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-outline" onclick="closeModal('modalCreate')">Batal</button>
                    <button type="submit" class="btn-primary">Simpan Bank</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Ubah Bank -->
    <div class="modal-backdrop" id="modalEdit">
        <div class="modal-box">
            <div class="modal-header">
                <h3>Ubah Data Bank</h3>
                <button type="button" onclick="closeModal('modalEdit')" style="background:none; border:none; font-size:18px; cursor:pointer;">&times;</button>
            </div>
            <form id="formEditBank" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div>
                        <label style="font-size: 13px; font-weight: 600; margin-bottom: 6px; display: block;">Nama Bank</label>
                        <input type="text" name="nama_bank" id="edit_nama_bank" class="form-input" required>
                    </div>
                    <div>
                        <label style="font-size: 13px; font-weight: 600; margin-bottom: 6px; display: block;">Nomor Rekening</label>
                        <input type="text" name="no_rekening" id="edit_no_rekening" class="form-input" required>
                    </div>
                    <div>
                        <label style="font-size: 13px; font-weight: 600; margin-bottom: 6px; display: block;">Atas Nama</label>
                        <input type="text" name="atas_nama" id="edit_atas_nama" class="form-input" required>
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

    function openEditModal(id, nama, rekening, atasNama) {
        document.getElementById('edit_nama_bank').value = nama;
        document.getElementById('edit_no_rekening').value = rekening;
        document.getElementById('edit_atas_nama').value = atasNama;
        document.getElementById('formEditBank').action = `/master/bank/${id}`;
        document.getElementById('modalEdit').style.display = 'flex';
    }

    function closeModal(id) {
        document.getElementById(id).style.display = 'none';
    }
</script>
@endpush
