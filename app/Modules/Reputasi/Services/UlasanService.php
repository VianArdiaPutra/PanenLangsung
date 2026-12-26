<?php

namespace App\Modules\Reputasi\Services;

use App\Modules\Akun\Models\User;
use App\Modules\Reputasi\Contracts\PesananUlasanProvider;
use App\Modules\Reputasi\Models\Ulasan;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\UniqueConstraintViolationException;

class UlasanService
{
    public function __construct(
        private readonly PesananUlasanProvider $pesananProvider,
    ) {}

    public function kirim(string $kodePesanan, User $pembeli, int $rating, ?string $komentar): Ulasan
    {
        $pesanan = $this->pesananProvider->untukDiulas($kodePesanan);

        abort_unless($pesanan && $pesanan['pembeli_id'] === $pembeli->id, 404);

        if ($pesanan['status'] !== 'selesai') {
            throw ValidationException::withMessages([
                'rating' => 'Ulasan hanya dapat dikirim untuk pesanan yang sudah selesai.',
            ]);
        }

        if (Ulasan::where('pesanan_id', $pesanan['id'])->exists()) {
            throw ValidationException::withMessages([
                'rating' => 'Anda sudah memberikan ulasan untuk pesanan ini.',
            ]);
        }

        $komentarBersih = $komentar !== null ? trim($komentar) : null;

        try {
            return Ulasan::create([
                'pesanan_id' => $pesanan['id'],
                'pembeli_id' => $pembeli->id,
                'petani_id' => $pesanan['petani_id'],
                'produk_id' => $pesanan['produk_id'],
                'rating' => $rating,
                'komentar' => $komentarBersih === '' ? null : $komentarBersih,
            ]);
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages([
                'rating' => 'Anda sudah memberikan ulasan untuk pesanan ini.',
            ]);
        }
    }
}
