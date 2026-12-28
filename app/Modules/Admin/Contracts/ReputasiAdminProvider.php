<?php

namespace App\Modules\Admin\Contracts;

/** Kontrak Admin ke Reputasi: ringkasan ulasan dan moderasi tampil/sembunyikan ulasan. */
interface ReputasiAdminProvider
{
    /**
     * @return array{
     *     total: int,
     *     tampil: int,
     *     disembunyikan: int,
     *     rata_rating: ?float
     * }
     */
    public function ringkasan(): array;

    /**
     * @return array{
     *     ulasan_diterima: int,
     *     rata_rating_diterima: ?float,
     *     ulasan_diberikan: int,
     *     disembunyikan: int
     * }
     */
    public function ringkasanAkun(int $userId): array;

    /**
     * @return array{
     *     hitung: array{semua: int, tampil: int, disembunyikan: int},
     *     paginator: \Illuminate\Pagination\LengthAwarePaginator
     * }
     */
    public function daftar(string $status, ?int $rating, string $cari, int $perHalaman = 15): array;

    /** @return array{ok: bool, pesan: string} */
    public function sembunyikan(int $ulasanId, string $alasan): array;

    /** @return array{ok: bool, pesan: string} */
    public function tampilkan(int $ulasanId): array;
}
