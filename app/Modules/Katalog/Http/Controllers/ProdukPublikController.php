<?php

namespace App\Modules\Katalog\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Katalog\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProdukPublikController extends Controller
{
    public function show(Request $request, Produk $produk): View
    {
        $user = $request->user();
        $tayang = $produk->statusTayang() === 'tayang' && $produk->petani->aktif;

        // Produk yang tidak tayang hanya bisa dibuka pemiliknya dan admin.
        $boleh = $tayang || ($user && ($user->id === $produk->petani_id || $user->adalah('admin')));
        abort_unless($boleh, 404);

        // Menentukan tampilan area pemesanan.
        $mode = match (true) {
            $user === null => 'tamu',
            $user->id === $produk->petani_id => 'pemilik',
            $user->bisaMemesanDari($produk->petani_id) => 'pembeli',
            default => 'admin',
        };

        $produk->load('petani.kabupatenKota.provinsi', 'kategori');

        // Produk serupa: kategori yang sama, selain produk ini.
        $serupa = Produk::diEtalase()
            ->where('kategori_produk_id', $produk->kategori_produk_id)
            ->whereKeyNot($produk->getKey())
            ->with('petani.kabupatenKota', 'kategori')
            ->latest()
            ->limit(10)
            ->get();

        return view('katalog::publik.produk', [
            'produk' => $produk,
            'mode' => $mode,
            'tayang' => $tayang,
            'serupa' => $serupa,
            'wilayah' => $produk->petani->kabupatenKota?->wilayahLengkap(),
        ]);
    }
}
