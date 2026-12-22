<?php

namespace Database\Seeders;

use App\Modules\Akun\Database\Seeders\DemoAkunSeeder;
use App\Modules\Akun\Database\Seeders\HalamanStatisSeeder;
use App\Modules\Akun\Database\Seeders\WilayahSeeder;
use App\Modules\Katalog\Database\Seeders\KategoriProdukSeeder;
use App\Modules\Katalog\Database\Seeders\ProdukDemoSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            WilayahSeeder::class,
            DemoAkunSeeder::class,
            HalamanStatisSeeder::class,
            KategoriProdukSeeder::class,
            ProdukDemoSeeder::class,
        ]);
    }
}
