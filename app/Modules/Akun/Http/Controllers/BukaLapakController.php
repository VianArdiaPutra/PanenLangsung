<?php

namespace App\Modules\Akun\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Akun\Http\Requests\BukaLapakRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

class BukaLapakController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        if ($sudahPetani = $this->gerbang($request)) {
            return $sudahPetani;
        }

        return view('akun::buka-lapak', [
            'user' => $request->user()->load('kabupatenKota.provinsi'),
        ]);
    }

    public function store(BukaLapakRequest $request): RedirectResponse
    {
        if ($sudahPetani = $this->gerbang($request)) {
            return $sudahPetani;
        }

        $data = $request->validated();
        $user = $request->user();

        // Peran diubah lewat penugasan eksplisit, bukan dari input form.
        $user->nama_toko = $data['nama_toko'];
        $user->bio = $data['bio'] ?? null;
        $user->alamat_lengkap = $data['alamat_lengkap'];
        $user->tautan_maps = $data['tautan_maps'] ?? null;
        $user->peran = 'petani';
        $user->save();

        return redirect($this->tujuanLapak())
            ->with('status', 'Lapak Anda telah aktif. Menu Produk Saya dan Pesanan Masuk kini tersedia, dan Belanjaan Saya tetap bisa dipakai.');
    }

    /** Petani diarahkan ke lapaknya. Selain konsumen ditolak (403). */
    private function gerbang(Request $request): ?RedirectResponse
    {
        $user = $request->user();

        if ($user->adalah('petani')) {
            return redirect($this->tujuanLapak())->with('status', 'Lapak Anda sudah aktif.');
        }

        abort_unless($user->adalah('konsumen'), 403, 'Fitur ini hanya untuk akun Individu.');

        return null;
    }

    /** Halaman produk petani belum dibuat sampai Paket 3, sementara diarahkan ke dashboard. */
    private function tujuanLapak(): string
    {
        return Route::has('petani.produk.index') ? route('petani.produk.index') : route('dashboard');
    }
}
