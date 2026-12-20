<?php

namespace App\Modules\Katalog\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Akun\Models\User;
use App\Modules\Katalog\Models\Produk;
use Illuminate\View\View;

class PetaniPublikController extends Controller
{
    public function show(User $user): View
    {
        abort_unless($user->adalah('petani') && $user->aktif, 404);

        $user->load('kabupatenKota.provinsi');

        $produk = Produk::diEtalase()
            ->where('petani_id', $user->id)
            ->with('petani.kabupatenKota')
            ->latest()
            ->paginate(12);

        return view('katalog::publik.petani', ['petani' => $user, 'produk' => $produk]);
    }
}
