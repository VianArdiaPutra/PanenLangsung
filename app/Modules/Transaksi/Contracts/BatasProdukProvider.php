<?php

namespace App\Modules\Transaksi\Contracts;

interface BatasProdukProvider
{
    /**
     * Ambil data produk yang dibutuhkan saat pesanan dibuat.
     * Mengembalikan null jika produk tidak ada atau tidak boleh dipesan
     * (nonaktif, stok habis, atau surplus yang sudah lewat batas_segar).
     *
     * @return array{
     *     id: int,
     *     petani_id: int,
     *     nama: string,
     *     harga: int,
     *     satuan: string,
     *     foto: string|null,
     *     metode: string,
     *     batas_segar: string|null,
     *     stok_tersedia: int
     * }|null
     */
    public function ambilUntukPemesanan(int $produkId): ?array;
    public function cadangkanStok(int $produkId, int $jumlah): bool;
    public function lepaskanStok(int $produkId, int $jumlah): void;
    public function selesaikanStok(int $produkId, int $jumlah): void;
}
