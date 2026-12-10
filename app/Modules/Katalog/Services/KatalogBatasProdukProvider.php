<?php

namespace App\Modules\Katalog\Services;

use App\Modules\Katalog\Models\Produk;
use App\Modules\Transaksi\Contracts\BatasProdukProvider;
use Illuminate\Support\Facades\DB;

class KatalogBatasProdukProvider implements BatasProdukProvider
{
    public function ambilUntukPemesanan(int $produkId): ?array
    {
        $produk = Produk::query()->diEtalase()->find($produkId);

        if (! $produk) {
            return null;
        }

        return [
            'id' => $produk->id,
            'petani_id' => $produk->petani_id,
            'nama' => $produk->nama,
            'harga' => $produk->harga,
            'satuan' => $produk->satuan,
            'foto' => $produk->foto,
            'metode' => $produk->metode,
            'batas_segar' => $produk->batas_segar?->toDateTimeString(),
            'stok_tersedia' => $produk->stok_tersedia,
        ];
    }

    public function cadangkanStok(int $produkId, int $jumlah): bool
    {
        if ($jumlah < 1) {
            return false;
        }

        return DB::transaction(function () use ($produkId, $jumlah) {
            $produk = Produk::whereKey($produkId)->lockForUpdate()->first();

            if (! $produk || $produk->stok_tersedia < $jumlah) {
                return false;
            }

            $produk->stok_tersedia -= $jumlah;
            $produk->stok_tercadang += $jumlah;
            $produk->save();

            return true;
        });
    }

    public function lepaskanStok(int $produkId, int $jumlah): void
    {
        DB::transaction(function () use ($produkId, $jumlah) {
            $produk = Produk::whereKey($produkId)->lockForUpdate()->first();

            if (! $produk) {
                return;
            }

            $lepas = min($jumlah, $produk->stok_tercadang);

            $produk->stok_tercadang -= $lepas;
            $produk->stok_tersedia += $lepas;
            $produk->save();
        });
    }

    public function selesaikanStok(int $produkId, int $jumlah): void
    {
        DB::transaction(function () use ($produkId, $jumlah) {
            $produk = Produk::whereKey($produkId)->lockForUpdate()->first();

            if (! $produk) {
                return;
            }

            $produk->stok_tercadang -= min($jumlah, $produk->stok_tercadang);
            $produk->save();
        });
    }
}
