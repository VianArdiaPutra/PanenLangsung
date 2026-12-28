<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Contracts\AkunAdminProvider;
use App\Modules\Admin\Contracts\KatalogAdminProvider;
use App\Modules\Admin\Contracts\ReputasiAdminProvider;
use App\Modules\Admin\Contracts\TransaksiAdminProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ManajemenAkunController extends Controller
{
    public function __construct(
        private readonly AkunAdminProvider $akun,
        private readonly KatalogAdminProvider $katalog,
        private readonly TransaksiAdminProvider $transaksi,
        private readonly ReputasiAdminProvider $reputasi,
    ) {}

    public function index(Request $request): View
    {
        $peran = in_array($request->query('peran'), ['konsumen', 'petani', 'distributor', 'admin'], true)
            ? (string) $request->query('peran')
            : null;

        $status = in_array($request->query('status'), ['aktif', 'nonaktif'], true)
            ? (string) $request->query('status')
            : null;

        $cari = trim((string)$request->query('q', ''));

        $hasil = $this->akun->daftar($peran, $status, $cari, 15);

        return view('admin::akun.index', [
            'daftarAkun' => $hasil['paginator'],
            'hitung' => $hasil['hitung'],
            'peran' => $peran ?? 'semua',
            'status' => $status ?? '',
            'cari' => $cari,
        ]);
    }

    public function show(int $userId): View
    {
        $profil = $this->akun->detail($userId);
        abort_unless($profil !== null, 404);

        $adalahAdmin = $profil['peran'] === 'admin';

        return view('admin::akun.show', [
            'profil' => $profil,
            'ringkasanTransaksi' => $adalahAdmin ? null : $this->transaksi->ringkasanAkun($userId),
            'ringkasanProduk' => $profil['peran'] === 'petani' ? $this->katalog->ringkasanAkun($userId) : null,
            'ringkasanReputasi' => $adalahAdmin ? null : $this->reputasi->ringkasanAkun($userId),
            'riwayat' => $adalahAdmin ? null : $this->transaksi->riwayatAkun($userId, 15),
        ]);
    }

    public function ubahStatus(Request $request, int $userId): RedirectResponse
    {
        $data = $request->validate([
            'aktif' => ['required', 'boolean'],
        ]);

        $hasil = $this->akun->ubahStatusAktif($userId, (int) $request->user()->id, (bool)$data['aktif']);

        if (! $hasil['ok']) {
            return back()->withErrors(['akun' => $hasil['pesan']]);
        }

        return back()->with('status', $hasil['pesan']);
    }
}
