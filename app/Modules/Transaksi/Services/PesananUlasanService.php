<?php

namespace App\Modules\Transaksi\Services;

use App\Modules\Reputasi\Contracts\PesananUlasanProvider;
use App\Modules\Transaksi\Models\Pesanan;

class PesananUlasanService implements PesananUlasanProvider
{
    public function untukDiulas(string $kodePesanan): ?array
    {
        $pesanan = Pesanan::where('kode', $kodePesanan)->first();

        if (! $pesanan) {
            return null;
        }

        return [
            'id' => $pesanan->id,
            'kode' => $pesanan->kode,
            'status' => $pesanan->status,
            'pembeli_id' => $pesanan->pembeli_id,
            'petani_id' => $pesanan->petani_id,
            'produk_id' => $pesanan->produk_id,
        ];
    }

    public function hitungSelesaiPetani(int $petaniId): int
    {
        return Pesanan::where('petani_id', $petaniId)
            ->where('status', 'selesai')
            ->count();
    }

    public function hitungTerjualProduk(int $produkId): int
    {
        return (int) Pesanan::where('produk_id', $produkId)
            ->where('status', 'selesai')
            ->sum('jumlah');
    }

    public function namaProdukPesanan(array $pesananIds): array
    {
        if (empty($pesananIds)) {
            return [];
        }

        return Pesanan::whereIn('id', $pesananIds)
            ->pluck('snap_nama', 'id')
            ->map(fn($nama) => $nama ?: 'Produk')
            ->all();
    }
}
