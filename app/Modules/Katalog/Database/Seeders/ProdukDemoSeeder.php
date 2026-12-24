<?php

namespace App\Modules\Katalog\Database\Seeders;

use App\Modules\Akun\Models\User;
use App\Modules\Katalog\Models\KategoriProduk;
use App\Modules\Katalog\Models\Produk;
use GdImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Produk contoh dengan gambar placeholder yang dibuat PHP GD (tanpa file gambar eksternal).
 * Aman dijalankan berulang: produk dicari lewat petani + nama, batas segar surplus disegarkan lagi.
 */
class ProdukDemoSeeder extends Seeder
{
    /** Gradien gambar per kategori: [warna atas, warna bawah]. */
    private const WARNA = [
        'Sayuran' => ['#65A30D', '#166534'],
        'Buah-buahan' => ['#FB923C', '#C2410C'],
        'Beras dan Serealia' => ['#E7C873', '#A16207'],
        'Umbi-umbian' => ['#C084FC', '#6B21A8'],
        'Rempah dan Bumbu' => ['#F87171', '#991B1B'],
        'Kacang-kacangan' => ['#D6A66B', '#78350F'],
    ];

    public function run(): void
    {
        $kategori = KategoriProduk::pluck('id', 'nama');
        $petani = User::where('peran', 'petani')->pluck('id', 'email');

        foreach ($this->daftar() as $d) {
            $petaniId = $petani[$d['petani']] ?? null;
            $kategoriId = $kategori[$d['kategori']] ?? null;

            if (! $petaniId || ! $kategoriId) {
                $this->command?->warn("Dilewati (petani atau kategori tidak ada): {$d['nama']}");

                continue;
            }

            $surplus = isset($d['normal']);

            Produk::updateOrCreate(
                ['petani_id' => $petaniId, 'nama' => $d['nama']],
                [
                    'kategori_produk_id' => $kategoriId,
                    'deskripsi' => $d['deskripsi'],
                    'harga' => $d['harga'],
                    'harga_normal' => $d['normal'] ?? null,
                    'satuan' => $d['satuan'],
                    'foto' => $this->buatGambar($d['nama'], $d['kategori']),
                    'tanggal_panen' => today()->subDays($d['panen']),
                    'metode' => $d['metode'],
                    'stok_tersedia' => $d['stok'],
                    'is_surplus' => $surplus,
                    'alasan_surplus' => $d['alasan'] ?? null,
                    'batas_segar' => $surplus ? now()->addHours($d['jam']) : null,
                    'aktif' => true,
                ],
            );
        }
    }

