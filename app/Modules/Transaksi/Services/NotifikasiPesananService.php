<?php

namespace App\Modules\Transaksi\Services;

use App\Modules\Akun\Models\User;
use App\Modules\Transaksi\Models\NotifikasiPesanan;

/**
 * Menyediakan daftar riwayat notifikasi persisten (maksimal 30 terbaru)
 * beserta hitungan yang belum dibaca untuk ikon lonceng di header.
 */
class NotifikasiPesananService
{
    public function __construct(
        private PembersihPesananKedaluwarsa $pembersih,
    ) {}

    /**
     * @return array{
     *     jumlah: int,
     *     daftar: array<int, array{id: int, jenis: string, judul: string, keterangan: string, waktu: string, url: string, dibaca: bool}>
     * }
     */
    public function untuk(User $user): array
    {
        if (! $user->bisaMemesan()) {
            return ['jumlah' => 0, 'daftar' => []];
        }

        // Evaluasi kedaluwarsa & auto-selesai on-demand agar notifikasi otomatis ikut muncul.
        $this->pembersih->bersihkan(pembeliId: $user->id);
        if ($user->adalah('petani')) {
            $this->pembersih->bersihkan(petaniId: $user->id);
        }

        $maks = (int) config('platform.notifikasi.maks_simpan', 30);

        $rows = NotifikasiPesanan::where('user_id', $user->id)
            ->orderByDesc('id')
            ->limit($maks)
            ->get();

        $belumDibaca = $rows->whereNull('dibaca_at')->count();

        return [
            'jumlah' => $belumDibaca,
            'daftar' => $rows->map(fn(NotifikasiPesanan $n) => [
                'id' => $n->id,
                'jenis' => $n->jenis,
                'judul' => $n->judul,
                'keterangan' => $n->keterangan,
                'waktu' => $n->created_at->diffForHumans(),
                'url' => route('notifikasi.buka', $n),
                'dibaca' => $n->dibaca_at !== null,
            ])->all(),
        ];
    }
}
