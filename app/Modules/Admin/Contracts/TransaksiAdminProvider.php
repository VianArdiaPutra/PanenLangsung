<?php

namespace App\Modules\Admin\Contracts;

use Illuminate\Pagination\LengthAwarePaginator;

/** Kontrak Admin ke Transaksi: ringkasan pesanan platform dan riwayat transaksi per akun. */
interface TransaksiAdminProvider
{
    /**
     * @return array{
     *     total: int,
     *     aktif: int,
     *     selesai: int,
     *     batal_atau_tolak: int
     * }
     */
    public function ringkasan(): array;

    /**
     * @return array{
     *     total: int,
     *     aktif: int,
     *     selesai: int,
     *     batal_atau_tolak: int,
     *     sebagai_pembeli: int,
     *     sebagai_petani: int
     * }
     */
    public function ringkasanAkun(int $userId): array;

    public function riwayatAkun(int $userId, int $perHalaman = 15): LengthAwarePaginator;
}
