<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Contracts\KatalogAdminProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ModerasiProdukController extends Controller
{
    public function __construct(
        private readonly KatalogAdminProvider $katalog,
    ) {}

    public function index(Request $request): View
    {
        $tab = in_array($request->query('tab'), ['tayang', 'surplus', 'diturunkan', 'nonaktif'], true)
            ? (string) $request->query('tab')
            : 'semua';

        $kategoriId = $request->integer('kategori') ?: null;
        $cari = trim((string) $request->query('q', ''));

        $hasil = $this->katalog->daftar($tab, $kategoriId, $cari, 15);

        return view('admin::produk.index', [
            'daftarProduk' => $hasil['paginator'],
            'hitung' => $hasil['hitung'],
            'kategori' => $this->katalog->daftarKategori(),
            'tab' => $tab,
            'kategoriId' => $kategoriId,
            'cari' => $cari,
        ]);
    }

    public function turunkan(Request $request, int $produkId): RedirectResponse
    {
        $data = $request->validate([
            'alasan_moderasi' => ['required', 'string', 'min:5', 'max:255'],
        ], [
            'required' => 'Alasan pembekuan produk wajib diisi.',
            'min' => 'Alasan minimal :min karakter agar jelas bagi petani.',
            'max' => 'Alasan maksimal :max karakter.',
        ]);

        $hasil = $this->katalog->turunkan($produkId, $data['alasan_moderasi']);

        if (! $hasil['ok']) {
            return back()->withErrors(['produk' => $hasil['pesan']]);
        }

        return back()->with('status', $hasil['pesan']);
    }

    public function pulihkan(int $produkId): RedirectResponse
    {
        $hasil = $this->katalog->pulihkan($produkId);

        if (! $hasil['ok']) {
            return back()->withErrors(['produk' => $hasil['pesan']]);
        }

        return back()->with('status', $hasil['pesan']);
    }
}
