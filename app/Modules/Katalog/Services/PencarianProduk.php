<?php

namespace App\Modules\Katalog\Services;

use App\Modules\Akun\Models\Provinsi;
use App\Modules\Katalog\Models\KategoriProduk;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/** Filter bersama untuk Etalase dan Pojok Surplus. */
class PencarianProduk
{
    /** Ambil filter dari query string. Nilai yang tidak valid diabaikan. */
    public function dariRequest(Request $request, array $urutanBoleh, string $urutanDefault): array
    {
        $panen = (string) $request->query('panen_mulai', '');
        $alasan = $request->query('alasan');
        $tipe = $request->query('tipe');
        $urut = $request->query('urut');

        return [
            'q' => trim((string) $request->query('q', '')),
            'kategori' => $request->integer('kategori') ?: null,
            'provinsi' => $request->integer('provinsi') ?: null,
            'kabupaten' => $request->integer('kabupaten') ?: null,
            'panen_mulai' => Carbon::canBeCreatedFromFormat($panen, 'Y-m-d') ? $panen : null,
            'alasan' => in_array($alasan, config('platform.surplus.alasan'), true) ? $alasan : null,
            'tipe' => in_array($tipe, ['reguler', 'surplus'], true) ? $tipe : null,
            'urut' => in_array($urut, $urutanBoleh, true) ? $urut : $urutanDefault,
        ];
    }

    public function terapkan(Builder $query, array $f): Builder
    {
        return $query
            ->when($f['q'] !== '', function (Builder $q) use ($f) {
                $pola = '%' . addcslashes($f['q'], '%_\\') . '%';

                // Nama toko selalu ada untuk petani; nama asli akun tidak ikut dicocokkan.
                $q->where(fn(Builder $w) => $w->where('nama', 'like', $pola)
                    ->orWhereHas('petani', fn(Builder $p) => $p->where('nama_toko', 'like', $pola)));
            })
            ->when($f['kategori'], fn(Builder $q, $id) => $q->where('kategori_produk_id', $id))
            ->when($f['kabupaten'], fn(Builder $q, $id) => $q->whereHas('petani', fn(Builder $p) => $p->where('kabupaten_kota_id', $id)))
            ->when(! $f['kabupaten'] && $f['provinsi'], fn(Builder $q) => $q->whereHas(
                'petani.kabupatenKota',
                fn(Builder $k) => $k->where('provinsi_id', $f['provinsi']),
            ))
            ->when($f['panen_mulai'], fn(Builder $q, $tanggal) => $q->whereDate('tanggal_panen', '>=', $tanggal));
    }

    /** Pilihan untuk dropdown filter. */
    public function opsi(): array
    {
        return [
            'kategori' => KategoriProduk::orderBy('nama')->pluck('nama', 'id')->all(),
            'provinsi' => Provinsi::orderBy('nama')->pluck('nama', 'id')->all(),
        ];
    }
}
