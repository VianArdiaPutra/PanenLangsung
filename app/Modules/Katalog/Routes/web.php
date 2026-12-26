<?php

use App\Modules\Katalog\Http\Controllers\BerandaController;
use App\Modules\Katalog\Http\Controllers\EtalaseController;
use App\Modules\Katalog\Http\Controllers\PetaniPublikController;
use App\Modules\Katalog\Http\Controllers\ProdukPetaniController;
use App\Modules\Katalog\Http\Controllers\ProdukPublikController;
use Illuminate\Support\Facades\Route;

// Publik
Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/pasar-tani', [EtalaseController::class, 'index'])->name('etalase');
Route::get('/diskon-panen', [EtalaseController::class, 'surplus'])->name('pojok-surplus');
Route::get('/produk/{produk}', [ProdukPublikController::class, 'show'])->whereNumber('produk')->name('produk.show');
Route::get('/produk/{produk}/ulasan', [ProdukPublikController::class, 'ulasan'])->whereNumber('produk')->name('produk.ulasan');


// Dibatasi angka agar tidak bentrok dengan /petani/produk (area kelola petani).
Route::get('/petani/{user}', [PetaniPublikController::class, 'show'])->whereNumber('user')->name('petani.publik');
Route::get('/petani/{user}/ulasan', [PetaniPublikController::class, 'ulasan'])->name('petani.ulasan');

// Area petani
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
