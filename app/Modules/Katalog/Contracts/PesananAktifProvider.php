<?php

namespace App\Modules\Katalog\Contracts;

/** Kontrak Katalog ke Transaksi: Katalog perlu tahu apakah produk masih terikat pesanan aktif tanpa membaca tabel pesanan. */
interface PesananAktifProvider
{
    /** Pesanan aktif = status pada config('platform.status_aktif'). */
    public function adaPesananAktif(int $produkId): bool;
}
