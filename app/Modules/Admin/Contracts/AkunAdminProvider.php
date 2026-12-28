<?php

namespace App\Modules\Admin\Contracts;

/** Kontrak Admin ke Akun: statistik, daftar, detail, dan aktivasi/nonaktivasi akun. */
interface AkunAdminProvider
{
    /**
     * @return array{
     *     total: int,
     *     aktif: int,
     *     nonaktif: int,
     *     per_peran: array{konsumen: int, petani: int, distributor: int, admin: int}
     * }
     */
    public function ringkasan(): array;

    /**
     * @return array{
     *     hitung: array{semua: int, konsumen: int, petani: int, distributor: int, admin: int},
     *     paginator: \Illuminate\Pagination\LengthAwarePaginator
     * }
     */
    public function daftar(?string $peran, ?string $status, string $cari, int $perHalaman = 15): array;

    public function detail(int $userId): ?array;

    /** @return array{ok: bool, pesan: string} */
    public function ubahStatusAktif(int $userId, int $adminId, bool $aktif): array;
}
