<?php

namespace App\Modules\Akun;

use App\Modules\Admin\Contracts\AkunAdminProvider;
use App\Modules\Akun\Services\AkunAdminService;
use App\Modules\ModuleServiceProvider;

class AkunServiceProvider extends ModuleServiceProvider
{
    public function register(): void
    {
        $this->app->bind(AkunAdminProvider::class, AkunAdminService::class);
    }
}
