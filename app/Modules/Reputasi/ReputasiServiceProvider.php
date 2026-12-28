<?php

namespace App\Modules\Reputasi;

use App\Modules\Admin\Contracts\ReputasiAdminProvider;
use App\Modules\Katalog\Contracts\ReputasiPetaniProvider;
use App\Modules\ModuleServiceProvider;
use App\Modules\Reputasi\Services\ReputasiAdminService;
use App\Modules\Reputasi\Services\ReputasiProviderService;
use App\Modules\Transaksi\Contracts\UlasanPesananProvider;

class ReputasiServiceProvider extends ModuleServiceProvider
{
    public function register(): void
    {
        parent::register();

        $this->app->bind(UlasanPesananProvider::class, ReputasiProviderService::class);
        $this->app->bind(ReputasiPetaniProvider::class, ReputasiProviderService::class);
        $this->app->bind(ReputasiAdminProvider::class, ReputasiAdminService::class);
    }
}
