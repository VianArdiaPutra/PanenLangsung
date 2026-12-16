<?php

namespace App\Modules\Katalog\Services;

use App\Modules\Katalog\Contracts\PesananAktifProvider;
use App\Modules\Katalog\Models\Produk;

/** Satu tempat untuk aturan "produk ini masih terikat pesanan, jangan dihapus atau diubah satuannya". */
class ProdukGuard
{
    public function __construct(private PesananAktifProvider $pesanan) {}

    public function terikatPesananAktif(Produk $produk): bool
    {
        return $produk->stok_tercadang > 0 || $this->pesanan->adaPesananAktif($produk->id);
    }
}
