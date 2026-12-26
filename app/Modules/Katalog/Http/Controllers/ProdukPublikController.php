<?php

namespace App\Modules\Katalog\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Katalog\Models\Produk;
use App\Modules\Katalog\Contracts\ReputasiPetaniProvider;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class ProdukPublikController extends Controller
{
    public function show(Request $request, Produk $produk, ReputasiPetaniProvider $reputasi): View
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

        $petaniIds = $serupa->pluck('petani_id')
            ->push($produk->petani_id)
            ->filter()
            ->unique()
            ->values()
            ->all();

        $ratingPetani = $reputasi->ringkasanBanyakPetani($petaniIds);

        return view('katalog::publik.produk', [
            'produk' => $produk,
            'mode' => $mode,
            'tayang' => $tayang,
            'serupa' => $serupa,
            'wilayah' => $produk->petani->kabupatenKota?->wilayahLengkap(),
            'ratingPetani' => $ratingPetani,
            'reputasiProduk' => $reputasi->ringkasanProduk($produk->id),
            'ulasanAwal' => $reputasi->ulasanProduk($produk->id, null, 1, 3),
        ]);
    }

    public function ulasan(Request $request, Produk $produk, ReputasiPetaniProvider $reputasi): JsonResponse
    {
        $rating = $request->filled('rating') ? (int) $request->query('rating') : null;
        if ($rating !== null && ($rating < 1 || $rating > 5)) {
            $rating = null;
        }

        $halaman = max(1, (int) $request->query('page', 1));
        $perHalaman = max(1, min(10, (int) $request->query('per_page', 3)));

        $hasil = $reputasi->ulasanProduk($produk->id, $rating, $halaman, $perHalaman);

        return response()->json([
            'html' => view('katalog::publik._daftar-ulasan', ['ulasan' => $hasil['items']])->render(),
            'total' => $hasil['total'],
            'ada_lagi' => $hasil['ada_lagi'],
            'halaman_berikutnya' => $hasil['halaman_berikutnya'],
        ]);
    }
}
