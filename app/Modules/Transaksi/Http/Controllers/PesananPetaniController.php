<?php

namespace App\Modules\Transaksi\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Transaksi\Models\Pesanan;
use App\Modules\Transaksi\Services\PembersihPesananKedaluwarsa;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PesananPetaniController extends Controller
{
    public function index(Request $request, PembersihPesananKedaluwarsa $pembersih): View
    {
        $user = $request->user();
        abort_unless($user->adalah('petani'), 403);

        $pembersih->bersihkan(petaniId: $user->id);

        $tab = $request->string('status', 'semua')->toString();
        $tabValid = ['semua', 'diajukan', 'diterima', 'dikirim_atau_siap', 'menunggu_konfirmasi', 'selesai', 'batal'];
        if (! in_array($tab, $tabValid, true)) {
            $tab = 'semua';
        }

        $dasar = Pesanan::where('petani_id', $user->id);

        $perStatus = (clone $dasar)
            ->selectRaw('status, COUNT(*) as jumlah')
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        $hitung = [
            'semua' => (int) $perStatus->sum(),
            'diajukan' => (int) ($perStatus['diajukan'] ?? 0),
            'diterima' => (int) ($perStatus['diterima'] ?? 0),
            'dikirim_atau_siap' => (int) ($perStatus['dikirim_atau_siap'] ?? 0),
            'menunggu_konfirmasi' => (int) ($perStatus['menunggu_konfirmasi'] ?? 0),
            'selesai' => (int) ($perStatus['selesai'] ?? 0),
            'batal' => (int) (($perStatus['ditolak'] ?? 0) + ($perStatus['dibatalkan'] ?? 0)),
        ];

        $pesanan = (clone $dasar)
            ->with('pembeli')
            ->when($tab === 'batal', fn($q) => $q->whereIn('status', ['ditolak', 'dibatalkan']))
            ->when($tab !== 'semua' && $tab !== 'batal', fn($q) => $q->where('status', $tab))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('transaksi::daftar', [
            'mode' => 'petani',
            'judul' => 'Pesanan Masuk',
            'subjudul' => 'Konfirmasi dan kelola pesanan yang masuk ke lapak Anda.',
            'routeDaftar' => 'petani.pesanan.index',
            'tabAktif' => $tab,
            'hitung' => $hitung,
            'pesanan' => $pesanan,
        ]);
    }
}
