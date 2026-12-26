<?php

namespace App\Modules\Katalog\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Katalog\Contracts\ReputasiPetaniProvider;
use App\Modules\Katalog\Models\Produk;
use Illuminate\View\View;

class BerandaController extends Controller
{
    public function index(ReputasiPetaniProvider $reputasiProvider): View
    {
        $surplus = Produk::diEtalase()->surplus()
            ->with('petani.kabupatenKota')
            ->orderBy('batas_segar')
            ->limit(5)
            ->get();

        $terbaru = Produk::diEtalase()->where('is_surplus', false)
            ->with('petani.kabupatenKota')
            ->latest()
            ->limit(10)
            ->get();

        $produkIds = $surplus->pluck('id')
            ->merge($terbaru->pluck('id'))
            ->unique()
            ->values()
            ->all();

        $ratingProduk = $reputasiProvider->ringkasanBanyakProduk($produkIds);

        return view('katalog::publik.beranda', compact('surplus', 'terbaru', 'ratingProduk'));
    }
}
