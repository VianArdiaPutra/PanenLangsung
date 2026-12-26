<?php

namespace App\Modules\Katalog\Contracts;

/** Kontrak Katalog ke Reputasi: tampilkan ringkasan rating & daftar ulasan di profil publik petani. */
interface ReputasiPetaniProvider
{
    /**
     * @return array{
     *     rata_rating: ?float,
     *     jumlah_ulasan: int,
     *     pesanan_selesai: int,
     *     distribusi: array<int, int>,
     *     ulasan: array<int, array{rating:int,komentar:?string,nama_pembeli:string,foto_pembeli:?string,nama_produk:string,waktu:string}>
     * }
     */
    public function ringkasanDanUlasan(int $petaniId, int $batasUlasan = 6): array;

    /**
     * @return array{
     *     items: array<int, array{rating:int,komentar:?string,nama_pembeli:string,foto_pembeli:?string,nama_produk:string,waktu:string}>,
     *     total: int,
     *     ada_lagi: bool,
     *     halaman_berikutnya: ?int
     * }
     */
    public function ulasanPetani(int $petaniId, ?int $rating = null, int $halaman = 1, int $perHalaman = 5): array;

    /**
     * @param  int[]  $petaniIds
     * @return array<int, array{rata_rating: float, jumlah_ulasan: int}>
     */
    public function ringkasanBanyakPetani(array $petaniIds): array;

    /**
     * @param  int[]  $produkIds
     * @return array<int, array{rata_rating: float, jumlah_ulasan: int}>
     */
    public function ringkasanBanyakProduk(array $produkIds): array;
    /**
     * @return array{rata_rating: ?float, jumlah_ulasan: int, terjual: int, distribusi: array<int, int>}
     */
    public function ringkasanProduk(int $produkId): array;

    /**
     * @return array{
     *     items: array<int, array{rating:int,komentar:?string,nama_pembeli:string,foto_pembeli:?string,waktu:string}>,
     *     total: int,
     *     ada_lagi: bool,
     *     halaman_berikutnya: ?int
     * }
     */
    public function ulasanProduk(int $produkId, ?int $rating = null, int $halaman = 1, int $perHalaman = 3): array;
}
