<?php

namespace App\Modules\Transaksi\Contracts;

/** Kontrak Transaksi ke Reputasi: ambil ulasan milik sebuah pesanan jika sudah ada. */
interface UlasanPesananProvider
{
    /** @return array{rating:int,komentar:?string,dibuat_pada:string}|null */
    public function untukPesanan(int $pesananId): ?array;
}
