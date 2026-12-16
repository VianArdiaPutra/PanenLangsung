<?php

namespace App\Modules\Transaksi\Services;

use App\Modules\Katalog\Contracts\PesananAktifProvider;
use App\Modules\Transaksi\Models\Pesanan;

class TransaksiPesananAktifProvider implements PesananAktifProvider
{
    public function adaPesananAktif(int $produkId): bool
    {
        return Pesanan::where('produk_id', $produkId)->aktif()->exists();
    }
}
