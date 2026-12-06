<?php

namespace App\Modules\Akun\Database\Seeders;

use App\Modules\Akun\Models\KabupatenKota;
use App\Modules\Akun\Models\User;
use Illuminate\Database\Seeder;

class DemoAkunSeeder extends Seeder
{
    public function run(): void
    {
        $akun = [
            [
                'name' => 'Admin Platform',
                'email' => 'admin@tani.test',
                'peran' => 'admin',
            ],
            [
                'name' => 'Petani Demo',
                'email' => 'petani@tani.test',
                'peran' => 'petani',
                'telepon' => '6281234567801',
                'wilayah' => ['Magelang', 'kabupaten'],
                'alamat_lengkap' => 'Dusun Sumber Rejo RT 02 RW 01, Kabupaten Magelang, Jawa Tengah',
            ],
            [
                'name' => 'Konsumen Demo',
                'email' => 'konsumen@tani.test',
                'peran' => 'konsumen',
                'telepon' => '6281234567802',
                'wilayah' => ['Semarang', 'kota'],
                'alamat_lengkap' => 'Jl. Pandanaran No. 10, Kota Semarang, Jawa Tengah',
            ],
            [
                'name' => 'Distributor Demo',
                'email' => 'distributor@tani.test',
                'peran' => 'distributor',
                'telepon' => '6281234567803',
                'wilayah' => ['Surabaya', 'kota'],
                'alamat_lengkap' => 'Jl. Raya Darmo No. 25, Kota Surabaya, Jawa Timur',
            ],
        ];

        foreach ($akun as $data) {
            $wilayah = $data['wilayah'] ?? null;
            unset($data['wilayah']);

            User::create($data + [
                'password' => 'password',
                'kabupaten_kota_id' => $wilayah
                    ? KabupatenKota::where('nama', $wilayah[0])->where('jenis', $wilayah[1])->value('id')
                    : null,
            ]);
        }
    }
}
