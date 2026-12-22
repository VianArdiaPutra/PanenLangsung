<?php

namespace App\Support;

use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;

/**
 * Semua upload gambar lewat sini: dikonversi ke WebP (fallback JPG),
 * dikecilkan, dan metadata EXIF/GPS terbuang karena gambar ditulis ulang oleh GD.
 */
class ImageService
{
    private const MAKS_PIKSEL = 16_000_000;

    /** Foto produk: disk public (boleh diakses publik). */
    public function simpanProduk(UploadedFile $file): string
    {
        return $this->simpan($file, 'produk', config('platform.gambar.disk_produk'));
    }

    /** Foto profil: dipotong persegi dari tengah lalu dikecilkan. Disk public. */
    public function simpanAvatar(UploadedFile $file): string
    {
        return $this->simpan(
            $file,
            'profil',
            config('platform.avatar.disk'),
            (int) config('platform.avatar.lebar'),
            true,
        );
    }

    /** Bukti laporan: disk local (privat, tidak bisa diakses lewat URL). */
    public function simpanLaporan(UploadedFile $file): string
    {
        return $this->simpan($file, 'laporan', config('platform.gambar.disk_laporan'));
    }

    public function hapus(?string $path, string $disk): void
    {
        if ($path) {
            Storage::disk($disk)->delete($path);
        }
    }

    /** Mengembalikan path relatif file di disk yang dipilih. */
    public function simpan(UploadedFile $file, string $folder, string $disk, ?int $lebarMaks = null, bool $persegi = false): string
    {
        $path = $file->getRealPath();
        $info = $path ? @getimagesize($path) : false;

        if ($info === false || ($info[0] * $info[1]) > self::MAKS_PIKSEL) {
            throw new InvalidArgumentException('File bukan gambar JPG, PNG, atau WebP yang valid.');
        }

        $img = $this->muat($path, $info[2]);
        imagepalettetotruecolor($img);

        $img = $this->putarSesuaiExif($img, $path, $info[2]);

        if ($persegi) {
            $img = $this->potongPersegi($img);
        }

        $img = $this->kecilkan($img, $lebarMaks ?? (int) config('platform.gambar.lebar_maks'));

        [$isi, $ekstensi] = $this->encode($img);

        $lokasi = $folder . '/' . Str::uuid() . '.' . $ekstensi;
        Storage::disk($disk)->put($lokasi, $isi);

        return $lokasi;
    }

    private function muat(string $path, int $tipe): GdImage
    {
        $img = match ($tipe) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($path),
            IMAGETYPE_PNG => @imagecreatefrompng($path),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : false,
            default => false,
        };

        if (! $img) {
            throw new InvalidArgumentException('File bukan gambar JPG, PNG, atau WebP yang valid.');
        }

        return $img;
    }

    private function putarSesuaiExif(GdImage $img, string $path, int $tipe): GdImage
    {
        if ($tipe !== IMAGETYPE_JPEG || ! function_exists('exif_read_data')) {
            return $img;
        }

        $exif = @exif_read_data($path);

        $derajat = match ($exif['Orientation'] ?? 1) {
            3 => 180,
            6 => -90,
            8 => 90,
            default => 0,
        };

        return $derajat === 0 ? $img : (imagerotate($img, $derajat, 0) ?: $img);
    }

    private function potongPersegi(GdImage $img): GdImage
    {
        $w = imagesx($img);
        $h = imagesy($img);
        $sisi = min($w, $h);

        return imagecrop($img, [
            'x' => (int) (($w - $sisi) / 2),
            'y' => (int) (($h - $sisi) / 2),
            'width' => $sisi,
            'height' => $sisi,
        ]) ?: $img;
    }

    private function kecilkan(GdImage $img, int $lebarMaks): GdImage
    {
        $w = imagesx($img);

        if ($w <= $lebarMaks) {
            return $img;
        }

        $h = (int) round(imagesy($img) * $lebarMaks / $w);

        return imagescale($img, $lebarMaks, $h) ?: $img;
    }

    /** @return array{0: string, 1: string} isi file dan ekstensinya */
    private function encode(GdImage $img): array
    {
        if (function_exists('imagewebp')) {
            imagealphablending($img, false);
            imagesavealpha($img, true);

            ob_start();
            $ok = imagewebp($img, null, (int) config('platform.gambar.kualitas_webp'));
            $isi = ob_get_clean();

            if ($ok && $isi !== '') {
                return [$isi, 'webp'];
            }
        }

        // Fallback JPG: transparansi diratakan ke latar putih.
        ob_start();
        imagejpeg($this->ratakan($img), null, (int) config('platform.gambar.kualitas_jpg'));

        return [ob_get_clean(), 'jpg'];
    }

    private function ratakan(GdImage $img): GdImage
    {
        $w = imagesx($img);
        $h = imagesy($img);

        $kanvas = imagecreatetruecolor($w, $h);
        imagefill($kanvas, 0, 0, imagecolorallocate($kanvas, 255, 255, 255));
        imagecopy($kanvas, $img, 0, 0, 0, 0, $w, $h);

        return $kanvas;
    }
}
