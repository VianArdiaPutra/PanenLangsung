<?php

namespace App\Modules\Transaksi\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Transaksi\Contracts\UlasanPesananProvider;
use App\Modules\Transaksi\Models\Pesanan;
use App\Modules\Transaksi\Services\PembersihPesananKedaluwarsa;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PesananPembeliController extends Controller
{
    public function index(
        Request $request,
        PembersihPesananKedaluwarsa $pembersih,
        UlasanPesananProvider $ulasanProvider,
    ): View {
        $user = $request->user();
        abort_unless($user->bisaMemesan(), 403);

        $pembersih->bersihkan(pembeliId: $user->id);

        $tab = $request->string('status', 'semua')->toString();
        $tabValid = ['semua', 'diajukan', 'diterima', 'dikirim_atau_siap', 'menunggu_konfirmasi', 'selesai', 'batal'];
        if (! in_array($tab, $tabValid, true)) {
            $tab = 'semua';
        }

        $dasar = Pesanan::where('pembeli_id', $user->id);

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
            ->with('petani')
            ->when($tab === 'batal', fn($q) => $q->whereIn('status', ['ditolak', 'dibatalkan']))
            ->when($tab !== 'semua' && $tab !== 'batal', fn($q) => $q->where('status', $tab))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $pesananSelesaiIds = $pesanan->getCollection()
            ->where('status', 'selesai')
            ->pluck('id')
            ->all();

        $sudahDiulas = $ulasanProvider->pesananSudahDiulas($pesananSelesaiIds);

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
            'sudahDiulas' => $sudahDiulas,
        ]);
    }
}
