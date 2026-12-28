<?php

namespace App\Modules\Katalog\Services;

use App\Modules\Admin\Contracts\KatalogAdminProvider;
use App\Modules\Katalog\Models\KategoriProduk;
use App\Modules\Katalog\Models\Produk;
use Illuminate\Database\Eloquent\Builder;

class KatalogAdminService implements KatalogAdminProvider
{
    public function ringkasan(): array
    {
        return [
            'total' => Produk::count(),
            'tayang' => Produk::diEtalase()->count(),
            'diskon_panen_aktif' => Produk::diEtalase()->surplus()->count(),
            'diturunkan_admin' => Produk::whereNotNull('diturunkan_admin_at')->count(),
            'nonaktif_petani' => Produk::whereNull('diturunkan_admin_at')->where('aktif', false)->count(),
        ];
    }

    public function ringkasanAkun(int $userId): array
    {
        return [
            'total' => Produk::where('petani_id', $userId)->count(),
            'tayang' => Produk::diEtalase()->where('petani_id', $userId)->count(),
            'diturunkan_admin' => Produk::where('petani_id', $userId)->whereNotNull('diturunkan_admin_at')->count(),
        ];
    }

    public function daftarKategori(): array
    {
        return KategoriProduk::orderBy('nama')->pluck('nama', 'id')->all();
    }

    public function daftar(string $tab, ?int $kategoriId, string $cari, int $perHalaman = 15): array
    {
        $basis = fn(): Builder => Produk::query()
            ->when($kategoriId, fn(Builder $q) => $q->where('kategori_produk_id', $kategoriId))
            ->when($cari !== '', function (Builder $q) use ($cari) {
                $pola = '%' . addcslashes($cari, '%_\\') . '%';

                $q->where(function (Builder $w) use ($pola) {
                    $w->where('nama', 'like', $pola)
                        ->orWhereHas('petani', function (Builder $p) use ($pola) {
                            $p->where('name', 'like', $pola)
                                ->orWhere('nama_toko', 'like', $pola)
                                ->orWhere('email', 'like', $pola);
                        });
                });
            });

        $hitung = [
            'semua' => $basis()->count(),
            'tayang' => $basis()->diEtalase()->count(),
            'surplus' => $basis()->surplus()->count(),
            'diturunkan' => $basis()->whereNotNull('diturunkan_admin_at')->count(),
            'nonaktif' => $basis()->whereNull('diturunkan_admin_at')->where('aktif', false)->count(),
        ];

        $paginator = $basis()
            ->when($tab === 'tayang', fn(Builder $q) => $q->diEtalase())
            ->when($tab === 'surplus', fn(Builder $q) => $q->surplus())
            ->when($tab === 'diturunkan', fn(Builder $q) => $q->whereNotNull('diturunkan_admin_at'))
            ->when($tab === 'nonaktif', fn(Builder $q) => $q->whereNull('diturunkan_admin_at')->where('aktif', false))
            ->with(['kategori', 'petani'])
            ->latest()
            ->paginate($perHalaman)
            ->withQueryString()
            ->through(fn(Produk $p) => [
                'id' => $p->id,
                'nama' => $p->nama,
                'foto_url' => $p->fotoUrl(),
                'kategori_nama' => $p->kategori?->nama ?? '-',
                'petani_id' => $p->petani_id,
                'petani_nama' => $p->petani?->namaPublik() ?? '-',
                'petani_email' => $p->petani?->email ?? '',
                'petani_aktif' => (bool) ($p->petani?->aktif ?? false),
                'harga' => (int) $p->harga,
                'harga_normal' => $p->harga_normal ? (int) $p->harga_normal : null,
                'satuan' => $p->satuan,
                'is_surplus' => (bool) $p->is_surplus,
                'diskon_persen' => $p->diskonPersen(),
                'stok_tersedia' => (int) $p->stok_tersedia,
                'stok_tercadang' => (int) $p->stok_tercadang,
                'status_tayang' => $p->statusTayang(),
                'diturunkan_admin' => $p->diturunkanAdmin(),
                'alasan_moderasi' => $p->alasan_moderasi,
                'diturunkan_pada' => $p->diturunkan_admin_at?->translatedFormat('j M Y, H.i'),
            ]);

        return [
            'hitung' => $hitung,
            'paginator' => $paginator,
        ];
    }

    public function turunkan(int $produkId, string $alasan): array
    {
        $produk = Produk::find($produkId);

        if (! $produk) {
            return ['ok' => false, 'pesan' => 'Produk tidak ditemukan.'];
        }

        $produk->update([
            'diturunkan_admin_at' => now(),
            'alasan_moderasi' => trim($alasan),
        ]);

        return [
            'ok' => true,
            'pesan' => "Produk \"{$produk->nama}\" berhasil dibekukan dari etalase publik.",
        ];
    }

    public function pulihkan(int $produkId): array
    {
        $produk = Produk::find($produkId);

        if (! $produk) {
            return ['ok' => false, 'pesan' => 'Produk tidak ditemukan.'];
        }

        $produk->update([
            'diturunkan_admin_at' => null,
            'alasan_moderasi' => null,
        ]);

        return [
            'ok' => true,
            'pesan' => "Produk \"{$produk->nama}\" berhasil dipulihkan.",
        ];
    }
}
