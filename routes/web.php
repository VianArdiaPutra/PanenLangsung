<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', function (Request $request) {
    if ($request->user()?->adalah('admin')) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('beranda');
})->middleware(['auth', 'active.user'])->name('dashboard');
