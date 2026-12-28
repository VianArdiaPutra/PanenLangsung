<?php

namespace App\Modules\Admin\Contracts;

/** Kontrak Admin ke Katalog: ringkasan produk dan moderasi tayang produk. */
interface KatalogAdminProvider
{
    /**
     * @return array{
     *     total: int,
     *     tayang: int,
     *     diskon_panen_aktif: int,
     *     diturunkan_admin: int,
     *     nonaktif_petani: int
     * }
     */
    public function ringkasan(): array;

    /** @return array{total: int, tayang: int, diturunkan_admin: int} */
    public function ringkasanAkun(int $userId): array;

    /** @return array<int, string> */
    public function daftarKategori(): array;

    /**
     * @return array{
     *     hitung: array{semua: int, tayang: int, surplus: int, diturunkan: int, nonaktif: int},
     *     paginator: \Illuminate\Pagination\LengthAwarePaginator
     * }
     */
    public function daftar(string $tab, ?int $kategoriId, string $cari, int $perHalaman = 15): array;

    /** @return array{ok: bool, pesan: string} */
    public function turunkan(int $produkId, string $alasan): array;

    /** @return array{ok: bool, pesan: string} */
    public function pulihkan(int $produkId): array;
}
