<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BukuController;
use App\Http\Controllers\Api\PeminjamanController;
use Illuminate\Support\Facades\Route;

// Awalan nama "api." mencegah bentrok dengan nama route web (login, buku.index, dst.)
Route::name('api.')->group(function () {
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login');

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/me', [AuthController::class, 'me'])->name('me');

        // Semua role yang punya token: membaca data
        Route::apiResource('buku', BukuController::class)->only(['index', 'show']);
        Route::apiResource('peminjaman', PeminjamanController::class)->only(['index', 'show']);

        // Hanya anggota: mengajukan dan mengembalikan
        Route::middleware('role:pengguna')->group(function () {
            Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
            Route::post('/peminjaman/{peminjaman}/kembalikan', [PeminjamanController::class, 'kembalikan'])
                ->name('peminjaman.kembalikan');
        });

        // Super admin, admin, petugas: kelola buku dan verifikasi peminjaman
        Route::middleware('role:superadmin,admin,petugas')->group(function () {
            Route::apiResource('buku', BukuController::class)->except(['index', 'show']);
            Route::patch('/peminjaman/{peminjaman}/status', [PeminjamanController::class, 'ubahStatus'])
                ->name('peminjaman.status');
        });
    });
});
