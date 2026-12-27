<?php

namespace App\Modules\Transaksi\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Transaksi\Models\NotifikasiPesanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    public function buka(Request $request, NotifikasiPesanan $notifikasi): RedirectResponse
    {
        abort_unless($notifikasi->user_id === $request->user()->id, 404);

        if (! $notifikasi->dibaca_at) {
            $notifikasi->update(['dibaca_at' => now()]);
        }

        $notifikasi->load('pesanan');

        if ($notifikasi->pesanan) {
            return redirect()->route('pesanan.show', $notifikasi->pesanan);
        }

        return redirect()->route('pembeli.pesanan.index');
    }

    public function bacaSemua(Request $request): RedirectResponse
    {
        NotifikasiPesanan::where('user_id', $request->user()->id)
            ->whereNull('dibaca_at')
            ->update(['dibaca_at' => now()]);

        return back();
    }
}
