<?php

namespace App\Modules\Transaksi\Services;

use App\Modules\Akun\Models\User;
use App\Modules\Transaksi\Models\Pesanan;

/**
 * Mengumpulkan notifikasi pesanan penting untuk ikon lonceng di header publik
 * tanpa membuat tabel baru dan tetap menjaga batas modul Transaksi.
 */
class NotifikasiPesananService
{
    public function __construct(
        private PembersihPesananKedaluwarsa $pembersih,
    ) {}

    /**
     * @return array{jumlah: int, daftar: array<int, array{judul: string, keterangan: string, waktu: string, url: string, penting: bool}>}
     */
    public function untuk(User $user): array
    {
        if (! $user->bisaMemesan()) {
            return ['jumlah' => 0, 'daftar' => []];
        }

        // Bersihkan kedaluwarsa on-demand agar hitungan lonceng selalu akurat.
        $this->pembersih->bersihkan(pembeliId: $user->id);
        if ($user->adalah('petani')) {
            $this->pembersih->bersihkan(petaniId: $user->id);
        }

        $items = collect();

        // 1. Notifikasi sebagai Petani (Pesanan Masuk).
        if ($user->adalah('petani')) {
            $masuk = Pesanan::where('petani_id', $user->id)
                ->where(function ($q) {
                    $q->whereIn('status', ['diajukan', 'diterima', 'dikirim_atau_siap'])
                        ->orWhere(function ($q2) {
                            $q2->where('status', 'dibatalkan')
                                ->where('updated_at', '>=', now()->subDays(3));
                        });
                })
                ->with('pembeli')
                ->latest('updated_at')
                ->limit(6)
                ->get();

            foreach ($masuk as $p) {
                $namaPembeli = $p->pembeli?->namaPublik() ?? 'Pembeli';

                $info = match (true) {
                    $p->status === 'diajukan' => [
                        'judul' => 'Pesanan masuk menunggu konfirmasi',
                        'keterangan' => "{$p->snap_nama} ({$p->jumlah} {$p->snap_satuan}) dari {$namaPembeli}",
                        'penting' => true,
                    ],
                    $p->status === 'diterima' => [
                        'judul' => 'Pesanan siap diproses',
                        'keterangan' => "{$p->snap_nama} untuk {$namaPembeli} perlu dikirim / disiapkan",
                        'penting' => true,
                    ],
                    $p->bisaDibatalkanAmbilSendiri() => [
                        'judul' => 'Ambil sendiri lewat 24 jam',
                        'keterangan' => "{$p->snap_nama} belum diambil oleh {$namaPembeli}",
                        'penting' => true,
                    ],
                    $p->status === 'dibatalkan' => [
                        'judul' => 'Pesanan dibatalkan',
                        'keterangan' => "{$p->snap_nama} dari {$namaPembeli}",
                        'penting' => false,
                    ],
                    default => null,
                };

                if ($info) {
                    $items->push($info + [
                        'urut' => $p->updated_at->timestamp,
                        'waktu' => $p->updated_at->diffForHumans(),
                        'url' => route('pesanan.show', $p),
                    ]);
                }
            }
        }

        // 2. Notifikasi sebagai Pembeli (Konsumen, Mitra Grosir, atau Petani yang berbelanja).
        $belanja = Pesanan::where('pembeli_id', $user->id)
            ->where(function ($q) {
                $q->whereIn('status', ['diterima', 'dikirim_atau_siap'])
                    ->orWhere(function ($q2) {
                        $q2->whereIn('status', ['ditolak', 'dibatalkan'])
                            ->where('updated_at', '>=', now()->subDays(3));
                    });
            })
            ->with('petani')
            ->latest('updated_at')
            ->limit(6)
            ->get();

        foreach ($belanja as $p) {
            $namaPetani = $p->petani?->namaPublik() ?? 'Petani';

            $info = match ($p->status) {
                'diterima' => [
                    'judul' => 'Pesanan diterima petani',
                    'keterangan' => "{$p->snap_nama} dari {$namaPetani} · kontak kini terbuka",
                    'penting' => true,
                ],
                'dikirim_atau_siap' => [
                    'judul' => $p->snap_metode === 'ambil_sendiri'
                        ? 'Pesanan siap diambil'
                        : 'Pesanan sedang dikirim',
                    'keterangan' => "{$p->snap_nama} dari {$namaPetani}",
                    'penting' => true,
                ],
                'ditolak' => [
                    'judul' => 'Pesanan ditolak petani',
                    'keterangan' => "{$p->snap_nama} dari {$namaPetani}",
                    'penting' => false,
                ],
                'dibatalkan' => [
                    'judul' => 'Pesanan dibatalkan',
                    'keterangan' => "{$p->snap_nama} dari {$namaPetani}",
                    'penting' => false,
                ],
                default => null,
            };

            if ($info) {
                $items->push($info + [
                    'urut' => $p->updated_at->timestamp,
                    'waktu' => $p->updated_at->diffForHumans(),
                    'url' => route('pesanan.show', $p),
                ]);
            }
        }

        $terurut = $items->sortByDesc('urut')->take(8)->values();

        return [
            'jumlah' => $terurut->where('penting', true)->count(),
            'daftar' => $terurut->map(fn($x) => [
                'judul' => $x['judul'],
                'keterangan' => $x['keterangan'],
                'waktu' => $x['waktu'],
                'url' => $x['url'],
                'penting' => $x['penting'],
            ])->all(),
        ];
    }
}
