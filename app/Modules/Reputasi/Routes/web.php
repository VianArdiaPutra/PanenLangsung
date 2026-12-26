<?php

use App\Modules\Reputasi\Http\Controllers\UlasanController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::post('/pesanan/{kode}/ulasan', [UlasanController::class, 'store'])
        ->name('pesanan.ulasan.store');
});
