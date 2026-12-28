<?php

use App\Modules\Admin\Http\Controllers\DashboardAdminController;
use App\Modules\Admin\Http\Controllers\ManajemenAkunController;
use App\Modules\Admin\Http\Controllers\ModerasiProdukController;
use App\Modules\Admin\Http\Controllers\ModerasiUlasanController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'active.user', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardAdminController::class, 'index'])->name('dashboard');

        Route::get('/akun', [ManajemenAkunController::class, 'index'])->name('akun.index');
        Route::get('/akun/{userId}', [ManajemenAkunController::class, 'show'])
            ->whereNumber('userId')
            ->name('akun.show');
        Route::patch('/akun/{userId}/status', [ManajemenAkunController::class, 'ubahStatus'])
            ->whereNumber('userId')
            ->name('akun.status');

        Route::get('/produk', [ModerasiProdukController::class, 'index'])->name('produk.index');
        Route::patch('/produk/{produkId}/turunkan', [ModerasiProdukController::class, 'turunkan'])
            ->whereNumber('produkId')
            ->name('produk.turunkan');
        Route::patch('/produk/{produkId}/pulihkan', [ModerasiProdukController::class, 'pulihkan'])
            ->whereNumber('produkId')
            ->name('produk.pulihkan');

        Route::get('/ulasan', [ModerasiUlasanController::class, 'index'])->name('ulasan.index');
        Route::patch('/ulasan/{ulasanId}/sembunyikan', [ModerasiUlasanController::class, 'sembunyikan'])
            ->whereNumber('ulasanId')
            ->name('ulasan.sembunyikan');
        Route::patch('/ulasan/{ulasanId}/tampilkan', [ModerasiUlasanController::class, 'tampilkan'])
            ->whereNumber('ulasanId')
            ->name('ulasan.tampilkan');
    });
