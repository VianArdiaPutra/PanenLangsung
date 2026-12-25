<?php

namespace App\Modules\Transaksi\Services;

use App\Modules\Transaksi\Models\Pesanan;
use RuntimeException;

/** Menghasilkan kode pesanan unik: prefix (default PL-) + 8 karakter acak tanpa karakter mirip. */
class KodePesananGenerator
{
    private const ALFABET = '23456789ABCDEFGHJKMNPQRSTUVWXYZ';

    private const PANJANG = 8;

    public function buat(): string
    {
        $prefix = (string) config('platform.pesanan.prefix', 'PL-');
        $maksIndeks = strlen(self::ALFABET) - 1;

        for ($percobaan = 0; $percobaan < 10; $percobaan++) {
            $acak = '';

            for ($i = 0; $i < self::PANJANG; $i++) {
                $acak .= self::ALFABET[random_int(0, $maksIndeks)];
            }

            $kode = $prefix . $acak;

            if (! Pesanan::where('kode', $kode)->exists()) {
                return $kode;
            }
        }

        throw new RuntimeException('Gagal membuat kode pesanan unik.');
    }
}
