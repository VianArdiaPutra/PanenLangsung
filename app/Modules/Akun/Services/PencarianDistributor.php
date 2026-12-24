<?php

namespace App\Modules\Akun\Services;

use App\Modules\Akun\Contracts\DaftarKategoriProvider;
use App\Modules\Akun\Models\Provinsi;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/** Filter direktori mitra grosir. Nilai yang tidak valid diabaikan. */
class PencarianDistributor
{
    public function __construct(private DaftarKategoriProvider $kategori) {}

    public function dariRequest(Request $request): array
    {
        $slug = (string) $request->query('kategori', '');

        return [
            'q' => trim((string) $request->query('q', '')),
            'kategori' => array_key_exists($slug, $this->kategori->opsi()) ? $slug : null,
            'provinsi' => $request->integer('provinsi') ?: null,
            'kabupaten' => $request->integer('kabupaten') ?: null,
            'pasokan' => $request->integer('pasokan') ?: null,
        ];
    }

    public function terapkan(Builder $query, array $f): Builder
    {
        return $query
            ->when($f['q'] !== '', function (Builder $q) use ($f) {
                $pola = '%' . addcslashes($f['q'], '%_\\') . '%';
                $kata = Str::lower($f['q']);

                // Komoditas = kategori yang dicari mitra (cocok sebagian dengan nama kategori).
                $slugCocok = collect($this->kategori->opsi())
                    ->filter(fn($nama) => Str::contains(Str::lower($nama), $kata))
                    ->keys();

                // Nama yang dicocokkan hanya yang memang tampil ke publik, agar nama asli tidak bisa ditebak.
                $q->where(function (Builder $w) use ($pola, $slugCocok) {
                    $w->where('nama_usaha', 'like', $pola)
                        ->orWhere(fn(Builder $x) => $x->whereNull('nama_usaha')->where('name', 'like', $pola))
                        ->orWhereHas('kabupatenKota', fn(Builder $k) => $k->where('nama', 'like', $pola));

                    foreach ($slugCocok as $slug) {
                        $w->orWhereJsonContains('kategori_dicari', $slug);
                    }
                });
            })
            ->when($f['kategori'], fn(Builder $q, $slug) => $q->whereJsonContains('kategori_dicari', $slug))
            ->when($f['kabupaten'], fn(Builder $q, $id) => $q->where('kabupaten_kota_id', $id))
            ->when(! $f['kabupaten'] && $f['provinsi'], fn(Builder $q) => $q->whereHas(
                'kabupatenKota',
                fn(Builder $k) => $k->where('provinsi_id', $f['provinsi']),
            ))
            ->when($f['pasokan'], fn(Builder $q, $kg) => $q->where(
                fn(Builder $w) => $w->whereNull('kapasitas_min_kg')->orWhere('kapasitas_min_kg', '<=', $kg),
            ));
    }

    /** Pilihan untuk dropdown filter. */
    public function opsi(): array
    {
        return [
            'kategori' => $this->kategori->opsi(),
            'provinsi' => Provinsi::orderBy('nama')->pluck('nama', 'id')->all(),
        ];
    }
}
