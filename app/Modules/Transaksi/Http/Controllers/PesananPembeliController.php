<?php

namespace App\Modules\Transaksi\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Transaksi\Models\Pesanan;
use App\Modules\Transaksi\Services\PembersihPesananKedaluwarsa;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PesananPembeliController extends Controller
{
    public function index(Request $request, PembersihPesananKedaluwarsa $pembersih): View
    {
        $user = $request->user();
        abort_unless($user->bisaMemesan(), 403);

        $pembersih->bersihkan(pembeliId: $user->id);

        $tab = $request->string('status', 'semua')->toString();
        $tabValid = ['semua', 'diajukan', 'diterima', 'dikirim_atau_siap', 'selesai', 'batal'];
        if (! in_array($tab, $tabValid, true)) {
            $tab = 'semua';
        }

        $dasar = Pesanan::where('pembeli_id', $user->id);

        $hitung = [
            'semua' => (clone $dasar)->count(),
            'diajukan' => (clone $dasar)->where('status', 'diajukan')->count(),
            'diterima' => (clone $dasar)->where('status', 'diterima')->count(),
            'dikirim_atau_siap' => (clone $dasar)->where('status', 'dikirim_atau_siap')->count(),
            'selesai' => (clone $dasar)->where('status', 'selesai')->count(),
            'batal' => (clone $dasar)->whereIn('status', ['ditolak', 'dibatalkan'])->count(),
        ];

        $pesanan = (clone $dasar)
            ->with('petani')
            ->when($tab === 'batal', fn($q) => $q->whereIn('status', ['ditolak', 'dibatalkan']))
            ->when($tab !== 'semua' && $tab !== 'batal', fn($q) => $q->where('status', $tab))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $aktif = Pesanan::where('pembeli_id', $user->id)->aktif()->count();
        $judul = $user->adalah('petani') ? 'Belanjaan Saya' : 'Pesanan Saya';

        return view('transaksi::daftar', [
            'mode' => 'pembeli',
            'judul' => $judul,
            'subjudul' => "Pantau pesanan yang Anda buat. Kuota aktif terpakai: {$aktif} dari {$user->kuotaPesananAktif()}.",
            'routeDaftar' => 'pembeli.pesanan.index',
            'tabAktif' => $tab,
            'hitung' => $hitung,
            'pesanan' => $pesanan,
        ]);
    }
}
