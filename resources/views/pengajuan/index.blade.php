@extends('layouts.app')

@section('title', 'Data Pengajuan Pembayaran')

@push('styles')
<style>
    .page-header-block {
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }

    .page-title-wrap h1 {
        font-size: 22px;
        font-weight: 800;
        color: var(--text-dark);
        letter-spacing: -0.4px;
        margin-bottom: 4px;
    }

    .page-title-wrap p {
        font-size: 13.5px;
        color: var(--text-muted);
    }

    /* Filter & Search Bar */
    .filter-search-card {
        background: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-lg);
        padding: 16px 20px;
        margin-bottom: 24px;
        box-shadow: var(--shadow-sm);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }

    .search-input-wrap {
        position: relative;
        flex: 1;
        min-width: 280px;
        display: flex;
        align-items: center;
    }

    .search-icon {
        position: absolute;
        left: 14px;
        color: #94a3b8;
        font-size: 14px;
    }

    .search-input {
        width: 100%;
        height: 42px;
        padding: 0 16px 0 42px;
        border: 1.5px solid var(--border-color);
        border-radius: var(--radius-sm);
        font-size: 13.5px;
        background: #f8fafc;
        outline: none;
        transition: var(--transition);
        color: var(--text-dark);
    }

    .search-input:focus {
        background: #ffffff;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px var(--primary-ring);
    }

    .filter-group {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .filter-status-select {
        height: 42px;
        padding: 0 36px 0 16px;
        border: 1.5px solid var(--border-color);
        border-radius: var(--radius-sm);
        font-size: 13.5px;
        font-weight: 500;
        background: #ffffff;
        outline: none;
        color: #334155;
        min-width: 180px;
        cursor: pointer;
        transition: var(--transition);
        appearance: none;
        background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 12px center;
        background-size: 15px;
    }

    .filter-status-select:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px var(--primary-ring);
    }

    /* Table Container */
    .table-card {
        background: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
    }

    .table-container {
        width: 100%;
        overflow-x: auto;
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
        font-size: 11.5px;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        border-bottom: 1px solid var(--border-color);
        white-space: nowrap;
    }

    .custom-table td {
        padding: 16px 20px;
        border-bottom: 1px solid #f1f5f9;
        color: #334155;
        vertical-align: middle;
    }

    .custom-table tbody tr:hover {
        background: #f8fafc;
    }

    .nominal-cell {
        font-family: 'Roboto Mono', 'Consolas', monospace;
        font-weight: 700;
        color: #0f172a;
        font-size: 13.5px;
        letter-spacing: -0.2px;
        font-variant-numeric: tabular-nums;
    }

    .btn-action-view {
        width: 36px;
        height: 36px;
        border-radius: var(--radius-sm);
        background: #fff1f2;
        color: var(--primary);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: var(--transition);
        border: 1px solid #fecdd3;
    }

    .btn-action-view:hover {
        background: var(--primary);
        color: #ffffff;
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(136, 19, 55, 0.3);
    }

    .btn-action-approve {
        width: 36px;
        height: 36px;
        border-radius: var(--radius-sm);
        background: #ecfdf5;
        color: #059669;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #a7f3d0;
        cursor: pointer;
        transition: var(--transition);
        font-size: 13.5px;
    }

    .btn-action-approve:hover {
        background: #10b981;
        color: #ffffff;
        border-color: #10b981;
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(16, 185, 129, 0.35);
    }

    /* Empty State in Table */
    .empty-table-state {
        text-align: center;
        padding: 56px 20px;
    }

    .empty-table-icon {
        width: 68px;
        height: 68px;
        border-radius: 50%;
        background: #f1f5f9;
        border: 2px dashed #cbd5e1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        color: #94a3b8;
        margin-bottom: 16px;
    }

    .empty-table-title {
        font-size: 16px;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 6px;
    }

    .empty-table-sub {
        font-size: 13.5px;
        color: var(--text-muted);
        max-width: 400px;
        margin: 0 auto 20px auto;
    }

    /* Status Segmented Tabs */
    .status-tabs-nav {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 22px;
        overflow-x: auto;
        padding-bottom: 4px;
    }

    .status-tab-item {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        border-radius: var(--radius-sm);
        background: #ffffff;
        border: 1.5px solid var(--border-color);
        font-size: 13.5px;
        font-weight: 600;
        color: var(--text-dark);
        text-decoration: none;
        transition: var(--transition);
        white-space: nowrap;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
    }

    .status-tab-item:hover {
        border-color: #881337;
        color: #881337;
        transform: translateY(-1px);
    }

    .status-tab-item.active {
        background: #881337;
        border-color: #881337;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(136, 19, 55, 0.25);
    }

    .status-tab-item.active i {
        color: #ffffff !important;
    }

    .status-tab-item.active .tab-count-pill {
        background: rgba(255, 255, 255, 0.25);
        color: #ffffff;
        border-color: rgba(255, 255, 255, 0.35);
    }

    .tab-count-pill {
        padding: 2px 7px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 800;
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #e2e8f0;
    }

    .pill-green {
        background: #ecfdf5;
        color: #059669;
        border-color: #a7f3d0;
    }

    .pill-orange {
        background: #fffbeb;
        color: #d97706;
        border-color: #fde68a;
    }

    .pill-purple {
        background: #f5f3ff;
        color: #7c3aed;
        border-color: #ddd6fe;
    }

    .pill-red {
        background: #fef2f2;
        color: #ef4444;
        border-color: #fecaca;
    }