    private function daftar(): array
    {
        return [
            // Produk reguler
            ['nama' => 'Tomat Segar Panen Pagi', 'kategori' => 'Sayuran', 'petani' => 'petani2@tani.test', 'harga' => 14500, 'satuan' => 'kg', 'stok' => 42, 'panen' => 1, 'metode' => 'diantar_penjual', 'deskripsi' => 'Tomat merah segar dipetik pagi hari, cocok untuk sambal dan masakan harian.'],
            ['nama' => 'Wortel Dieng', 'kategori' => 'Sayuran', 'petani' => 'petani2@tani.test', 'harga' => 12000, 'satuan' => 'kg', 'stok' => 120, 'panen' => 2, 'metode' => 'ambil_sendiri', 'deskripsi' => 'Wortel renyah dan manis dari dataran tinggi, ukuran sedang seragam.'],
            ['nama' => 'Cabai Merah Keriting', 'kategori' => 'Sayuran', 'petani' => 'petani3@tani.test', 'harga' => 38000, 'satuan' => 'kg', 'stok' => 25, 'panen' => 1, 'metode' => 'diantar_penjual', 'deskripsi' => 'Cabai merah keriting pedas segar, dipanen langsung dari kebun.'],
            ['nama' => 'Kacang Tanah Kupas', 'kategori' => 'Kacang-kacangan', 'petani' => 'petani3@tani.test', 'harga' => 28000, 'satuan' => 'kg', 'stok' => 70, 'panen' => 6, 'metode' => 'diantar_penjual', 'deskripsi' => 'Kacang tanah kupas bersih dan kering, siap diolah.'],
            ['nama' => 'Jagung Manis Kupas', 'kategori' => 'Beras dan Serealia', 'petani' => 'petani4@tani.test', 'harga' => 9500, 'satuan' => 'kg', 'stok' => 80, 'panen' => 1, 'metode' => 'diantar_penjual', 'deskripsi' => 'Jagung manis kupas, bulir penuh dan manis alami.'],
            ['nama' => 'Singkong Segar', 'kategori' => 'Umbi-umbian', 'petani' => 'petani4@tani.test', 'harga' => 5000, 'satuan' => 'kg', 'stok' => 200, 'panen' => 3, 'metode' => 'ambil_sendiri', 'deskripsi' => 'Singkong segar tanpa pestisida, pulen untuk digoreng atau direbus.'],
            ['nama' => 'Jeruk Keprok Batu', 'kategori' => 'Buah-buahan', 'petani' => 'petani5@tani.test', 'harga' => 22000, 'satuan' => 'kg', 'stok' => 60, 'panen' => 2, 'metode' => 'diantar_penjual', 'deskripsi' => 'Jeruk keprok manis segar langsung dari kebun di Batu.'],
            ['nama' => 'Pisang Cavendish', 'kategori' => 'Buah-buahan', 'petani' => 'petani5@tani.test', 'harga' => 25000, 'satuan' => 'sisir', 'stok' => 40, 'panen' => 2, 'metode' => 'diantar_penjual', 'deskripsi' => 'Pisang cavendish kualitas super, tingkat kematangan pas.'],
            ['nama' => 'Beras Pandan Wangi', 'kategori' => 'Beras dan Serealia', 'petani' => 'petani@tani.test', 'harga' => 14500, 'satuan' => 'kg', 'stok' => 500, 'panen' => 14, 'metode' => 'ambil_sendiri', 'deskripsi' => 'Beras pandan wangi pulen dan harum, digiling dari panen terbaru.'],
            ['nama' => 'Jahe Merah', 'kategori' => 'Rempah dan Bumbu', 'petani' => 'petani@tani.test', 'harga' => 32000, 'satuan' => 'kg', 'stok' => 45, 'panen' => 4, 'metode' => 'diantar_penjual', 'deskripsi' => 'Jahe merah segar beraroma kuat, cocok untuk minuman dan jamu.'],

            // Pojok Surplus (diskon minimal 20%, tiap alasan terwakili)
            ['nama' => 'Tomat Matang Lunak', 'kategori' => 'Sayuran', 'petani' => 'petani2@tani.test', 'harga' => 8000, 'normal' => 12000, 'alasan' => 'cepat_rusak', 'jam' => 30, 'satuan' => 'kg', 'stok' => 30, 'panen' => 3, 'metode' => 'diantar_penjual', 'deskripsi' => 'Tomat sangat matang, cocok untuk saus atau jus. Segera diolah.'],
            ['nama' => 'Wortel Bentuk Tidak Seragam', 'kategori' => 'Sayuran', 'petani' => 'petani@tani.test', 'harga' => 6500, 'normal' => 10000, 'alasan' => 'tidak_lolos_grade', 'jam' => 96, 'satuan' => 'kg', 'stok' => 90, 'panen' => 2, 'metode' => 'ambil_sendiri', 'deskripsi' => 'Rasa sama, bentuk tidak sempurna sehingga tidak lolos grade pasar.'],
            ['nama' => 'Beras Kelebihan Stok', 'kategori' => 'Beras dan Serealia', 'petani' => 'petani4@tani.test', 'harga' => 11000, 'normal' => 14500, 'alasan' => 'kelebihan_panen', 'jam' => 336, 'satuan' => 'kg', 'stok' => 300, 'panen' => 10, 'metode' => 'diantar_penjual', 'deskripsi' => 'Stok panen berlebih, kualitas tetap baik dan siap dikirim.'],
            ['nama' => 'Pisang Matang Pohon', 'kategori' => 'Buah-buahan', 'petani' => 'petani5@tani.test', 'harga' => 12000, 'normal' => 18000, 'alasan' => 'cepat_rusak', 'jam' => 48, 'satuan' => 'kg', 'stok' => 25, 'panen' => 1, 'metode' => 'diantar_penjual', 'deskripsi' => 'Pisang matang pohon yang manis, paling enak dimakan segera.'],
            ['nama' => 'Cabai Rawit Panen Berlebih', 'kategori' => 'Sayuran', 'petani' => 'petani3@tani.test', 'harga' => 30000, 'normal' => 40000, 'alasan' => 'kelebihan_panen', 'jam' => 120, 'satuan' => 'kg', 'stok' => 20, 'panen' => 1, 'metode' => 'diantar_penjual', 'deskripsi' => 'Cabai rawit pedas hasil panen berlebih, dijual lebih murah.'],
        ];
    }

