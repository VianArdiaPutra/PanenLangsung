<?php

namespace App\Modules\Katalog\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Katalog\Contracts\ReputasiPetaniProvider;
use App\Modules\Katalog\Models\Produk;
use App\Modules\Katalog\Services\PencarianProduk;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EtalaseController extends Controller
{
    /** Jumlah produk per muatan (satu halaman paginasi = satu muatan scroll). */
    private const PER_MUATAN = 15;

    public function __construct(
        private readonly ReputasiPetaniProvider $reputasi,
    ) {}

    /** Pasar Tani memuat semua produk (reguler dan diskon); filter Tipe Produk bisa mempersempit. */
    public function index(Request $request, PencarianProduk $pencarian): View|JsonResponse
    {
        $f = $pencarian->dariRequest($request, ['terbaru', 'harga_terendah', 'harga_tertinggi'], 'terbaru');

        $produk = $pencarian
            ->terapkan(Produk::diEtalase()->with('petani.kabupatenKota', 'kategori'), $f)
            ->when($f['tipe'] === 'reguler', fn($q) => $q->where('is_surplus', false))
            ->when($f['tipe'] === 'surplus', fn($q) => $q->where('is_surplus', true))
            ->when($f['urut'] === 'terbaru', fn($q) => $q->latest())
            ->when($f['urut'] === 'harga_terendah', fn($q) => $q->orderBy('harga'))
            ->when($f['urut'] === 'harga_tertinggi', fn($q) => $q->orderByDesc('harga'))
            ->orderBy('id') // pengurutan pasti agar muatan berikutnya tidak menduplikasi atau melewatkan produk
            ->paginate(self::PER_MUATAN)
            ->withQueryString();

        $ratingProduk = $this->ratingProduk($produk);

        if ($request->ajax()) {
            return $this->muatanKartu($produk, true, $ratingProduk);
        }

        return view('katalog::publik.etalase', [
            'produk' => $produk,
            'f' => $f,
            'ratingProduk' => $ratingProduk,
            'ratingPetani' => [],
        ] + $pencarian->opsi());
    }

    public function surplus(Request $request, PencarianProduk $pencarian): View|JsonResponse
    {
        $f = $pencarian->dariRequest($request, ['mepet', 'diskon_terbesar', 'harga_terendah'], 'mepet');

        $produk = $pencarian
            ->terapkan(Produk::diEtalase()->surplus()->with('petani.kabupatenKota', 'kategori'), $f)
            ->when($f['alasan'], fn($q, $alasan) => $q->where('alasan_surplus', $alasan))
            ->when($f['urut'] === 'mepet', fn($q) => $q->orderBy('batas_segar'))
            ->when($f['urut'] === 'diskon_terbesar', fn($q) => $q->orderByRaw('(harga_normal - harga) / harga_normal desc'))
            ->when($f['urut'] === 'harga_terendah', fn($q) => $q->orderBy('harga'))
            ->orderBy('id')
            ->paginate(self::PER_MUATAN)
            ->withQueryString();

        $ratingProduk = $this->ratingProduk($produk);

        if ($request->ajax()) {
            return $this->muatanKartu($produk, false, $ratingProduk);
        }

        return view('katalog::publik.pojok-surplus', [
            'produk' => $produk,
            'f' => $f,
            'ratingProduk' => $ratingProduk,
            'ratingPetani' => [],
        ] + $pencarian->opsi());
    }

    /** @return array<int, array{rata_rating: float, jumlah_ulasan: int}> */
    private function ratingProduk(LengthAwarePaginator $produk): array
    {
        $produkIds = collect($produk->items())
            ->pluck('id')
            ->filter()
            ->unique()
            ->values()
            ->all();

        return $this->reputasi->ringkasanBanyakProduk($produkIds);
    }

    /** Muatan untuk scroll tanpa batas: potongan HTML kartu + alamat muatan berikutnya. */
    private function muatanKartu(LengthAwarePaginator $produk, bool $denganStok, array $ratingProduk = []): JsonResponse
    {
        return response()->json([
            'html' => view('katalog::publik._daftar-kartu', [
                'produk' => $produk,
                'denganStok' => $denganStok,
                'ratingProduk' => $ratingProduk,
            ])->render(),
            'berikutnya' => $produk->nextPageUrl(),
        ]);
    }
}
