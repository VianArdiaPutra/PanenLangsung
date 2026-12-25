<?php

namespace App\Modules\Transaksi\Services;

use App\Modules\Transaksi\Models\Pesanan;

/**
 * Evaluasi kedaluwarsa pesanan berstatus 'diajukan' secara on-demand (tanpa cron job).
 * Pesanan 'diajukan' belum mencadangkan stok, jadi tidak perlu pelepasan stok.
 */
class PembersihPesananKedaluwarsa
{
    public function bersihkan(?int $pembeliId = null, ?int $petaniId = null): int
    {
        $jam = (int) config('platform.tenggat.respons_petani_jam');
        $batasWaktu = now()->subHours($jam);
        $sekarang = now();

        $dasar = fn() => Pesanan::where('status', 'diajukan')
            ->when($pembeliId, fn($q) => $q->where('pembeli_id', $pembeliId))
            ->when($petaniId, fn($q) => $q->where('petani_id', $petaniId));

        // 1. Lewat batas respons petani (24 jam).
        $jumlah = $dasar()
            ->where('created_at', '<=', $batasWaktu)
            ->update([
                'status' => 'dibatalkan',
                'dampak_batal_ke' => 'netral',
                'alasan' => "Dibatalkan otomatis karena tidak direspons petani dalam {$jam} jam.",
                'updated_at' => $sekarang,
            ]);

        // 2. Produk Diskon Panen yang batas segarnya habis lebih cepat dari 24 jam.
        $jumlah += $dasar()
            ->whereNotNull('snap_batas_segar')
            ->where('snap_batas_segar', '<=', $sekarang)
            ->update([
                'status' => 'dibatalkan',
                'dampak_batal_ke' => 'netral',
                'alasan' => 'Dibatalkan otomatis karena melewati batas segar produk.',
                'updated_at' => $sekarang,
            ]);

        return $jumlah;
    }

    /** Cek dan batalkan satu pesanan jika sudah melewati tenggat respons. */
    public function bersihkanSatu(Pesanan $pesanan): bool
    {
        if ($pesanan->status !== 'diajukan' || ! $pesanan->tenggatRespons()->isPast()) {
            return false;
        }

        $jam = (int) config('platform.tenggat.respons_petani_jam');
        $lewatJam = $pesanan->created_at->copy()->addHours($jam)->isPast();

        $pesanan->update([
            'status' => 'dibatalkan',
            'dampak_batal_ke' => 'netral',
            'alasan' => $lewatJam
                ? "Dibatalkan otomatis karena tidak direspons petani dalam {$jam} jam."
                : 'Dibatalkan otomatis karena melewati batas segar produk.',
        ]);

        return true;
    }
}
