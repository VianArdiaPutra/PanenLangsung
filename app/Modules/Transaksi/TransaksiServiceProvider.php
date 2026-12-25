<?php

namespace App\Modules\Transaksi;

use App\Modules\Katalog\Contracts\PesananAktifProvider;
use App\Modules\ModuleServiceProvider;
use App\Modules\Transaksi\Services\NotifikasiPesananService;
use App\Modules\Transaksi\Services\TransaksiPesananAktifProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;

class TransaksiServiceProvider extends ModuleServiceProvider
{
    public function register(): void
    {
        $this->app->bind(PesananAktifProvider::class, TransaksiPesananAktifProvider::class);
    }

    public function boot(): void
    {
        parent::boot();

        View::composer(['layouts.public', 'layouts.dashboard'], function ($view) {
            $user = Auth::user();

            $view->with(
                'notifikasiPesanan',
                $user ? app(NotifikasiPesananService::class)->untuk($user) : ['jumlah' => 0, 'daftar' => []],
            );
        });
    }
}
