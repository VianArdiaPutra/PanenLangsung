<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Contracts\ReputasiAdminProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ModerasiUlasanController extends Controller
{
    public function __construct(
        private readonly ReputasiAdminProvider $reputasi,
    ) {}

    public function index(Request $request): View
    {
        $status = in_array($request->query('status'), ['tampil', 'disembunyikan'], true)
            ? (string) $request->query('status')
            : 'semua';

        $rating = $request->filled('rating') ? (int) $request->query('rating') : null;
        if ($rating !== null && ($rating < 1 || $rating > 5)) {
            $rating = null;
        }

        $cari = trim((string) $request->query('q', ''));

        $hasil = $this->reputasi->daftar($status, $rating, $cari, 15);

        return view('admin::ulasan.index', [
            'daftarUlasan' => $hasil['paginator'],
            'hitung' => $hasil['hitung'],
            'status' => $status,
            'rating' => $rating,
            'cari' => $cari,
        ]);
    }

    public function sembunyikan(Request $request, int $ulasanId): RedirectResponse
    {
        $data = $request->validate([
            'alasan_moderasi' => ['required', 'string', 'min:5', 'max:255'],
        ], [
            'required' => 'Alasan menyembunyikan ulasan wajib diisi.',
            'min' => 'Alasan minimal :min karakter.',
            'max' => 'Alasan maksimal :max karakter.',
        ]);

        $hasil = $this->reputasi->sembunyikan($ulasanId, $data['alasan_moderasi']);

        if (! $hasil['ok']) {
            return back()->withErrors(['ulasan' => $hasil['pesan']]);
        }

        return back()->with('status', $hasil['pesan']);
    }

    public function tampilkan(int $ulasanId): RedirectResponse
    {
        $hasil = $this->reputasi->tampilkan($ulasanId);

        if (! $hasil['ok']) {
            return back()->withErrors(['ulasan' => $hasil['pesan']]);
        }

        return back()->with('status', $hasil['pesan']);
    }
}
