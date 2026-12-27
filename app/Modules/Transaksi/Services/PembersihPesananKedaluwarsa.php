<?php

namespace App\Modules\Transaksi\Services;

use App\Modules\Transaksi\Contracts\BatasProdukProvider;
use App\Modules\Transaksi\Models\Pesanan;
use Illuminate\Support\Facades\DB;

/**
 * Evaluasi tenggat pesanan secara on-demand (tanpa cron job):
 * 1. Pesanan 'diajukan' lewat batas respons / batas segar -> dibatalkan otomatis.
 * 2. Pesanan 'menunggu_konfirmasi' lewat 3x24 jam -> diselesaikan otomatis & stok dipotong permanen.
 */
class PembersihPesananKedaluwarsa
{
    public function __construct(
        private BatasProdukProvider $produk,
        private PencatatNotifikasiPesanan $notifikasi,
    ) {}

    public function bersihkan(?int $pembeliId = null, ?int $petaniId = null): int
    {
        $jam = (int) config('platform.tenggat.respons_petani_jam');
        $batasWaktu = now()->subHours($jam);
        $sekarang = now();$jumlah = 0;

        // 1. Pesanan 'diajukan' yang lewat batas respons atau batas segar.
        $idKedaluwarsa = Pesanan::where('status', 'diajukan')
            ->when($pembeliId, fn($q) => $q->where('pembeli_id',$pembeliId))
            ->when($petaniId, fn($q) => $q->where('petani_id',$petaniId))
            ->where(function ($q) use ($batasWaktu,$sekarang) {
                $q->where('created_at', '<=',$batasWaktu)
                    ->orWhere(function ($q2) use ($sekarang) {$q2->whereNotNull('snap_batas_segar')
                            ->where('snap_batas_segar', '<=', $sekarang);
                    });
            })
            ->pluck('id');

        foreach ($idKedaluwarsa as$id) {
            if ($this->batalkanKedaluwarsaById((int) $id)) {$jumlah++;
            }
        }

        // 2. Auto-selesai pesanan yang sudah ditandai selesai petani lewat 3x24 jam.
        $jamKonfirmasi = (int) config('platform.tenggat.konfirmasi_selesai_jam');
        $batasKonfirmasi = now()->subHours($jamKonfirmasi);

        $idSiapSelesai = Pesanan::where('status', 'menunggu_konfirmasi')
            ->whereNotNull('petani_selesai_at')
            ->where('petani_selesai_at', '<=', $batasKonfirmasi)
            ->when($pembeliId, fn($q) => $q->where('pembeli_id',$pembeliId))
            ->when($petaniId, fn($q) => $q->where('petani_id',$petaniId))
            ->pluck('id');

        foreach ($idSiapSelesai as$id) {
            if ($this->selesaikanOtomatisById((int) $id)) {$jumlah++;
            }
        }

        return $jumlah;
    }

    /** Cek dan proses tenggat untuk satu pesanan (batal otomatis atau selesai otomatis). */
    public function bersihkanSatu(Pesanan $pesanan): bool
    {
        if ($pesanan->status === 'diajukan' &&$pesanan->tenggatRespons()->isPast()) {
            return $this->batalkanKedaluwarsaById($pesanan->id);
        }

        if ($pesanan->status === 'menunggu_konfirmasi' &&$pesanan->batasKonfirmasiSelesai()?->isPast()) {
            return $this->selesaikanOtomatisById($pesanan->id);
        }

        return false;
    }

    private function batalkanKedaluwarsaById(int $pesananId): bool
    {
        return DB::transaction(function () use ($pesananId) {
            $p = Pesanan::whereKey($pesananId)->lockForUpdate()->first();

            if (! $p || $p->status !== 'diajukan' || !$p->tenggatRespons()->isPast()) {
                return false;
            }

            $jam = (int) config('platform.tenggat.respons_petani_jam');$lewatJam = $p->created_at->copy()->addHours($jam)->isPast();
            $alasan =$lewatJam
                ? "Dibatalkan otomatis karena tidak direspons petani dalam {$jam} jam."
                : 'Dibatalkan otomatis karena melewati batas segar produk.';

            $p->status = 'dibatalkan';$p->dampak_batal_ke = 'netral';
            $p->alasan =$alasan;
            $p->save();

            $this->notifikasi->catat($p->pembeli_id,
                $p->id, 'pesanan_dibatalkan', 'Pesanan dibatalkan otomatis', "**{$p->snap_nama}** · {$alasan}",
            );

            return true;
        });
    }

    private function selesaikanOtomatisById(int $pesananId): bool
    {
        return DB::transaction(function () use ($pesananId) {
            $p = Pesanan::whereKey($pesananId)->lockForUpdate()->first();

            if (! $p || $p->status !== 'menunggu_konfirmasi' || !$p->batasKonfirmasiSelesai()?->isPast()) {
                return false;
            }

            $this->produk->selesaikanStok($p->produk_id,$p->jumlah);

            $p->status = 'selesai';
            $p->selesai_at = now();$p->save();

            $jam = (int) config('platform.tenggat.konfirmasi_selesai_jam');

            $this->notifikasi->catat(
                $p->petani_id,$p->id,
                'pesanan_selesai',
                'Penjualan selesai otomatis',
                "**{$p->snap_nama}** ({$p->jumlah} {$p->snap_satuan}) selesai otomatis setelah {$jam} jam.",
            );

            $this->notifikasi->catat(
                $p->pembeli_id,$p->id,
                'pesanan_selesai',
                'Pesanan selesai otomatis',
                "**{$p->snap_nama}** telah selesai otomatis. Silakan beri ulasan untuk petani.",
            );

            return true;
        });
    }
}