</style>
@endpush

@section('content')
    <!-- Page Header -->
    <div class="page-header-block">
        <div class="page-title-wrap">
            <h1>Data Pengajuan Pembayaran</h1>
            <p>Daftar seluruh transaksi pengajuan pembayaran operasional PT Universal Furniture Industries.</p>
        </div>
        
        @if(Auth::user()->isStaff())
            <div style="display: flex; align-items: center; gap: 10px;">
                <a href="{{ route('laporan.index') }}" class="btn-outline" style="background: #ffffff; color: var(--text-dark); border: 1.5px solid var(--border-color); padding: 10px 18px; border-radius: var(--radius-sm); font-size: 13.5px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-print" style="color: var(--primary);"></i>
                    <span>Cetak Laporan</span>
                </a>
                <a href="{{ route('pengajuan.create') }}" class="btn-primary">
                    <i class="fa-solid fa-plus"></i>
                    <span>Pengajuan Baru</span>
                </a>
            </div>
        @endif
    </div>

    <!-- Status Segmented Tabs -->
    @php
        $baseQuery = request()->except('status', 'page');
        $currentStatus = request('status', '');
        
        $tabTotal = Auth::user()->isAdmin() 
            ? \App\Models\Pengajuan::count() 
            : \App\Models\Pengajuan::where('user_id', Auth::id())->count();
            
        $tabMenunggu = Auth::user()->isAdmin()
            ? \App\Models\Pengajuan::whereIn('status', ['Menunggu', 'Pending'])->count()
            : \App\Models\Pengajuan::where('user_id', Auth::id())->whereIn('status', ['Menunggu', 'Pending'])->count();
            
        $tabDiproses = Auth::user()->isAdmin()
            ? \App\Models\Pengajuan::whereIn('status', ['Diproses', 'Proses'])->count()
            : \App\Models\Pengajuan::where('user_id', Auth::id())->whereIn('status', ['Diproses', 'Proses'])->count();
            
        $tabSelesai = Auth::user()->isAdmin()
            ? \App\Models\Pengajuan::whereIn('status', ['Selesai', 'Approved', 'Disetujui'])->count()
            : \App\Models\Pengajuan::where('user_id', Auth::id())->whereIn('status', ['Selesai', 'Approved', 'Disetujui'])->count();
            
        $tabDitolak = Auth::user()->isAdmin()
            ? \App\Models\Pengajuan::where('status', 'Ditolak')->count()
            : \App\Models\Pengajuan::where('user_id', Auth::id())->where('status', 'Ditolak')->count();
    @endphp

    <div class="status-tabs-nav">
        <a href="{{ route('pengajuan.index', array_merge($baseQuery, [])) }}" class="status-tab-item {{ (empty($currentStatus) || $currentStatus === 'Semua Status') ? 'active' : '' }}">
            <i class="fa-solid fa-folder-open"></i>
            <span>Semua Data</span>
            <span class="tab-count-pill">{{ $tabTotal }}</span>
        </a>
        <a href="{{ route('pengajuan.index', array_merge($baseQuery, ['status' => 'Menunggu'])) }}" class="status-tab-item {{ in_array($currentStatus, ['Menunggu', 'Pending']) ? 'active' : '' }}">
            <i class="fa-regular fa-clock" style="color: #059669;"></i>
            <span>Menunggu Verifikasi</span>
            <span class="tab-count-pill pill-green">{{ $tabMenunggu }}</span>
        </a>
        <a href="{{ route('pengajuan.index', array_merge($baseQuery, ['status' => 'Diproses'])) }}" class="status-tab-item {{ in_array($currentStatus, ['Diproses', 'Proses']) ? 'active' : '' }}" title="Pengajuan Dalam Proses Kasir & Bank">
            <i class="fa-solid fa-money-bill-transfer" style="color: #d97706;"></i>
            <span>Proses Pembayaran</span>
            <span class="tab-count-pill pill-orange">{{ $tabDiproses }}</span>
        </a>
        <a href="{{ route('pengajuan.index', array_merge($baseQuery, ['status' => 'Selesai'])) }}" class="status-tab-item {{ in_array($currentStatus, ['Selesai', 'Approved', 'Disetujui']) ? 'active' : '' }}">
            <i class="fa-solid fa-circle-check" style="color: #7c3aed;"></i>
            <span>Selesai (Approved)</span>
            <span class="tab-count-pill pill-purple">{{ $tabSelesai }}</span>
        </a>
        @if($tabDitolak > 0 || $currentStatus === 'Ditolak')
            <a href="{{ route('pengajuan.index', array_merge($baseQuery, ['status' => 'Ditolak'])) }}" class="status-tab-item {{ $currentStatus === 'Ditolak' ? 'active' : '' }}">
                <i class="fa-solid fa-circle-xmark" style="color: #ef4444;"></i>
                <span>Ditolak</span>
                <span class="tab-count-pill pill-red">{{ $tabDitolak }}</span>
            </a>
        @endif
    </div>

    <!-- Filter & Search Form -->
    <form action="{{ route('pengajuan.index') }}" method="GET" class="filter-search-card">
        <div class="search-input-wrap">
            <i class="fa-solid fa-magnifying-glass search-icon"></i>
            <input 
                type="text" 
                name="search" 
                class="search-input" 
                placeholder="Cari No. Pengajuan / No. PO / Pemohon..." 
                value="{{ request('search') }}"
            >
        </div>

        <div class="filter-group">
            <select name="status" class="filter-status-select" onchange="this.form.submit()">
                <option value="Semua Status" {{ (!request('status') || request('status') == 'Semua Status') ? 'selected' : '' }}>Semua Status</option>
                <option value="Menunggu" {{ in_array(request('status'), ['Menunggu', 'Pending']) ? 'selected' : '' }}>Menunggu Verifikasi</option>
                <option value="Diproses" {{ in_array(request('status'), ['Diproses', 'Proses']) ? 'selected' : '' }}>Proses Pembayaran (Kasir/Bank)</option>
                <option value="Selesai" {{ in_array(request('status'), ['Selesai', 'Approved', 'Disetujui']) ? 'selected' : '' }}>Selesai (Approved)</option>
                <option value="Ditolak" {{ request('status') == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>
            
            @if(request('search') || (request('status') && request('status') != 'Semua Status'))
                <a href="{{ route('pengajuan.index') }}" class="btn-outline" style="padding: 10px 14px; text-decoration: none;" title="Reset Filter">
                    <i class="fa-solid fa-xmark"></i>
                </a>
            @endif
        </div>
    </form>

    @if(request('status') && request('status') !== 'Semua Status')
        <div style="margin-bottom: 18px; display: flex; align-items: center; justify-content: space-between; background: #fff1f2; border: 1px solid #fecdd3; padding: 11px 18px; border-radius: 10px; flex-wrap: wrap; gap: 10px;">
            <div style="display: flex; align-items: center; gap: 9px; font-size: 13.5px; color: #881337;">
                <i class="fa-solid fa-filter"></i>
                <span>Menampilkan pengajuan dengan filter status: <strong>{{ in_array(request('status'), ['Selesai', 'Approved', 'Disetujui']) ? 'Selesai (Approved)' : (in_array(request('status'), ['Menunggu', 'Pending']) ? 'Menunggu Verifikasi' : (in_array(request('status'), ['Diproses', 'Proses']) ? 'Proses Pembayaran (Kasir/Bank)' : request('status'))) }}</strong></span>
            </div>
            <a href="{{ route('pengajuan.index') }}" style="font-size: 12.5px; font-weight: 700; color: #881337; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; background: #ffffff; padding: 5px 12px; border-radius: 6px; border: 1px solid #fecdd3; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                <span>Hapus Filter (Tampilkan Semua)</span>
                <i class="fa-solid fa-xmark" style="font-size: 11px;"></i>
            </a>
        </div>
    @endif

    <!-- Table Container -->
    <div class="table-card">
        <div class="table-container">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>No. Pengajuan</th>
                        @if ($user->isAdmin())
                            <th>Pemohon</th>
                        @endif
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Nominal</th>
                        <th>Status</th>
                        <th style="width: 120px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengajuans as $idx => $p)
                        <tr>
                            <td>{{ $pengajuans->firstItem() + $idx }}</td>
                            <td>
                                <a href="{{ route('pengajuan.show', $p->id) }}" style="font-weight: 700; color: var(--primary); text-decoration: none;">
                                    {{ $p->no_pengajuan }}
                                </a>
                            </td>
                            @if ($user->isAdmin())
                                <td>
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <div style="width: 24px; height: 24px; border-radius: 50%; background: #fff1f2; color: #881337; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 700;">
                                            {{ strtoupper(substr($p->user->nama ?? 'U', 0, 1)) }}
                                        </div>
                                        <span>{{ $p->user->nama ?? '-' }}</span>
                                    </div>
                                </td>
                            @endif
                            <td>{{ \Carbon\Carbon::parse($p->tanggal)->format('d/m/Y') }}</td>
                            <td>
                                <span style="font-weight: 600; padding: 3px 8px; border-radius: 6px; background: #f1f5f9; font-size: 12.5px;">
                                    {{ $p->jenis }}
                                </span>
                            </td>
                            <td class="nominal-cell">
                                Rp {{ number_format($p->nominal, 0, ',', '.') }}
                            </td>
                            <td>
                                @if (in_array($p->status, ['Selesai', 'Approved', 'Disetujui']))
                                    <span class="status-badge status-selesai">Approved</span>
                                @elseif ($p->status === 'Diproses')
                                    <span class="status-badge status-diproses">Diproses</span>
                                @elseif ($p->status === 'Menunggu')
                                    <span class="status-badge status-menunggu">Menunggu</span>
                                @else
                                    <span class="status-badge status-ditolak">Ditolak</span>
                                @endif
                            </td>
                            <td style="text-align: center; white-space: nowrap;">
                                <div style="display: inline-flex; align-items: center; justify-content: center; gap: 5px;">
                                    {{-- Tombol Detail Transaksi --}}
                                    <a href="{{ route('pengajuan.show', $p->id) }}" class="btn-action-view" title="Lihat Detail Transaksi">
                                        <i class="fa-regular fa-eye"></i>
                                    </a>

                                    {{-- Tombol Edit jika Pengajuan Ditolak --}}
                                    @if ($p->isRejected() && ($user->isAdmin() || $p->user_id === $user->id))
                                        <a href="{{ route('pengajuan.edit', $p->id) }}" class="btn-action-view" style="color: #2563eb; background: #eff6ff; border-color: #bfdbfe;" title="Edit & Ajukan Ulang">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                    @endif

                                    {{-- Aksi Approval & Proses Kasir (Admin Only) --}}
                                    @if ($user->isAdmin())
                                        @if ($p->status === 'Menunggu')
                                            {{-- Tombol Cepat: Proses Kasir / Bank --}}
                                            <form action="{{ route('pengajuan.proses', $p->id) }}" method="POST" style="margin: 0; display: inline;" onsubmit="return confirm('Mulai proses pengajuan #{{ $p->no_pengajuan }} ke Kasir/Bank?')">
                                                @csrf
                                                <button type="submit" class="btn-action-view" style="color: #d97706; background: #fffbeb; border-color: #fde68a;" title="Proses ke Kasir / Bank">
                                                    <i class="fa-solid fa-arrows-rotate"></i>
                                                </button>
                                            </form>
                                            {{-- Tombol Cepat: Setujui Langsung --}}
                                            <form action="{{ route('pengajuan.approve', $p->id) }}" method="POST" style="margin: 0; display: inline;" onsubmit="return confirm('Apakah Anda yakin ingin menyetujui langsung pengajuan #{{ $p->no_pengajuan }} ini?')">
                                                @csrf
                                                <button type="submit" class="btn-action-approve" title="Setujui Langsung (Approve)">
                                                    <i class="fa-solid fa-check"></i>
                                                </button>
                                            </form>
                                        @elseif ($p->status === 'Diproses')
                                            {{-- Tombol Cepat: Konfirmasi Pembayaran Selesai --}}
                                            <form action="{{ route('pengajuan.approve', $p->id) }}" method="POST" style="margin: 0; display: inline;" onsubmit="return confirm('Konfirmasi pembayaran kasir/bank telah selesai untuk pengajuan #{{ $p->no_pengajuan }}?')">
                                                @csrf
                                                <button type="submit" class="btn-action-approve" style="background: #10b981; color: #ffffff; border-color: #059669;" title="Konfirmasi Pembayaran Selesai / Disetujui">
                                                    <i class="fa-solid fa-check-double"></i>
                                                </button>
                                            </form>
                                        @endif
                                    @endif

                                    {{-- Tombol Cetak Bukti (Hanya jika disetujui / Selesai) --}}
                                    @if ($p->isApproved())
                                        <a href="{{ route('pengajuan.cetak', $p->id) }}" target="_blank" class="btn-action-view" style="color: var(--primary); background: #fff1f2; border-color: #fecdd3;" title="Cetak Bukti Transaksi">
                                            <i class="fa-solid fa-print"></i>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $user->isAdmin() ? 8 : 7 }}">
                                <div class="empty-table-state">
                                    <div class="empty-table-icon">
                                        <i class="fa-regular fa-folder-open"></i>
                                    </div>
                                    <div class="empty-table-title">Tidak Ada Data Pengajuan</div>
                                    <div class="empty-table-sub">
                                        @if(request('status') && in_array(request('status'), ['Diproses', 'Proses']))
                                            Saat ini belum ada pengajuan dalam <strong>Proses Pembayaran (Kasir/Bank)</strong>. Pengajuan yang sudah disetujui berada pada kategori <strong>Selesai (Approved)</strong>.
                                        @elseif(request('status') && in_array(request('status'), ['Menunggu', 'Pending']))
                                            Saat ini tidak ada pengajuan baru yang berstatus <strong>Menunggu Verifikasi</strong>.
                                        @elseif(request('search') || request('status'))
                                            Tidak ditemukan pengajuan dengan kriteria pencarian tersebut.
                                        @else
                                            Belum ada data pengajuan pembayaran yang tersimpan di sistem.
                                        @endif
                                    </div>

                                    <div style="display: flex; align-items: center; justify-content: center; gap: 10px; flex-wrap: wrap; margin-top: 10px;">
                                        @if(request('status') || request('search'))
                                            <a href="{{ route('pengajuan.index') }}" class="btn-outline" style="font-size: 13px; text-decoration: none; padding: 8px 16px;">
                                                <i class="fa-solid fa-list"></i>
                                                <span>Tampilkan Semua Data ({{ \App\Models\Pengajuan::count() }})</span>
                                            </a>
                                            @if(!in_array(request('status'), ['Selesai', 'Approved']))
                                                <a href="{{ route('pengajuan.index', ['status' => 'Selesai']) }}" class="btn-primary" style="font-size: 13px; text-decoration: none; padding: 8px 16px;">
                                                    <i class="fa-solid fa-circle-check"></i>
                                                    <span>Lihat Data Selesai (Approved) ({{ \App\Models\Pengajuan::whereIn('status', ['Selesai', 'Approved', 'Disetujui'])->count() }})</span>
                                                </a>
                                            @endif
                                        @endif
                                    </div>
                                    @if(Auth::user()->isStaff())
                                        <a href="{{ route('pengajuan.create') }}" class="btn-primary">
                                            <i class="fa-solid fa-plus"></i>
                                            <span>Buat Pengajuan Baru</span>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Bar -->
        @if ($pengajuans->total() > 0)
            <div class="pagination-bar">
                <div class="pagination-info">
                    <span class="pagination-info-badge">
                        <i class="fa-regular fa-file-lines"></i>
                    </span>
                    <span>Menampilkan <strong>{{ $pengajuans->firstItem() }}</strong> &ndash; <strong>{{ $pengajuans->lastItem() }}</strong> dari <strong>{{ $pengajuans->total() }}</strong> total data</span>
                </div>
                @if ($pengajuans->hasPages())
                    <div class="pagination-controls">
                        {{ $pengajuans->links() }}
                    </div>
                @endif
            </div>
        @endif
    </div>
@endsection
