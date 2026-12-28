<?php

namespace App\Modules\Akun\Database\Seeders;

use App\Modules\Akun\Models\KabupatenKota;
use App\Modules\Akun\Models\User;
use Illuminate\Database\Seeder;

class DemoAkunSeeder extends Seeder
{
    /** Aman dijalankan berulang: akun dicari lewat email, tidak menggandakan data. */
    public function run(): void
    {
        foreach ($this->akun() as $data) {
            $wilayah = $data['wilayah'] ?? null;
            unset($data['wilayah']);

            User::updateOrCreate(
                ['email' => $data['email']],
                $data + [
                    'password' => 'TaniLangsung#2026',
                    'kabupaten_kota_id' => $wilayah
                        ? KabupatenKota::where('nama', $wilayah[0])->where('jenis', $wilayah[1])->value('id')
                        : null,
                ],
            );
        }
    }

    private function akun(): array
    {
        return [
            // Urutan 4 akun pertama jangan diubah agar id tetap 1-4 pada database baru.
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
                'nama_toko' => 'Lapak Demo',
                'bio' => 'Petani beras, jahe, dan sayuran dari Kabupaten Magelang.',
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
                'nama_usaha' => 'CV Panen Raya',
                'bio' => 'Distributor sayur dan buah untuk pasar modern dan restoran di Surabaya.',
                'kapasitas_min_kg' => 500,
                'kategori_dicari' => ['sayuran', 'buah-buahan', 'beras-dan-serealia'],
                'syarat_pasokan' => 'Kualitas segar, dikemas rapi, dan dikirim maksimal sehari setelah panen.',
            ],

            // Petani tambahan
            [
                'name' => 'Budi Santoso',
                'email' => 'petani2@tani.test',
                'peran' => 'petani',
                'telepon' => '6281234567804',
                'wilayah' => ['Sleman', 'kabupaten'],
                'alamat_lengkap' => 'Dusun Kaliurang RT 01 RW 03, Kabupaten Sleman, DI Yogyakarta',
                'nama_toko' => 'Kebun Merapi',
                'bio' => 'Sayuran segar dari lereng Merapi, dipanen setiap pagi.',
            ],
            [
                'name' => 'Siti Aminah',
                'email' => 'petani3@tani.test',
                'peran' => 'petani',
                'telepon' => '6281234567805',
                'wilayah' => ['Garut', 'kabupaten'],
                'alamat_lengkap' => 'Kampung Cikajang RT 04 RW 02, Kabupaten Garut, Jawa Barat',
                'nama_toko' => 'Tani Makmur',
                'bio' => 'Cabai dan kacang-kacangan dari dataran tinggi Garut.',
            ],
            [
                'name' => 'Agus Wijaya',
                'email' => 'petani4@tani.test',
                'peran' => 'petani',
                'telepon' => '6281234567806',
                'wilayah' => ['Kediri', 'kabupaten'],
                'alamat_lengkap' => 'Desa Pare RT 05 RW 01, Kabupaten Kediri, Jawa Timur',
                'nama_toko' => 'Sumber Rejeki',
                'bio' => 'Jagung, singkong, dan beras dari Kediri.',
            ],
            [
                'name' => 'Dewi Lestari',
                'email' => 'petani5@tani.test',
                'peran' => 'petani',
                'telepon' => '6281234567807',
                'wilayah' => ['Batu', 'kota'],
                'alamat_lengkap' => 'Jl. Raya Punten No. 7, Kota Batu, Jawa Timur',
                'nama_toko' => 'Ladang Buah',
                'bio' => 'Jeruk dan pisang pilihan dari Kota Batu.',
            ],

            // Distributor tambahan
            [
                'name' => 'Rudi Hartono',
                'email' => 'distributor2@tani.test',
                'peran' => 'distributor',
                'telepon' => '6281234567808',
                'wilayah' => ['Malang', 'kota'],
                'alamat_lengkap' => 'Jl. Soekarno Hatta No. 12, Kota Malang, Jawa Timur',
                'nama_usaha' => 'Grosir Segar Malang',
                'bio' => 'Grosir buah dan umbi-umbian untuk pedagang pasar di Malang Raya.',
                'kapasitas_min_kg' => 300,
                'kategori_dicari' => ['buah-buahan', 'umbi-umbian', 'rempah-dan-bumbu'],
                'syarat_pasokan' => 'Pasokan rutin mingguan, harga disepakati di awal.',
            ],
        ];
    }
}
