<?php

namespace App\Modules\Akun\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Akun\Http\Requests\FotoProfilRequest;
use App\Support\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;

class FotoProfilController extends Controller
{
    public function update(FotoProfilRequest $request, ImageService $gambar): RedirectResponse
    {
        try {
            $baru = $gambar->simpanAvatar($request->file('foto'));
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['foto' => $e->getMessage()]);
        }

        $user = $request->user();
        $lama = $user->foto_profil;

        $user->foto_profil = $baru;
        $user->save();

        $gambar->hapus($lama, config('platform.avatar.disk'));

        return back()->with('status', 'Foto profil diperbarui.');
    }

    public function destroy(Request $request, ImageService $gambar): RedirectResponse
    {
        $user = $request->user();

        $gambar->hapus($user->foto_profil, config('platform.avatar.disk'));
        $user->foto_profil = null;
        $user->save();

        return back()->with('status', 'Foto profil dihapus.');
    }
}
