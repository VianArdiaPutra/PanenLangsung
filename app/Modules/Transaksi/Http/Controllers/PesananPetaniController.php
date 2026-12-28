<?php

namespace App\Modules\Transaksi\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Transaksi\Models\Pesanan;
use App\Modules\Transaksi\Services\PembersihPesananKedaluwarsa;
use App\Support\PengelompokWaktu;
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

        $cari = trim($request->string('q')->toString());
        $metode = in_array($request->string('metode')->toString(), ['ambil_sendiri', 'diantar_penjual'], true)
            ? $request->string('metode')->toString()
            : '';
        $waktu = PengelompokWaktu::normalisasiRentang($request->string('waktu')->toString());
        $batas = max(30, $request->integer('batas', 30));

        $dasar = Pesanan::where('petani_id', $user->id)
            ->when($cari !== '', function ($q) use ($cari) {
                $pola = '%' . addcslashes($cari, '%_\\') . '%';

                $q->where(function ($w) use ($pola) {
                    $w->where('kode', 'like', $pola)
                        ->orWhere('snap_nama', 'like', $pola)
                        ->orWhereHas('pembeli', function ($u) use ($pola) {
                            $u->where('name', 'like', $pola)
                                ->orWhere('nama_toko', 'like', $pola)
                                ->orWhere('nama_usaha', 'like', $pola);
                        });
                });
            })
            ->when($metode !== '', fn($q) => $q->where('snap_metode', $metode));

        PengelompokWaktu::terapkanFilter($dasar, $waktu);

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

        $queryDaftar = (clone $dasar)
            ->with('pembeli')
            ->when($tab === 'batal', fn($q) => $q->whereIn('status', ['ditolak', 'dibatalkan']))
            ->when($tab !== 'semua' && $tab !== 'batal', fn($q) => $q->where('status', $tab))
            ->latest();

        $totalTab = $hitung[$tab];
        $hasil = $queryDaftar->take($batas + 1)->get();
        $adaLagi = $hasil->count() > $batas;
        $daftarPesanan = $adaLagi ? $hasil->take($batas) : $hasil;

        $kelompokPesanan = PengelompokWaktu::kelompokkan(
            $daftarPesanan,
            fn(Pesanan $p) => $p->created_at,
        );

        return view('transaksi::daftar', [
            'mode' => 'petani',
            'judul' => 'Pesanan Masuk',
            'subjudul' => 'Konfirmasi dan kelola pesanan yang masuk ke lapak Anda.',
            'routeDaftar' => 'petani.pesanan.index',
            'tabAktif' => $tab,
            'cari' => $cari,
            'metode' => $metode,
            'waktu' => $waktu,
            'batas' => $batas,
            'adaLagi' => $adaLagi,
            'jumlahTampil' => $daftarPesanan->count(),
            'totalTab' => $totalTab,
            'hitung' => $hitung,
            'kelompokPesanan' => $kelompokPesanan,
        ]);
    }
}
