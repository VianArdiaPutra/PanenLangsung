<?php

namespace App\Modules\Transaksi\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Transaksi\Http\Requests\BuatPesananRequest;
use App\Modules\Transaksi\Services\PesananService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Route;

class CheckoutController extends Controller
{
    public function store(BuatPesananRequest $request, PesananService $service): RedirectResponse
    {
        $pesanan = $service->buat(
            $request->user(),
            $request->integer('produk_id'),
            $request->integer('jumlah'),
            $request->validated('catatan_pembeli'),
            $request->validated('metode'),
        );

        $tujuan = Route::has('pesanan.show')
            ? route('pesanan.show', $pesanan)
            : route('produk.show', $pesanan->produk_id);

        return redirect($tujuan)->with('pesanan_berhasil', [
            'nama' => $pesanan->snap_nama,
            'jumlah' => $pesanan->jumlah,
            'satuan' => $pesanan->snap_satuan,
            'total_harga' => $pesanan->total_harga,
        ]);
    }
}
