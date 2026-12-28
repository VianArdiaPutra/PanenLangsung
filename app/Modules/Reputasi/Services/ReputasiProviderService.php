<?php

namespace App\Modules\Reputasi\Services;

use App\Modules\Katalog\Contracts\ReputasiPetaniProvider;
use App\Modules\Reputasi\Contracts\PesananUlasanProvider;
use App\Modules\Reputasi\Models\Ulasan;
use App\Modules\Transaksi\Contracts\UlasanPesananProvider;

class ReputasiProviderService implements UlasanPesananProvider, ReputasiPetaniProvider
{
    public function __construct(
        private readonly PesananUlasanProvider $pesananProvider,
    ) {}

    public function untukPesanan(int $pesananId): ?array
    {
        $ulasan = Ulasan::where('pesanan_id', $pesananId)->first();

        if (! $ulasan) {
            return null;
        }

        return [
            'rating' => (int) $ulasan->rating,
            'komentar' => $ulasan->komentar,
            'dibuat_pada' => $ulasan->created_at?->translatedFormat('d M Y, H:i') ?? '-',
        ];
    }

    public function pesananSudahDiulas(array $pesananIds): array
    {
        $ids = array_values(array_unique(array_filter($pesananIds)));

        if (empty($ids)) {
            return [];
        }

        return Ulasan::whereIn('pesanan_id', $ids)
            ->pluck('pesanan_id')
            ->map(fn($id) => (int) $id)
            ->all();
    }

    public function ringkasanDanUlasan(int $petaniId, int $batasUlasan = 6): array
    {
        $perBintang = Ulasan::tampil()
            ->where('petani_id', $petaniId)
            ->selectRaw('rating, COUNT(*) as jumlah')
            ->groupBy('rating')
            ->pluck('jumlah', 'rating');

        $distribusi = [];
        $jumlahUlasan = 0;
        $jumlahSkor = 0;

        for ($b = 5; $b >= 1; $b--) {
            $hitung = (int) ($perBintang[$b] ?? 0);
            $distribusi[$b] = $hitung;
            $jumlahUlasan += $hitung;
            $jumlahSkor += $b * $hitung;
        }

        $rataRating = $jumlahUlasan > 0 ? round($jumlahSkor / $jumlahUlasan, 1) : null;

        $daftar = Ulasan::tampil()
            ->where('petani_id', $petaniId)
            ->with('pembeli')
            ->latest()
            ->limit($batasUlasan)
            ->get();

        $namaProduk = $this->pesananProvider->namaProdukPesanan(
            $daftar->pluck('pesanan_id')->all(),
        );

        return [
            'rata_rating' => $rataRating,
            'jumlah_ulasan' => $jumlahUlasan,
            'pesanan_selesai' => $this->pesananProvider->hitungSelesaiPetani($petaniId),
            'distribusi' => $distribusi,
            'ulasan' => $daftar->map(fn(Ulasan $u) => [
                'rating' => (int) $u->rating,
                'komentar' => $u->komentar,
                'nama_pembeli' => $u->pembeli?->namaPublik() ?? 'Pembeli',
                'foto_pembeli' => $u->pembeli?->fotoProfilUrl(),
                'nama_produk' => $namaProduk[$u->pesanan_id] ?? 'Produk',
                'waktu' => $u->created_at?->translatedFormat('d M Y') ?? '-',
            ])->all(),
        ];
    }

    public function ulasanPetani(int $petaniId, ?int $rating = null, int $halaman = 1, int $perHalaman = 5): array
    {
        $halaman = max(1, $halaman);
        $perHalaman = max(1, min(20, $perHalaman));

        $query = Ulasan::tampil()
            ->where('petani_id', $petaniId)
            ->when($rating !== null && $rating >= 1 && $rating <= 5, fn($q) => $q->where('rating', $rating));

        $total = (clone $query)->count();

        $daftar = $query->with('pembeli')
            ->latest()
            ->forPage($halaman, $perHalaman)
            ->get();

        $namaProduk = $this->pesananProvider->namaProdukPesanan(
            $daftar->pluck('pesanan_id')->all(),
        );

        $adaLagi = ($halaman * $perHalaman) < $total;

        return [
            'items' => $daftar->map(fn(Ulasan $u) => [
                'rating' => (int) $u->rating,
                'komentar' => $u->komentar,
                'nama_pembeli' => $u->pembeli?->namaPublik() ?? 'Pembeli',
                'foto_pembeli' => $u->pembeli?->fotoProfilUrl(),
                'nama_produk' => $namaProduk[$u->pesanan_id] ?? 'Produk',
                'waktu' => $u->created_at?->translatedFormat('d M Y') ?? '-',
            ])->all(),
            'total' => $total,
            'ada_lagi' => $adaLagi,
            'halaman_berikutnya' => $adaLagi ? $halaman + 1 : null,
        ];
    }

