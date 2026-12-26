<?php

namespace App\Modules\Katalog\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Akun\Models\User;
use App\Modules\Katalog\Contracts\ReputasiPetaniProvider;
use App\Modules\Katalog\Models\Produk;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PetaniPublikController extends Controller
{
    public function show(User $user, ReputasiPetaniProvider $reputasiProvider): View
    {
        abort_unless($user->adalah('petani') && $user->aktif, 404);

        $user->load('kabupatenKota.provinsi');

        $produk = Produk::diEtalase()
            ->where('petani_id', $user->id)
            ->with('petani.kabupatenKota')
            ->latest()
            ->paginate(12);

        $ratingProduk = $reputasiProvider->ringkasanBanyakProduk(
            $produk->getCollection()->pluck('id')->all(),
        );

        return view('katalog::publik.petani', [
            'petani' => $user,
            'produk' => $produk,
            'reputasi' => $reputasiProvider->ringkasanDanUlasan($user->id, 5),
            'ulasanAwal' => $reputasiProvider->ulasanPetani($user->id, null, 1, 5),
            'ratingProduk' => $ratingProduk,
        ]);
    }

    public function ulasan(Request $request, User $user, ReputasiPetaniProvider $reputasiProvider): JsonResponse
    {
        abort_unless($user->adalah('petani') && $user->aktif, 404);

        $rating = $request->filled('rating') ? (int) $request->query('rating') : null;
        if ($rating !== null && ($rating < 1 || $rating > 5)) {
            $rating = null;
        }

        $halaman = max(1, (int) $request->query('page', 1));
        $perHalaman = max(1, min(10, (int) $request->query('per_page', 5)));

        $hasil = $reputasiProvider->ulasanPetani($user->id, $rating, $halaman, $perHalaman);

        return response()->json([
            'html' => view('katalog::publik._daftar-ulasan', ['ulasan' => $hasil['items']])->render(),
            'total' => $hasil['total'],
            'ada_lagi' => $hasil['ada_lagi'],
            'halaman_berikutnya' => $hasil['halaman_berikutnya'],
        ]);
    }
}
