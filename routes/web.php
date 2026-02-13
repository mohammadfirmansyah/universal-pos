<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Di sini adalah tempat mendaftarkan semua route untuk aplikasi.
| Route ini dimuat oleh RouteServiceProvider dan assigned ke group "web".
|
*/

// ── Guest Routes (Hanya untuk pengguna yang belum login) ──
Route::middleware('guest')->group(function () {
    // Menampilkan form login
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    // Memproses submit login
    Route::post('/login', [AuthController::class, 'login']);
});

// ── Authenticated Routes (Hanya untuk pengguna yang sudah login) ──
Route::middleware('auth')->group(function () {
    // Logout Logic
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard Utama
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // ── Manajemen Produk ──
    // Menggunakan Resource Controller (index, create, store, edit, update, destroy)
    // Method 'show' dikecualikan karena tidak digunakan
    Route::resource('products', ProductController::class)->except(['show']);

    // ── Manajemen Transaksi ──
    // Route resource penuh untuk fitur kasir
    Route::resource('transactions', TransactionController::class)->only(['index', 'create', 'store', 'show', 'destroy']);

    // ── Laporan Penjualan ──
    // Menampilkan halaman laporan dengan filter tanggal
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

    // ── Manajemen Profil User ──
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // ── Pengaturan Aplikasi (Kategori & Satuan) ──
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');

    // API Internal untuk Pengaturan (AJAX Call)
    Route::post('/settings/categories', [SettingController::class, 'storeCategory'])->name('settings.categories.store');
    Route::delete('/settings/categories/{category}', [SettingController::class, 'destroyCategory'])->name('settings.categories.destroy');

    Route::post('/settings/units', [SettingController::class, 'storeUnit'])->name('settings.units.store');
    Route::delete('/settings/units/{unit}', [SettingController::class, 'destroyUnit'])->name('settings.units.destroy');
});