    public function ringkasanBanyakPetani(array $petaniIds): array
    {
        $ids = array_values(array_unique(array_filter($petaniIds)));

        if (empty($ids)) {
            return [];
        }

        return Ulasan::tampil()
            ->whereIn('petani_id', $ids)
            ->selectRaw('petani_id, COUNT(*) as jumlah, AVG(rating) as rata')
            ->groupBy('petani_id')
            ->get()
            ->mapWithKeys(fn($row) => [
                (int) $row->petani_id => [
                    'rata_rating' => round((float) $row->rata, 1),
                    'jumlah_ulasan' => (int) $row->jumlah,
                ],
            ])
            ->all();
    }

    public function ringkasanBanyakProduk(array $produkIds): array
    {
        $ids = array_values(array_unique(array_filter($produkIds)));

        if (empty($ids)) {
            return [];
        }

        return Ulasan::tampil()
            ->whereIn('produk_id', $ids)
            ->selectRaw('produk_id, COUNT(*) as jumlah, AVG(rating) as rata')
            ->groupBy('produk_id')
            ->get()
            ->mapWithKeys(fn($row) => [
                (int) $row->produk_id => [
                    'rata_rating' => round((float) $row->rata, 1),
                    'jumlah_ulasan' => (int) $row->jumlah,
                ],
            ])
            ->all();
    }

    public function ringkasanProduk(int $produkId): array
    {
        $perBintang = Ulasan::tampil()
            ->where('produk_id', $produkId)
            ->selectRaw('rating, COUNT(*) as jumlah')
            ->groupBy('rating')
            ->pluck('jumlah', 'rating');

        $distribusi = [];
        $total = 0;
        $jumlahSkor = 0;

        for ($b = 5; $b >= 1; $b--) {
            $hitung = (int) ($perBintang[$b] ?? 0);
            $distribusi[$b] = $hitung;
            $total += $hitung;
            $jumlahSkor += $b * $hitung;
        }

        return [
            'rata_rating' => $total > 0 ? round($jumlahSkor / $total, 1) : null,
            'jumlah_ulasan' => $total,
            'terjual' => $this->pesananProvider->hitungTerjualProduk($produkId),
            'distribusi' => $distribusi,
        ];
    }

    public function ulasanProduk(int $produkId, ?int $rating = null, int $halaman = 1, int $perHalaman = 3): array
    {
        $halaman = max(1, $halaman);
        $perHalaman = max(1, min(20, $perHalaman));

        $query = Ulasan::tampil()
            ->where('produk_id', $produkId)
            ->when($rating !== null && $rating >= 1 && $rating <= 5, fn($q) => $q->where('rating', $rating));

        $total = (clone $query)->count();

        $daftar = $query->with('pembeli')
            ->latest()
            ->forPage($halaman, $perHalaman)
            ->get();

        $adaLagi = ($halaman * $perHalaman) < $total;

        return [
            'items' => $daftar->map(fn(Ulasan $u) => [
                'rating' => (int) $u->rating,
                'komentar' => $u->komentar,
                'nama_pembeli' => $u->pembeli?->namaPublik() ?? 'Pembeli',
                'foto_pembeli' => $u->pembeli?->fotoProfilUrl(),
                'waktu' => $u->created_at?->translatedFormat('d M Y') ?? '-',
            ])->all(),
            'total' => $total,
            'ada_lagi' => $adaLagi,
            'halaman_berikutnya' => $adaLagi ? $halaman + 1 : null,
        ];
    }
}
