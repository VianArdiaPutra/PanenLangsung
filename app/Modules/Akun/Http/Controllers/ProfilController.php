<?php

namespace App\Modules\Akun\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Akun\Contracts\DaftarKategoriProvider;
use App\Modules\Akun\Http\Requests\ProfilRequest;
use App\Modules\Akun\Models\Provinsi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function edit(Request $request, DaftarKategoriProvider $kategori): View
    {
        $user = $request->user()->load('kabupatenKota');

        return view('akun::profil', [
            'user' => $user,
            'provinsi' => Provinsi::orderBy('nama')->pluck('nama', 'id')->all(),
            'provinsiId' => $user->kabupatenKota?->provinsi_id,
            'kategori' => $user->adalah('distributor') ? $kategori->opsi() : [],
        ]);
    }

    public function update(ProfilRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['provinsi_id']); // hanya untuk dropdown berantai, tidak disimpan

        // Aturan validasi sudah membatasi kolom sesuai peran. Peran, email, dan status aktif tidak bisa diubah dari sini.
        $request->user()->fill($data)->save();

        return redirect()->route('profile.edit')->with('status', 'Profil berhasil diperbarui.');
    }
}
