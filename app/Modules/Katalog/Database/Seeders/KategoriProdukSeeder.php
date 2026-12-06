<?php

namespace App\Modules\Katalog\Database\Seeders;

use App\Modules\Katalog\Models\KategoriProduk;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class KategoriProdukSeeder extends Seeder
{
    public function run(): void
    {
        $kategori = [
            'Sayuran',
            'Buah-buahan',
            'Beras dan Serealia',
            'Umbi-umbian',
            'Rempah dan Bumbu',
            'Kacang-kacangan',
        ];

        foreach ($kategori as $nama) {
            KategoriProduk::create(['nama' => $nama, 'slug' => Str::slug($nama)]);
        }
    }
}
