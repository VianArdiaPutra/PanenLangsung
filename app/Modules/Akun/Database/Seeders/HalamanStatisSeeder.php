<?php

namespace App\Modules\Akun\Database\Seeders;

use App\Modules\Akun\Models\HalamanStatis;
use Illuminate\Database\Seeder;

class HalamanStatisSeeder extends Seeder
{
    public function run(): void
    {
        // Angka diambil dari config/platform.php supaya selalu sama dengan aturan di sistem.
        $isi = implode("\n\n", [
            "1. Tentang Platform\nPlatform ini mempertemukan petani dengan pembeli (konsumen dan distributor) di Pulau Jawa. Pembayaran dan pengiriman disepakati langsung antara petani dan pembeli.",
            "2. Jenis Akun dan Pemesanan\nAkun terdiri dari Individu dan Distributor (B2B). Akun Individu dapat membeli hasil panen dan sewaktu-waktu membuka lapak petani untuk berjualan. Petani juga dapat berbelanja dari petani lain, kecuali produk miliknya sendiri. Satu pesanan hanya untuk satu produk. Pesanan aktif per akun dibatasi "
                . config('platform.kuota_pesanan_aktif.konsumen') . " untuk akun Individu dan petani, serta "
                . config('platform.kuota_pesanan_aktif.distributor') . " untuk distributor.",
            "3. Respons Petani\nPetani diberi waktu "
                . config('platform.tenggat.respons_petani_jam') . " jam untuk menjawab pesanan. Pesanan yang tidak dijawab dibatalkan otomatis.",
            "4. Perkiraan Tiba\nPetani dapat memperpanjang perkiraan tiba paling banyak "
                . config('platform.perpanjangan.maks_kali') . " kali, paling lama +"
                . config('platform.perpanjangan.maks_jam') . " jam.",
            "5. Privasi\nNomor HP, alamat lengkap, dan tautan Google Maps tidak ditampilkan ke publik. Data tersebut hanya terbuka pada halaman detail pesanan setelah pesanan diterima petani.",
            "6. Pojok Surplus\nProduk surplus dijual dengan diskon minimal "
                . config('platform.surplus.diskon_minimal_persen') . "% dari harga normal dan otomatis hilang dari etalase setelah melewati batas segar.",
            "7. Ulasan\nUlasan hanya dapat diberikan setelah pesanan selesai, satu ulasan untuk setiap pesanan.",
        ]);

        HalamanStatis::updateOrCreate(
            ['slug' => 'syarat-dan-ketentuan'],
            ['judul' => 'Syarat dan Ketentuan', 'isi' => $isi],
        );
    }
}
