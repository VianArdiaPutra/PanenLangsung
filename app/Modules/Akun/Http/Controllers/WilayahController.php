<?php

namespace App\Modules\Akun\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Akun\Models\Provinsi;
use Illuminate\Http\JsonResponse;

class WilayahController extends Controller
{
    /** Daftar kabupaten/kota milik satu provinsi, untuk dropdown berantai. */
    public function kabupaten(Provinsi $provinsi): JsonResponse
    {
        $daftar = $provinsi->kabupatenKota()
            ->orderBy('jenis')
            ->orderBy('nama')
            ->get(['id', 'nama', 'jenis'])
            ->map(fn($k) => [
                'id' => $k->id,
                'nama' => ucfirst($k->jenis) . ' ' . $k->nama,
            ]);

        return response()->json($daftar);
    }
}
