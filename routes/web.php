<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MasterDataController;
use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Redirect root ke dashboard jika login, atau ke login jika belum
Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

// Guest Routes (Hanya untuk pengguna yang belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

// Authenticated Routes (Harus login terlebih dahulu)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Pengajuan Pembayaran Routes
    Route::get('/pengajuan', [PengajuanController::class, 'index'])->name('pengajuan.index');
    Route::get('/pengajuan/create', [PengajuanController::class, 'create'])->name('pengajuan.create');
    Route::post('/pengajuan', [PengajuanController::class, 'store'])->name('pengajuan.store');
    Route::get('/pengajuan/{id}', [PengajuanController::class, 'show'])->name('pengajuan.show');
    Route::get('/pengajuan/{id}/edit', [PengajuanController::class, 'edit'])->name('pengajuan.edit');
    Route::put('/pengajuan/{id}', [PengajuanController::class, 'update'])->name('pengajuan.update');
    Route::get('/pengajuan/{id}/cetak', [PengajuanController::class, 'cetak'])->name('pengajuan.cetak');
    Route::get('/pengajuan/{id}/dokumen', [PengajuanController::class, 'dokumen'])->name('pengajuan.dokumen');

    // Admin Approval & Processing Actions
    Route::middleware('admin')->group(function () {
        Route::post('/pengajuan/{id}/proses', [PengajuanController::class, 'proses'])->name('pengajuan.proses');
        Route::post('/pengajuan/{id}/approve', [PengajuanController::class, 'approve'])->name('pengajuan.approve');
        Route::post('/pengajuan/{id}/reject', [PengajuanController::class, 'reject'])->name('pengajuan.reject');
    });

    // Laporan Routes
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');

    // Profil Routes
    Route::get('/profil', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profil', [ProfileController::class, 'update'])->name('profile.update');

    // Master Data Routes (Admin Only)
    Route::prefix('master')->name('master.')->middleware('admin')->group(function () {
        Route::get('/bank', [MasterDataController::class, 'bankIndex'])->name('bank');
        Route::post('/bank', [MasterDataController::class, 'bankStore'])->name('bank.store');
        Route::put('/bank/{id}', [MasterDataController::class, 'bankUpdate'])->name('bank.update');
        Route::delete('/bank/{id}', [MasterDataController::class, 'bankDestroy'])->name('bank.destroy');

        Route::get('/jenis-transaksi', [MasterDataController::class, 'jenisTransaksiIndex'])->name('jenis-transaksi');
        Route::post('/jenis-transaksi', [MasterDataController::class, 'jenisTransaksiStore'])->name('jenis-transaksi.store');
        Route::put('/jenis-transaksi/{id}', [MasterDataController::class, 'jenisTransaksiUpdate'])->name('jenis-transaksi.update');
        Route::delete('/jenis-transaksi/{id}', [MasterDataController::class, 'jenisTransaksiDestroy'])->name('jenis-transaksi.destroy');
    });
});
