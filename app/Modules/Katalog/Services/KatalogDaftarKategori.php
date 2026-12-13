<?php

namespace App\Modules\Katalog\Services;

use App\Modules\Akun\Contracts\DaftarKategoriProvider;
use App\Modules\Katalog\Models\KategoriProduk;

class KatalogDaftarKategori implements DaftarKategoriProvider
{
    public function opsi(): array
    {
        return KategoriProduk::orderBy('nama')->pluck('nama', 'slug')->all();
    }
}
