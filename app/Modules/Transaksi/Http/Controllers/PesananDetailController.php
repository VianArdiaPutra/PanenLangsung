<?php

namespace App\Modules\Transaksi\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Transaksi\Models\Pesanan;
use App\Modules\Transaksi\Services\PembersihPesananKedaluwarsa;
use App\Modules\Transaksi\Services\PesananService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Modules\Transaksi\Contracts\UlasanPesananProvider;

class PesananDetailController extends Controller
{
    public function show(
        Request $request,
        Pesanan $pesanan,
        PembersihPesananKedaluwarsa $pembersih,
        UlasanPesananProvider $ulasanProvider,
    ): View {
        $user = $request->user();
        $adalahPembeli = $pesanan->pembeli_id === $user->id;
        $adalahPetani = $pesanan->petani_id === $user->id;

        abort_unless($adalahPembeli || $adalahPetani, 404);

        $pembersih->bersihkanSatu($pesanan);
        $pesanan->refresh()->load(['pembeli.kabupatenKota.provinsi', 'petani.kabupatenKota.provinsi']);

        $riwayatPembeli = null;
        if ($adalahPetani) {
            $riwayatPembeli = [
                'selesai' => Pesanan::where('pembeli_id', $pesanan->pembeli_id)
                    ->where('status', 'selesai')
                    ->count(),
                'batal' => Pesanan::where('pembeli_id', $pesanan->pembeli_id)
                    ->where('status', 'dibatalkan')
                    ->where('dampak_batal_ke', 'pembeli')
                    ->count(),
            ];
        }

        return view('transaksi::detail', [
            'pesanan' => $pesanan,
            'peranDiPesanan' => $adalahPetani ? 'petani' : 'pembeli',
            'riwayatPembeli' => $riwayatPembeli,
            'ulasan' => $ulasanProvider->untukPesanan($pesanan->id),
        ]);
    }

    public function terima(Request $request, Pesanan $pesanan, PesananService $service): RedirectResponse
    {
        $service->terima($pesanan, $request->user());

        return redirect()->route('pesanan.show', $pesanan)
            ->with('status', 'Pesanan diterima. Stok telah dicadangkan dan kontak pembeli kini terbuka.');
    }

    public function tolak(Request $request, Pesanan $pesanan, PesananService $service): RedirectResponse
    {
        $data = $request->validate([
            'alasan' => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'alasan.required' => 'Alasan penolakan wajib diisi.',
            'alasan.min' => 'Alasan penolakan minimal :min karakter.',
        ]);

        $service->tolak($pesanan, $request->user(), $data['alasan']);

        return redirect()->route('pesanan.show', $pesanan)
            ->with('status', 'Pesanan telah ditolak.');
    }

    public function kirim(Request $request, Pesanan $pesanan, PesananService $service): RedirectResponse
    {
        $perkiraanTiba = null;

        if ($pesanan->snap_metode === 'diantar_penjual') {
            $data = $request->validate([
                'perkiraan_tiba' => ['required', 'date'],
            ], [
                'perkiraan_tiba.required' => 'Perkiraan tiba wajib diisi untuk pesanan yang diantar.',
                'perkiraan_tiba.date' => 'Format perkiraan tiba tidak valid.',
            ]);

            $perkiraanTiba = Carbon::parse($data['perkiraan_tiba']);
        }

        $hasil = $service->tandaiDikirimAtauSiap($pesanan, $request->user(), $perkiraanTiba);

        $pesan = $hasil->snap_metode === 'ambil_sendiri'
            ? 'Pesanan ditandai siap diambil oleh pembeli.'
            : 'Pesanan ditandai sedang dikirim.';

        return redirect()->route('pesanan.show', $pesanan)->with('status', $pesan);
    }

    public function perpanjang(Request $request, Pesanan $pesanan, PesananService $service): RedirectResponse
    {
        $data = $request->validate([
            'perkiraan_tiba' => ['required', 'date'],
        ], [
            'perkiraan_tiba.required' => 'Perkiraan tiba baru wajib diisi.',
            'perkiraan_tiba.date' => 'Format perkiraan tiba tidak valid.',
        ]);

        $service->perpanjangPerkiraanTiba($pesanan, $request->user(), Carbon::parse($data['perkiraan_tiba']));

        return redirect()->route('pesanan.show', $pesanan)
            ->with('status', 'Perkiraan tiba berhasil diperpanjang.');
    }

    public function selesai(Request $request, Pesanan $pesanan, PesananService $service): RedirectResponse
    {
        $hasil = $service->selesaikan($pesanan, $request->user());

        $pesan = $hasil->status === 'menunggu_konfirmasi'
            ? 'Pesanan ditandai selesai dari sisi petani. Menunggu konfirmasi pembeli (otomatis selesai dalam ' . config('platform.tenggat.konfirmasi_selesai_jam') . ' jam).'
            : 'Pesanan telah selesai. Terima kasih telah bertransaksi.';

        return redirect()->route('pesanan.show', $pesanan)->with('status', $pesan);
    }

    public function batalkan(Request $request, Pesanan $pesanan, PesananService $service): RedirectResponse
    {
        $data = $request->validate([
            'alasan' => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'alasan.required' => 'Alasan pembatalan wajib diisi.',
            'alasan.min' => 'Alasan pembatalan minimal :min karakter.',
        ]);

        $service->batalkan($pesanan, $request->user(), $data['alasan']);

        return redirect()->route('pesanan.show', $pesanan)
            ->with('status', 'Pesanan telah dibatalkan.');
    }
}
