<?php

namespace App\Modules\Akun\Services;

class TeleponNormalizer
{
    /**
     * Ubah 08xx, +628xx, atau 8xx menjadi 628xx.
     * Mengembalikan null kalau input kosong.
     */
    public static function normalisasi(?string $nomor): ?string
    {
        $digit = preg_replace('/\D+/', '', (string) $nomor);

        if ($digit === '') {
            return null;
        }

        $kode = config('platform.telepon.kode_negara');

        if (str_starts_with($digit, $kode)) {
            return $digit;
        }

        if (str_starts_with($digit, '0')) {
            return $kode . substr($digit, 1);
        }

        return $kode . $digit;
    }

    /** Format yang sah: 628 diikuti 8 sampai 12 digit. */
    public static function valid(?string $nomor): bool
    {
        $kode = config('platform.telepon.kode_negara');

        return (bool) preg_match('/^' . $kode . '8\d{8,12}$/', (string) $nomor);
    }
}
