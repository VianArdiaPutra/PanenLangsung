<?php

namespace App\Modules\Transaksi;

use App\Modules\Katalog\Contracts\PesananAktifProvider;
use App\Modules\ModuleServiceProvider;
use App\Modules\Transaksi\Services\TransaksiPesananAktifProvider;

class TransaksiServiceProvider extends ModuleServiceProvider
{
    public function register(): void
    {
        $this->app->bind(PesananAktifProvider::class, TransaksiPesananAktifProvider::class);
    }
}
