<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PemasukkanController;
use App\Http\Controllers\PengeluaranController;
use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;
use App\Models\Pesanan;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    if (Auth::check()) {
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('dashboard');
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

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/KelolaPesanan', [AdminController::class, 'KelolaPesanan'])->name('admin.kelola-pesanan');
    Route::get('/admin/Verifikasi', [AdminController::class, 'Verifikasi'])->name('admin.verifikasi');
    Route::get('/admin/KelolaUser', [AdminController::class, 'KelolaUser'])->name('admin.kelola-user');
    Route::get('/admin/Pemasukkan', [PemasukkanController::class, 'Pemasukkan'])->name('admin.pemasukkan');
    Route::get('/admin/Pengeluaran', [PengeluaranController::class, 'Pengeluaran'])->name('admin.pengeluaran');
    Route::post('/admin/Pengeluaran', [PengeluaranController::class, 'store'])->name('admin.pengeluaran.store');
    Route::get('/admin/Laporan', [LaporanController::class, 'index'])->name('admin.laporan');
    Route::get('/admin/Laporan/cetak', [LaporanController::class, 'cetak'])->name('admin.laporan.cetak');
    Route::get('/admin/Profile', [ProfileController::class,'index'])->name('admin.profile');
    // Route::post('/admin/Profile', [ProfileController::class,'edit'])->name('admin.profile');
    Route::get('/admin/Laporan/export-excel', [LaporanController::class, 'exportExcel'])->name('admin.laporan.excel');
    Route::post('/admin/KelolaUser/update-status', [AdminController::class, 'updateStatusUser'])->name('admin.kelola-user.update-status');
    Route::post('/admin/Verifikasi/update-status', [AdminController::class, 'updateStatusVerifikasi'])->name('admin.verifikasi.update');
});


Route::get('/dashboard', function () {
    $user = Auth::user();
    
    // Jika admin mengakses /dashboard, redirect ke dashboard admin
    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    $userId = $user->id_user;

    // Ambil daftar pesanan milik user ini
    $pesanan = Pesanan::where('id_user', $userId)->latest()->get();

    // Hitung jumlah pesanan yang disetujui / selesai
    $jumlah_selesai = $pesanan->whereIn('status', ['disetujui', 'selesai'])->count();

    return view('dashboard', compact('pesanan', 'jumlah_selesai'));
})->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__.'/auth.php';

