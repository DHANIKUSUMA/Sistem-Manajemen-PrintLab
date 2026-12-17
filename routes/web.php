<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PemasukkanController;
use App\Http\Controllers\PengeluaranController;
use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    if (Auth::check()) {
        if (Auth::user()->role === 'superadmin') {
            return redirect()->route('superadmin.dashboard');
        }
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.verifikasi');
        }
    }
    return redirect()->route('pesanan.history');
});

Route::get('/pesanan', fn () => redirect()->route('pesanan.create'));
Route::get('/pesanan/create', [PesananController::class, 'create'])->name('pesanan.create');
Route::post('/pesanan', [PesananController::class, 'store'])->name('pesanan.store');
Route::get('/pesanan/struk/{kode_order}', [PesananController::class, 'struk'])->name('pesanan.struk');
Route::get('/pesanan/bayar/{kode_order}', [PesananController::class, 'pay'])->name('pesanan.pay');
Route::post('/pesanan/midtrans/verify/{kode_order}', [PesananController::class, 'verifyMidtrans'])->name('pesanan.midtrans.verify');
Route::get('/pesanan/history', [PesananController::class, 'history'])->name('pesanan.history');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Rute khusus SuperAdmin
Route::middleware(['auth', 'role:superadmin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/KelolaPesanan', [AdminController::class, 'KelolaPesanan'])->name('kelola-pesanan');
    Route::post('/KelolaPesanan/verifikasi', [AdminController::class, 'updateStatusVerifikasi'])->name('kelola-pesanan.verifikasi');
    Route::get('/KelolaUser', [AdminController::class, 'KelolaUser'])->name('kelola-user');
    Route::post('/KelolaUser', [AdminController::class, 'storeUser'])->name('kelola-user.store');
    Route::post('/KelolaUser/update-status', [AdminController::class, 'updateStatusUser'])->name('kelola-user.update-status');
    Route::get('/Pemasukkan', [PemasukkanController::class, 'Pemasukkan'])->name('pemasukkan');
    Route::get('/Pengeluaran', [PengeluaranController::class, 'Pengeluaran'])->name('pengeluaran');
    Route::post('/Pengeluaran', [PengeluaranController::class, 'store'])->name('pengeluaran.store');
    Route::get('/Laporan', [LaporanController::class, 'index'])->name('laporan');
    Route::get('/Laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');
    Route::get('/Laporan/export-excel', [LaporanController::class, 'exportExcel'])->name('laporan.excel');
    Route::get('/Profile', [ProfileController::class, 'index'])->name('profile');
});

// Rute khusus Admin (Verifikasi Cash & Catat Pesanan Manual)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/Verifikasi', [AdminController::class, 'Verifikasi'])->name('verifikasi');
    Route::post('/Verifikasi/update-status', [AdminController::class, 'updateStatusVerifikasi'])->name('verifikasi.update');
    Route::get('/CatatPesanan', [AdminController::class, 'createManualOrder'])->name('catat-pesanan');
    Route::post('/CatatPesanan', [AdminController::class, 'storeManualOrder'])->name('catat-pesanan.store');
    Route::get('/Profile', [ProfileController::class, 'index'])->name('profile');
});

Route::get('/dashboard', function () {
    $user = Auth::user();

    if ($user->role === 'superadmin') {
        return redirect()->route('superadmin.dashboard');
    }
    if ($user->role === 'admin') {
        return redirect()->route('admin.verifikasi');
    }

    return redirect()->route('pesanan.history');
})->middleware(['auth'])->name('dashboard');

require __DIR__.'/auth.php';
