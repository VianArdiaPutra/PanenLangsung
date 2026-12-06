<?php

namespace App\Modules\Akun\Database\Seeders;

use App\Modules\Akun\Models\Provinsi;
use Illuminate\Database\Seeder;

class WilayahSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Banten' => [
                'kabupaten' => 'Lebak, Pandeglang, Serang, Tangerang',
                'kota' => 'Cilegon, Serang, Tangerang, Tangerang Selatan',
            ],
            'DKI Jakarta' => [
                'kabupaten' => 'Kepulauan Seribu',
                'kota' => 'Jakarta Barat, Jakarta Pusat, Jakarta Selatan, Jakarta Timur, Jakarta Utara',
            ],
            'Jawa Barat' => [
                'kabupaten' => 'Bandung, Bandung Barat, Bekasi, Bogor, Ciamis, Cianjur, Cirebon, Garut, Indramayu, Karawang, Kuningan, Majalengka, Pangandaran, Purwakarta, Subang, Sukabumi, Sumedang, Tasikmalaya',
                'kota' => 'Bandung, Banjar, Bekasi, Bogor, Cimahi, Cirebon, Depok, Sukabumi, Tasikmalaya',
            ],
            'Jawa Tengah' => [
                'kabupaten' => 'Banjarnegara, Banyumas, Batang, Blora, Boyolali, Brebes, Cilacap, Demak, Grobogan, Jepara, Karanganyar, Kebumen, Kendal, Klaten, Kudus, Magelang, Pati, Pekalongan, Pemalang, Purbalingga, Purworejo, Rembang, Semarang, Sragen, Sukoharjo, Tegal, Temanggung, Wonogiri, Wonosobo',
                'kota' => 'Magelang, Pekalongan, Salatiga, Semarang, Surakarta, Tegal',
            ],
            'DI Yogyakarta' => [
                'kabupaten' => 'Bantul, Gunungkidul, Kulon Progo, Sleman',
                'kota' => 'Yogyakarta',
            ],
            'Jawa Timur' => [
                'kabupaten' => 'Bangkalan, Banyuwangi, Blitar, Bojonegoro, Bondowoso, Gresik, Jember, Jombang, Kediri, Lamongan, Lumajang, Madiun, Magetan, Malang, Mojokerto, Nganjuk, Ngawi, Pacitan, Pamekasan, Pasuruan, Ponorogo, Probolinggo, Sampang, Sidoarjo, Situbondo, Sumenep, Trenggalek, Tuban, Tulungagung',
                'kota' => 'Batu, Blitar, Kediri, Madiun, Malang, Mojokerto, Pasuruan, Probolinggo, Surabaya',
            ],
        ];

        foreach ($data as $namaProvinsi => $wilayah) {
            $provinsi = Provinsi::create(['nama' => $namaProvinsi]);

            foreach (['kabupaten', 'kota'] as $jenis) {
                foreach (explode(', ', $wilayah[$jenis]) as $nama) {
                    $provinsi->kabupatenKota()->create(['nama' => $nama, 'jenis' => $jenis]);
                }
            }
        }
    }
}
