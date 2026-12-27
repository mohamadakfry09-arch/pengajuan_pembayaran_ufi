@extends('layouts.app')

@section('title', 'Profil Pengguna')

@push('styles')
<style>
    .profile-container {
        max-width: 680px;
        margin: 0 auto;
    }

    .profile-card {
        background: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        padding: 32px;
        margin-bottom: 24px;
    }

    .profile-header-user {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 28px;
        border-bottom: 1px solid #f1f5f9;
        padding-bottom: 24px;
    }

    .profile-avatar-large {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        color: #ffffff;
        font-size: 24px;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
    }

    .form-group-field {
        margin-bottom: 20px;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .form-group-field label {
        font-size: 13px;
        font-weight: 600;
        color: #334155;
    }

    .form-group-field input {
        height: 44px;
        padding: 0 14px;
        border: 1.5px solid var(--border-color);
        border-radius: 8px;
        font-size: 13.5px;
        outline: none;
        transition: var(--transition);
    }

    .form-group-field input:focus {
        border-color: var(--primary);
    }

    .form-group-field input:disabled {
        background: #f8fafc;
        color: #64748b;
    }
</style>
@endpush

@section('content')
    <div class="profile-container">
        <div class="profile-card">
            <div class="profile-header-user">
                <div class="profile-avatar-large">
                    {{ strtoupper(substr($user->nama ?? 'U', 0, 1)) }}
                </div>
                <div>
                    <h2 style="font-size: 20px; font-weight: 800; color: var(--text-dark); margin-bottom: 4px;">{{ $user->nama }}</h2>
                    <span class="status-badge {{ $user->isAdmin() ? 'status-menunggu' : 'status-diproses' }}">
                        {{ strtoupper($user->role) }} PT Universal Furniture
                    </span>
                </div>
            </div>

            <form action="{{ route('profile.update') }}" method="POST">
                @csrf

                <div class="form-group-field">
                    <label>Username (Akun)</label>
                    <input type="text" value="{{ $user->username }}" disabled>
                    <small style="color: var(--text-muted); font-size: 11.5px;">Username tidak dapat diubah demi keamanan otentikasi sistem.</small>
                </div>

                <div class="form-group-field">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" name="nama" id="nama" value="{{ old('nama', $user->nama) }}" required>
                </div>

                <hr style="border: 0; border-top: 1px solid #f1f5f9; margin: 24px 0;">

                <h3 style="font-size: 15px; font-weight: 700; color: var(--text-dark); margin-bottom: 14px;">Ganti Password</h3>

                <div class="form-group-field">
                    <label for="current_password">Password Lama</label>
                    <input type="password" name="current_password" id="current_password" placeholder="Kosongkan bila tidak ingin mengganti password">
                </div>

                <div class="form-group-field">
                    <label for="new_password">Password Baru</label>
                    <input type="password" name="new_password" id="new_password" placeholder="Minimal 6 karakter">
                </div>

                <div class="form-group-field">
                    <label for="new_password_confirmation">Konfirmasi Password Baru</label>
                    <input type="password" name="new_password_confirmation" id="new_password_confirmation" placeholder="Ulangi password baru">
                </div>

                <div style="text-align: right; margin-top: 24px;">
                    <button type="submit" class="btn-primary">
                        <i class="fa-regular fa-floppy-disk"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
