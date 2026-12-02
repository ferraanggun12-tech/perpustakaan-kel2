<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\KerusakanController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Semua role yang sudah login: melihat daftar buku dan daftar peminjaman
    Route::resource('buku', BukuController::class)->only(['index']);
    Route::resource('peminjaman', PeminjamanController::class)->only(['index']);

    // Hanya pengguna (anggota) - mengajukan dan mengembalikan buku
    Route::middleware('role:pengguna')->group(function () {
        Route::resource('peminjaman', PeminjamanController::class)->only(['create', 'store']);
        Route::post('/peminjaman/{peminjaman}/kembalikan', [PeminjamanController::class, 'kembalikan'])
            ->name('peminjaman.kembalikan');
    });

    // Hanya super admin - kelola pengguna
    Route::middleware('role:superadmin')->group(function () {
        Route::resource('pengguna', PenggunaController::class)->except(['show']);
    });

    // Super admin dan admin - kategori, laporan, dan pencatatan kerusakan
    Route::middleware('role:superadmin,admin')->group(function () {
        Route::resource('kategori', KategoriController::class);

        Route::prefix('laporan')->name('laporan.')->group(function () {
            Route::get('/', [LaporanController::class, 'index'])->name('index');
            Route::get('/peminjaman', [LaporanController::class, 'peminjaman'])->name('peminjaman');
            Route::get('/peminjaman/xlsx', [LaporanController::class, 'peminjamanXlsx'])->name('peminjaman.xlsx');
            Route::get('/stok', [LaporanController::class, 'stok'])->name('stok');
            Route::get('/stok/xlsx', [LaporanController::class, 'stokXlsx'])->name('stok.xlsx');
            Route::get('/kerusakan', [LaporanController::class, 'kerusakan'])->name('kerusakan');
            Route::get('/kerusakan/xlsx', [LaporanController::class, 'kerusakanXlsx'])->name('kerusakan.xlsx');
        });

        Route::resource('kerusakan', KerusakanController::class)->only(['create', 'store', 'destroy']);
    });

    // Super admin, admin, dan petugas - kelola buku dan verifikasi peminjaman
    Route::middleware('role:superadmin,admin,petugas')->group(function () {
        Route::resource('buku', BukuController::class)->except(['index']);
        Route::resource('peminjaman', PeminjamanController::class)->except(['index', 'create', 'store']);
    });
});
