<?php

namespace App\Modules\Reputasi\Contracts;

/** Kontrak Reputasi ke Transaksi: baca data pesanan untuk validasi ulasan dan ringkasan reputasi petani. */
interface PesananUlasanProvider
{
    /** @return array{id:int,kode:string,status:string,pembeli_id:int,petani_id:int,produk_id:int}|null */
    public function untukDiulas(string $kodePesanan): ?array;

    public function hitungSelesaiPetani(int $petaniId): int;
    public function hitungTerjualProduk(int $produkId): int;

    /** @param int[] $pesananIds @return array<int, string> */
    public function namaProdukPesanan(array $pesananIds): array;
}
