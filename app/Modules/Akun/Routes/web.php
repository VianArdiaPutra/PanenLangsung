<?php

use App\Modules\Akun\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Modules\Akun\Http\Controllers\Auth\PasswordController;
use App\Modules\Akun\Http\Controllers\Auth\RegisteredUserController;
use App\Modules\Akun\Http\Controllers\BukaLapakController;
use App\Modules\Akun\Http\Controllers\DistributorPublikController;
use App\Modules\Akun\Http\Controllers\FotoProfilController;
use App\Modules\Akun\Http\Controllers\HalamanStatisController;
use App\Modules\Akun\Http\Controllers\KeamananController;
use App\Modules\Akun\Http\Controllers\ProfilController;
use App\Modules\Akun\Http\Controllers\WilayahController;
use Illuminate\Support\Facades\Route;


// Publik
Route::get('/syarat-ketentuan', [HalamanStatisController::class, 'show'])
    ->defaults('slug', 'syarat-dan-ketentuan')
    ->name('syarat-ketentuan');
Route::view('/panduan', 'akun::panduan')->name('panduan');
Route::get('/api/wilayah/kabupaten/{provinsi}', [WilayahController::class, 'kabupaten'])
    ->name('api.wilayah.kabupaten');

Route::get('/mitra-grosir', [DistributorPublikController::class, 'index'])->name('distributor.index');
Route::get('/mitra-grosir/{user}', [DistributorPublikController::class, 'show'])
    ->whereNumber('user')
    ->name('distributor.publik');

// Tamu: daftar dan masuk
Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store'])->middleware('throttle:10,1');

    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
});

// Sudah masuk
Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::put('password', [PasswordController::class, 'update'])->name('password.update');
});

Route::middleware(['auth', 'active.user'])->group(function () {
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profile.update');

    Route::get('/profil/email', [KeamananController::class, 'editEmail'])->name('profile.email.edit');
    Route::put('/profil/email', [KeamananController::class, 'updateEmail'])->name('profile.email.update');
    Route::get('/profil/kata-sandi', [KeamananController::class, 'editKataSandi'])->name('profile.password.edit');

    Route::post('/profil/foto', [FotoProfilController::class, 'update'])->name('profile.foto.update');
    Route::delete('/profil/foto', [FotoProfilController::class, 'destroy'])->name('profile.foto.destroy');

    Route::get('/buka-lapak', [BukaLapakController::class, 'create'])->name('akun.buka-lapak.create');
    Route::post('/buka-lapak', [BukaLapakController::class, 'store'])->name('akun.buka-lapak.store');
});
