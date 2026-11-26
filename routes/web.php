<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\KontakController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\Admin\LayananController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminPesananController;
use App\Http\Controllers\PesananController;
use App\Http\Middleware\EnsureAdmin;

// Website Routes
Route::get('/', fn() => view('home'))->name('home');
Route::get('/tentang', fn() => view('tentang'))->name('tentang');
Route::get('/layanan', fn() => view('layanan'))->name('layanan');
Route::get('/portofolio', fn() => view('portofolio'))->name('portofolio');
Route::get('/kontak', fn() => view('kontak'))->name('kontak');
Route::post('/kontak', [KontakController::class, 'store'])->name('kontak.store');
Route::get('/kontak/terima-kasih', fn() => view('kontak-terima-kasih'))->name('kontak.terima-kasih');

// Transaksi Pemesanan Proyek & Pembayaran Klien
Route::get('/pesan-layanan', [PesananController::class, 'create'])->name('pesanan.create');
Route::post('/pesan-layanan', [PesananController::class, 'store'])->name('pesanan.store');
Route::get('/pesanan/lacak', [PesananController::class, 'tracking'])->name('pesanan.tracking');
Route::get('/pesanan/{kode_pesanan}', [PesananController::class, 'show'])->name('pesanan.show');
Route::post('/pesanan/{kode_pesanan}/upload-pembayaran', [PesananController::class, 'uploadPembayaran'])->name('pesanan.upload-pembayaran');

// Admin Auth
Route::get('admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('admin/login', [AdminAuthController::class, 'login'])->name('admin.login.post');
Route::post('admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Admin Routes (protected)
Route::prefix('admin')->name('admin.')->middleware([EnsureAdmin::class])->group(function () {
    Route::get('/', fn() => view('admin.dashboard'))->name('dashboard');
    Route::get('kontak/export-csv', [KontakController::class, 'exportCsv'])->name('kontak.export');
    Route::resource('kontak', KontakController::class);
    Route::resource('portfolio', PortfolioController::class);
    Route::resource('layanan', LayananController::class);

    // Manajemen Transaksi Pesanan & Verifikasi Pembayaran
    Route::resource('pesanan', AdminPesananController::class)->only(['index', 'show', 'destroy']);
    Route::post('pesanan/{id}/status', [AdminPesananController::class, 'updateStatus'])->name('pesanan.update-status');
    Route::post('pembayaran/{id}/verifikasi', [AdminPesananController::class, 'verifikasiPembayaran'])->name('pembayaran.verifikasi');
});

