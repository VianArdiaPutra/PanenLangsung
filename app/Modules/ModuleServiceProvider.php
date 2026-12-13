<?php

namespace App\Modules;

use Illuminate\Contracts\Foundation\CachesRoutes;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use ReflectionClass;

/**
 * Dasar semua modul: otomatis memuat migrasi, view, dan route milik modul itu.
 * View modul Akun dipanggil dengan awalan: view('akun::nama-view')
 */
abstract class ModuleServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $dir = dirname((new ReflectionClass($this))->getFileName());

        $this->loadMigrationsFrom($dir . '/Database/Migrations');

        $views = $dir . '/Resources/views';
        if (is_dir($views)) {
            $this->loadViewsFrom($views, strtolower(basename($dir)));
        }

        $routes = $dir . '/Routes/web.php';

        if (is_file($routes) && ! ($this->app instanceof CachesRoutes && $this->app->routesAreCached())) {
            Route::middleware('web')->group($routes);
        }
    }
}
