<?php

namespace App\Modules\Transaksi\Services;

use App\Modules\Transaksi\Models\NotifikasiPesanan;

/**
 * Menyimpan riwayat notifikasi pesanan ke database dan memangkas
 * notifikasi terlama agar tiap pengguna maksimal menyimpan 30 riwayat.
 */
class PencatatNotifikasiPesanan
{
    public function catat(
        int $userId,
        int $pesananId,
        string $jenis,
        string $judul,
        string $keterangan,
    ): NotifikasiPesanan {
        $notifikasi = NotifikasiPesanan::create([
            'user_id' => $userId,
            'pesanan_id' => $pesananId,
            'jenis' => $jenis,
            'judul' => $judul,
            'keterangan' => $keterangan,
        ]);

        $this->pangkasLama($userId);

        return $notifikasi;
    }

    private function pangkasLama(int $userId): void
    {
        $maks = (int) config('platform.notifikasi.maks_simpan', 30);

        $batasId = NotifikasiPesanan::where('user_id', $userId)
            ->orderByDesc('id')
            ->skip(max(0, $maks - 1))
            ->value('id');

        if ($batasId) {
            NotifikasiPesanan::where('user_id', $userId)
                ->where('id', '<', $batasId)
                ->delete();
        }
    }
}
