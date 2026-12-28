<?php

namespace App\Modules\Katalog;

use App\Modules\Admin\Contracts\KatalogAdminProvider;
use App\Modules\Akun\Contracts\DaftarKategoriProvider;
use App\Modules\Katalog\Models\KategoriProduk;
use App\Modules\Katalog\Services\KatalogAdminService;
use App\Modules\Katalog\Services\KatalogBatasProdukProvider;
use App\Modules\Katalog\Services\KatalogDaftarKategori;
use App\Modules\ModuleServiceProvider;
use App\Modules\Transaksi\Contracts\BatasProdukProvider;
use Illuminate\Support\Facades\View;
use Throwable;

class KatalogServiceProvider extends ModuleServiceProvider
{
    public function register(): void
    {
        $this->app->bind(BatasProdukProvider::class, KatalogBatasProdukProvider::class);
        $this->app->bind(DaftarKategoriProvider::class, KatalogDaftarKategori::class);
        $this->app->bind(KatalogAdminProvider::class, KatalogAdminService::class);
    }

    public function boot(): void
    {
        parent::boot();

        // Daftar kategori untuk dropdown "Kategori" di header publik.
        View::composer('layouts.public', function ($view) {
            try {
                $kategori = KategoriProduk::orderBy('nama')->pluck('nama', 'id')->all();
            } catch (Throwable) {
                $kategori = [];
            }

            $view->with('menuKategori', $kategori);
        });
    }
}
