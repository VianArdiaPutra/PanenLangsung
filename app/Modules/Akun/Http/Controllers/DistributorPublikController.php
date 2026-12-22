<?php

namespace App\Modules\Akun\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Akun\Contracts\DaftarKategoriProvider;
use App\Modules\Akun\Models\User;
use App\Modules\Akun\Services\PencarianDistributor;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DistributorPublikController extends Controller
{
    public function index(Request $request, PencarianDistributor $pencarian): View
    {
        $f = $pencarian->dariRequest($request);
        $opsi = $pencarian->opsi();

        $distributor = $pencarian
            ->terapkan(
                User::where('peran', 'distributor')->where('aktif', true)->with('kabupatenKota.provinsi'),
                $f,
            )
            ->orderByRaw('coalesce(nama_usaha, name)')
            ->paginate(12)
            ->withQueryString();

        return view('akun::distributor.index', [
            'distributor' => $distributor,
            'f' => $f,
            'namaKategori' => $opsi['kategori'],
        ] + $opsi);
    }

    public function show(User $user, DaftarKategoriProvider $kategori): View
    {
        abort_unless($user->adalah('distributor') && $user->aktif, 404);

        $user->load('kabupatenKota.provinsi');

        return view('akun::distributor.show', [
            'distributor' => $user,
            'namaKategori' => $kategori->opsi(),
        ]);
    }
}
