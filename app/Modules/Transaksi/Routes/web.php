<?php

use App\Modules\Transaksi\Http\Controllers\CheckoutController;
use App\Modules\Transaksi\Http\Controllers\NotifikasiController;
use App\Modules\Transaksi\Http\Controllers\PesananDetailController;
use App\Modules\Transaksi\Http\Controllers\PesananPembeliController;
use App\Modules\Transaksi\Http\Controllers\PesananPetaniController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'active.user'])->group(function () {
    Route::post('/pesanan', [CheckoutController::class, 'store'])
        ->middleware('throttle:20,1')
        ->name('pesanan.store');

    Route::get('/pesanan-saya', [PesananPembeliController::class, 'index'])
        ->name('pembeli.pesanan.index');

    Route::get('/petani/pesanan', [PesananPetaniController::class, 'index'])
        ->name('petani.pesanan.index');

    Route::get('/pesanan/{pesanan}', [PesananDetailController::class, 'show'])
        ->name('pesanan.show');

    Route::post('/pesanan/{pesanan}/terima', [PesananDetailController::class, 'terima'])
        ->name('pesanan.terima');

    Route::post('/pesanan/{pesanan}/tolak', [PesananDetailController::class, 'tolak'])
        ->name('pesanan.tolak');

    Route::post('/pesanan/{pesanan}/kirim', [PesananDetailController::class, 'kirim'])
        ->name('pesanan.kirim');

    Route::post('/pesanan/{pesanan}/perpanjang', [PesananDetailController::class, 'perpanjang'])
        ->name('pesanan.perpanjang');

    Route::post('/pesanan/{pesanan}/selesai', [PesananDetailController::class, 'selesai'])
        ->name('pesanan.selesai');

    Route::post('/pesanan/{pesanan}/batalkan', [PesananDetailController::class, 'batalkan'])
        ->name('pesanan.batalkan');

    Route::get('/notifikasi/{notifikasi}', [NotifikasiController::class, 'buka'])
        ->whereNumber('notifikasi')
        ->name('notifikasi.buka');

    Route::post('/notifikasi/baca-semua', [NotifikasiController::class, 'bacaSemua'])
        ->name('notifikasi.baca-semua');
});
