<?php

namespace App\Modules\Katalog\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Katalog\Models\Produk;
use App\Modules\Katalog\Services\PencarianProduk;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EtalaseController extends Controller
{
    /** Etalase memuat semua produk (reguler dan surplus); filter Tipe Produk bisa mempersempit. */
    public function index(Request $request, PencarianProduk $pencarian): View
    {
        $f = $pencarian->dariRequest($request, ['terbaru', 'harga_terendah', 'harga_tertinggi'], 'terbaru');

        $produk = $pencarian
            ->terapkan(Produk::diEtalase()->with('petani.kabupatenKota', 'kategori'), $f)
            ->when($f['tipe'] === 'reguler', fn($q) => $q->where('is_surplus', false))
            ->when($f['tipe'] === 'surplus', fn($q) => $q->where('is_surplus', true))
            ->when($f['urut'] === 'terbaru', fn($q) => $q->latest())
            ->when($f['urut'] === 'harga_terendah', fn($q) => $q->orderBy('harga'))
            ->when($f['urut'] === 'harga_tertinggi', fn($q) => $q->orderByDesc('harga'))
            ->paginate(12)
            ->withQueryString();

        return view('katalog::publik.etalase', ['produk' => $produk, 'f' => $f] + $pencarian->opsi());
    }

    public function surplus(Request $request, PencarianProduk $pencarian): View
    {
        $f = $pencarian->dariRequest($request, ['mepet', 'diskon_terbesar', 'harga_terendah'], 'mepet');

        $produk = $pencarian
            ->terapkan(Produk::diEtalase()->surplus()->with('petani.kabupatenKota'), $f)
            ->when($f['alasan'], fn($q, $alasan) => $q->where('alasan_surplus', $alasan))
            ->when($f['urut'] === 'mepet', fn($q) => $q->orderBy('batas_segar'))
            ->when($f['urut'] === 'diskon_terbesar', fn($q) => $q->orderByRaw('(harga_normal - harga) / harga_normal desc'))
            ->when($f['urut'] === 'harga_terendah', fn($q) => $q->orderBy('harga'))
            ->paginate(12)
            ->withQueryString();

        return view('katalog::publik.pojok-surplus', ['produk' => $produk, 'f' => $f] + $pencarian->opsi());
    }
}
