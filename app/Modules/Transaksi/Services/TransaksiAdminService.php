<?php

namespace App\Modules\Transaksi\Services;

use App\Modules\Admin\Contracts\TransaksiAdminProvider;
use App\Modules\Transaksi\Models\Pesanan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

class TransaksiAdminService implements TransaksiAdminProvider
{
    public function __construct(
        private readonly PembersihPesananKedaluwarsa $pembersih,
    ) {}

    public function ringkasan(): array
    {
        $this->pembersih->bersihkan();

        $aktif = Pesanan::aktif()->count();
        $selesai = Pesanan::where('status', 'selesai')->count();
        $batalAtauTolak = Pesanan::whereIn('status', ['dibatalkan', 'ditolak'])->count();

        return [
            'total' => $aktif + $selesai + $batalAtauTolak,
            'aktif' => $aktif,
            'selesai' => $selesai,
            'batal_atau_tolak' => $batalAtauTolak,
        ];
    }

    public function ringkasanAkun(int $userId): array
    {
        $this->pembersih->bersihkan($userId, null);
        $this->pembersih->bersihkan(null, $userId);

        $semua = fn(): Builder => Pesanan::query()->where(function (Builder $q) use ($userId) {
            $q->where('pembeli_id', $userId)->orWhere('petani_id', $userId);
        });

        $aktif = $semua()->aktif()->count();
        $selesai = $semua()->where('status', 'selesai')->count();
        $batalAtauTolak = $semua()->whereIn('status', ['dibatalkan', 'ditolak'])->count();

        return [
            'total' => $aktif + $selesai + $batalAtauTolak,
            'aktif' => $aktif,
            'selesai' => $selesai,
            'batal_atau_tolak' => $batalAtauTolak,
            'sebagai_pembeli' => Pesanan::where('pembeli_id', $userId)->count(),
            'sebagai_petani' => Pesanan::where('petani_id', $userId)->count(),
        ];
    }

    public function riwayatAkun(int $userId, int $perHalaman = 15): LengthAwarePaginator
    {
        return Pesanan::query()
            ->where(function (Builder $q) use ($userId) {
                $q->where('pembeli_id', $userId)->orWhere('petani_id', $userId);
            })
            ->with(['pembeli', 'petani'])
            ->latest()
            ->paginate($perHalaman)
            ->withQueryString()
            ->through(function (Pesanan $p) use ($userId) {
                $sebagaiPembeli = $p->pembeli_id === $userId;
                $pihakLain = $sebagaiPembeli ? $p->petani : $p->pembeli;

                return [
                    'kode' => $p->kode,
                    'tanggal' => $p->created_at?->translatedFormat('j M Y, H.i') ?? '-',
                    'nama_produk' => $p->snap_nama,
                    'jumlah' => (int) $p->jumlah,
                    'satuan' => $p->snap_satuan,
                    'total_harga' => (int) $p->total_harga,
                    'status' => $p->status,
                    'label_status' => $p->labelStatus(),
                    'peran_di_pesanan' => $sebagaiPembeli ? 'Pembeli' : 'Penjual',
                    'pihak_lain_id' => $pihakLain?->id,
                    'pihak_lain_nama' => $pihakLain?->namaPublik() ?? '-',
                    'pihak_lain_email' => $pihakLain?->email ?? '',
                ];
            });
    }
}
