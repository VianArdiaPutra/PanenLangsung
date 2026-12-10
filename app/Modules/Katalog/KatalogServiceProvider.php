<?php

namespace App\Modules\Katalog;

use App\Modules\Katalog\Services\KatalogBatasProdukProvider;
use App\Modules\ModuleServiceProvider;
use App\Modules\Transaksi\Contracts\BatasProdukProvider;

class KatalogServiceProvider extends ModuleServiceProvider
{
    public function register(): void
    {
        $this->app->bind(BatasProdukProvider::class, KatalogBatasProdukProvider::class);
    }
}
