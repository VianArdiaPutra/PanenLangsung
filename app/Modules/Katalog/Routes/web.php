<?php

use App\Modules\Katalog\Http\Controllers\ProdukPetaniController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'active.user', 'role:petani'])
    ->prefix('petani/produk')
    ->name('petani.produk.')
    ->group(function () {
        Route::get('/', [ProdukPetaniController::class, 'index'])->name('index');
        Route::get('/tambah', [ProdukPetaniController::class, 'create'])->name('create');
        Route::post('/', [ProdukPetaniController::class, 'store'])->name('store');
        Route::get('/{produk}/ubah', [ProdukPetaniController::class, 'edit'])->name('edit');
        Route::put('/{produk}', [ProdukPetaniController::class, 'update'])->name('update');
        Route::delete('/{produk}', [ProdukPetaniController::class, 'destroy'])->name('destroy');
        Route::patch('/{produk}/stok', [ProdukPetaniController::class, 'updateStok'])->name('stok');
        Route::patch('/{produk}/tayang', [ProdukPetaniController::class, 'tayangkan'])->name('tayang');
    });
