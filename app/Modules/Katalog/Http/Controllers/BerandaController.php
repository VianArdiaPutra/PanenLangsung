<?php

namespace App\Modules\Katalog\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Katalog\Models\Produk;
use Illuminate\View\View;

class BerandaController extends Controller
{
    public function index(): View
    {
        $surplus = Produk::diEtalase()->surplus()
            ->with('petani.kabupatenKota')
            ->orderBy('batas_segar')
            ->limit(6)
            ->get();

        $terbaru = Produk::diEtalase()->where('is_surplus', false)
            ->with('petani.kabupatenKota')
            ->latest()
            ->limit(8)
            ->get();

        return view('katalog::publik.beranda', compact('surplus', 'terbaru'));
    }
}
