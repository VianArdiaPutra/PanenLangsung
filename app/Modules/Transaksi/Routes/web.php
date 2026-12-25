<?php

use App\Modules\Transaksi\Http\Controllers\CheckoutController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'active.user'])->group(function () {
    Route::post('/pesanan', [CheckoutController::class, 'store'])
        ->middleware('throttle:20,1')
        ->name('pesanan.store');
});