    /** Membuat gambar placeholder 800x600 (gradien kategori + inisial + nama) lalu menyimpannya ke disk produk. */
    private function buatGambar(string $nama, string $kategori): string
    {
        $lebar = 800;
        $tinggi = 600;
        [$atas, $bawah] = self::WARNA[$kategori] ?? ['#94A3B8', '#334155'];
        [$r1, $g1, $b1] = sscanf($atas, '#%02x%02x%02x');
        [$r2, $g2, $b2] = sscanf($bawah, '#%02x%02x%02x');

        $img = imagecreatetruecolor($lebar, $tinggi);

        for ($y = 0; $y < $tinggi; $y++) {
            $t = $y / ($tinggi - 1);
            $warna = imagecolorallocate(
                $img,
                (int) ($r1 + ($r2 - $r1) * $t),
                (int) ($g1 + ($g2 - $g1) * $t),
                (int) ($b1 + ($b2 - $b1) * $t),
            );
            imageline($img, 0, $y, $lebar, $y, $warna);
        }

        $lingkaran = imagecolorallocatealpha($img, 255, 255, 255, 105);
        imagefilledellipse($img, 660, 110, 420, 420, $lingkaran);
        imagefilledellipse($img, 110, 540, 360, 360, $lingkaran);

        $this->tulis($img, strtoupper(substr($nama, 0, 1)), 14, intdiv($lebar, 2), 230);
        $baris = $this->bagi($nama);
        $skala = max(1, min(3, intdiv(440, max(1, max(array_map('strlen', $baris)) * 9))));
        foreach ($baris as $i => $teks) {
            $this->tulis($img, $teks, $skala, intdiv($lebar, 2), 430 + $i * (15 * $skala + 14));
        }

        if (function_exists('imagewebp')) {
            ob_start();
            imagewebp($img, null, 80);
            $isi = ob_get_clean();
            $ekstensi = 'webp';
        } else {
            ob_start();
            imagejpeg($img, null, 85);
            $isi = ob_get_clean();
            $ekstensi = 'jpg';
        }

        $lokasi = 'produk/demo-' . Str::slug($nama) . '.' . $ekstensi;
        Storage::disk(config('platform.gambar.disk_produk'))->put($lokasi, $isi);

        return $lokasi;
    }

    /** Membagi nama panjang menjadi dua baris di spasi terdekat dari tengah. */
    private function bagi(string $nama): array
    {
        if (strlen($nama) <= 14 || ! str_contains($nama, ' ')) {
            return [$nama];
        }

        $tengah = intdiv(strlen($nama), 2);
        $kiri = strrpos(substr($nama, 0, $tengah + 1), ' ');
        $kanan = strpos($nama, ' ', $tengah);

        $pos = match (true) {
            $kiri === false => $kanan,
            $kanan === false => $kiri,
            default => ($tengah - $kiri) <= ($kanan - $tengah) ? $kiri : $kanan,
        };

        return [substr($nama, 0, $pos), substr($nama, $pos + 1)];
    }

    /** Menulis teks putih transparan, diperbesar dari font bawaan GD (tanpa file font). */
    private function tulis(GdImage $img, string $teks, int $skala, int $cx, int $cy): void
    {
        $lebar = strlen($teks) * 9;
        $tinggi = 15;

        $kecil = imagecreatetruecolor($lebar, $tinggi);
        imagestring($kecil, 5, 0, 0, $teks, imagecolorallocate($kecil, 255, 255, 255));

        $mw = $lebar * $skala;
        $mh = $tinggi * $skala;
        $besar = imagecreatetruecolor($mw, $mh);
        imagecopyresampled($besar, $kecil, 0, 0, 0, 0, $mw, $mh, $lebar, $tinggi);

        $x0 = $cx - intdiv($mw, 2);
        $y0 = $cy - intdiv($mh, 2);

        for ($y = 0; $y < $mh; $y++) {
            for ($x = 0; $x < $mw; $x++) {
                $alfa = (imagecolorat($besar, $x, $y) & 0xFF) / 255 * 0.92;
                $dx = $x0 + $x;
                $dy = $y0 + $y;

                if ($alfa < 0.04 || $dx < 0 || $dy < 0 || $dx >= imagesx($img) || $dy >= imagesy($img)) {
                    continue;
                }

                $lama = imagecolorat($img, $dx, $dy);
                $campur = fn(int $c) => (int) ($c * (1 - $alfa) + 255 * $alfa);

                imagesetpixel($img, $dx, $dy, imagecolorallocate(
                    $img,
                    $campur(($lama >> 16) & 0xFF),
                    $campur(($lama >> 8) & 0xFF),
                    $campur($lama & 0xFF),
                ));
            }
        }
    }
}
