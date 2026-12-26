<?php

namespace App\Modules\Reputasi\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Reputasi\Services\UlasanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UlasanController extends Controller
{
    public function store(Request $request, string $kode, UlasanService $service): RedirectResponse
    {
        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'komentar' => ['nullable', 'string', 'max:500'],
        ], [
            'rating.required' => 'Pilih rating bintang terlebih dahulu.',
            'rating.min' => 'Rating minimal 1 bintang.',
            'rating.max' => 'Rating maksimal 5 bintang.',
            'komentar.max' => 'Komentar maksimal :max karakter.',
        ]);

        $service->kirim($kode, $request->user(), (int) $data['rating'], $data['komentar'] ?? null);

        return redirect()->route('pesanan.show', $kode)
            ->with('status', 'Terima kasih! Ulasan Anda berhasil dikirim.');
    }
}
