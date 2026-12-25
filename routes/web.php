<?php

use Illuminate\Support\Facades\Route;

Route::get('/dashboard', function () {
    return redirect()->route('beranda');
})->middleware(['auth', 'active.user'])->name('dashboard');
