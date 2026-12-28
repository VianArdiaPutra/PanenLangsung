<?php

namespace App\Modules\Reputasi\Services;

use App\Modules\Admin\Contracts\ReputasiAdminProvider;
use App\Modules\Reputasi\Contracts\PesananUlasanProvider;
use App\Modules\Reputasi\Models\Ulasan;
use Illuminate\Database\Eloquent\Builder;

class ReputasiAdminService implements ReputasiAdminProvider
{
    public function __construct(
        private readonly PesananUlasanProvider $pesananProvider,
    ) {}

    public function ringkasan(): array
    {
        $tampil = Ulasan::tampil()->count();
        $disembunyikan = Ulasan::whereNotNull('disembunyikan_at')->count();
        $rata = $tampil > 0 ? round((float) Ulasan::tampil()->avg('rating'), 1) : null;

        return [
            'total' => $tampil + $disembunyikan,
            'tampil' => $tampil,
            'disembunyikan' => $disembunyikan,
            'rata_rating' => $rata,
        ];
    }

    public function ringkasanAkun(int $userId): array
    {
        $diterima = Ulasan::tampil()->where('petani_id', $userId)->count();
        $rata = $diterima > 0
            ? round((float) Ulasan::tampil()->where('petani_id', $userId)->avg('rating'), 1)
            : null;

        return [
            'ulasan_diterima' => $diterima,
            'rata_rating_diterima' => $rata,
            'ulasan_diberikan' => Ulasan::where('pembeli_id', $userId)->count(),
            'disembunyikan' => Ulasan::whereNotNull('disembunyikan_at')
                ->where(fn(Builder $q) => $q->where('pembeli_id', $userId)->orWhere('petani_id', $userId))
                ->count(),
        ];
    }

    public function daftar(string $status, ?int $rating, string $cari, int $perHalaman = 15): array
    {
        $basis = fn(): Builder => Ulasan::query()
            ->when($rating !== null && $rating >= 1 && $rating <= 5, fn(Builder $q) => $q->where('rating', $rating))
            ->when($cari !== '', function (Builder $q) use ($cari) {
                $pola = '%' . addcslashes($cari, '%_\\') . '%';

                $q->where(function (Builder $w) use ($pola) {
                    $w->where('komentar', 'like', $pola)
                        ->orWhereHas('pembeli', function (Builder $p) use ($pola) {
                            $p->where('name', 'like', $pola)
                                ->orWhere('email', 'like', $pola)
                                ->orWhere('nama_usaha', 'like', $pola);
                        })
                        ->orWhereHas('petani', function (Builder $p) use ($pola) {
                            $p->where('name', 'like', $pola)
                                ->orWhere('email', 'like', $pola)
                                ->orWhere('nama_toko', 'like', $pola);
                        });
                });
            });

        $hitung = [
            'semua' => $basis()->count(),
            'tampil' => $basis()->whereNull('disembunyikan_at')->count(),
            'disembunyikan' => $basis()->whereNotNull('disembunyikan_at')->count(),
        ];

        $paginator = $basis()
            ->when($status === 'tampil', fn(Builder $q) => $q->whereNull('disembunyikan_at'))
            ->when($status === 'disembunyikan', fn(Builder $q) => $q->whereNotNull('disembunyikan_at'))
            ->with(['pembeli', 'petani'])
            ->latest()
            ->paginate($perHalaman)
            ->withQueryString();

        $namaProduk = $this->pesananProvider->namaProdukPesanan(
            $paginator->getCollection()->pluck('pesanan_id')->all(),
        );

        $paginator->through(fn(Ulasan $u) => [
            'id' => $u->id,
            'rating' => (int) $u->rating,
            'komentar' => $u->komentar,
            'pembeli_id' => $u->pembeli_id,
            'pembeli_nama' => $u->pembeli?->namaPublik() ?? 'Pembeli',
            'pembeli_email' => $u->pembeli?->email ?? '',
            'petani_id' => $u->petani_id,
            'petani_nama' => $u->petani?->namaPublik() ?? 'Petani',
            'petani_email' => $u->petani?->email ?? '',
            'nama_produk' => $namaProduk[$u->pesanan_id] ?? 'Produk',
            'waktu' => $u->created_at?->translatedFormat('j M Y') ?? '-',
            'disembunyikan' => $u->disembunyikan(),
            'alasan_moderasi' => $u->alasan_moderasi,
            'disembunyikan_pada' => $u->disembunyikan_at?->translatedFormat('j M Y, H.i'),
        ]);

        return [
            'hitung' => $hitung,
            'paginator' => $paginator,
        ];
    }

    public function sembunyikan(int $ulasanId, string $alasan): array
    {
        $ulasan = Ulasan::find($ulasanId);

        if (! $ulasan) {
            return ['ok' => false, 'pesan' => 'Ulasan tidak ditemukan.'];
        }

        $ulasan->update([
            'disembunyikan_at' => now(),
            'alasan_moderasi' => trim($alasan),
        ]);

        return [
            'ok' => true,
            'pesan' => 'Ulasan berhasil disembunyikan dari tampilan publik dan perhitungan rating.',
        ];
    }

    public function tampilkan(int $ulasanId): array
    {
        $ulasan = Ulasan::find($ulasanId);

        if (! $ulasan) {
            return ['ok' => false, 'pesan' => 'Ulasan tidak ditemukan.'];
        }

        $ulasan->update([
            'disembunyikan_at' => null,
            'alasan_moderasi' => null,
        ]);

        return [
            'ok' => true,
            'pesan' => 'Ulasan berhasil ditampilkan kembali.',
        ];
    }
}
