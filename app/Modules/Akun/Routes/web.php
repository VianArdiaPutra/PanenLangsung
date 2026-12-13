<?php

use App\Modules\Akun\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Modules\Akun\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Modules\Akun\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Modules\Akun\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Modules\Akun\Http\Controllers\Auth\NewPasswordController;
use App\Modules\Akun\Http\Controllers\Auth\PasswordController;
use App\Modules\Akun\Http\Controllers\Auth\PasswordResetLinkController;
use App\Modules\Akun\Http\Controllers\Auth\RegisteredUserController;
use App\Modules\Akun\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;


Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register');

    Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});

Route::get('/syarat-ketentuan', [\App\Modules\Akun\Http\Controllers\HalamanStatisController::class, 'show'])
    ->defaults('slug', 'syarat-dan-ketentuan')
    ->name('syarat-ketentuan');

Route::get('/api/wilayah/kabupaten/{provinsi}', [\App\Modules\Akun\Http\Controllers\WilayahController::class, 'kabupaten'])
    ->name('api.wilayah.kabupaten');


Route::middleware(['auth', 'active.user'])->group(function () {
    Route::get('/buka-lapak', [\App\Modules\Akun\Http\Controllers\BukaLapakController::class, 'create'])->name('akun.buka-lapak.create');
    Route::post('/buka-lapak', [\App\Modules\Akun\Http\Controllers\BukaLapakController::class, 'store'])->name('akun.buka-lapak.store');
});


Route::middleware(['auth', 'active.user'])->group(function () {
    Route::get('/profil', [\App\Modules\Akun\Http\Controllers\ProfilController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [\App\Modules\Akun\Http\Controllers\ProfilController::class, 'update'])->name('profile.update');
});


Route::middleware(['auth', 'active.user'])->prefix('profil')->group(function () {
    Route::get('/email', [\App\Modules\Akun\Http\Controllers\KeamananController::class, 'editEmail'])->name('profile.email.edit');
    Route::put('/email', [\App\Modules\Akun\Http\Controllers\KeamananController::class, 'updateEmail'])->name('profile.email.update');
    Route::get('/kata-sandi', [\App\Modules\Akun\Http\Controllers\KeamananController::class, 'editKataSandi'])->name('profile.password.edit');
});
