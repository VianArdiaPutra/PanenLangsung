<?php

namespace App\Modules\Akun\Services;

use App\Modules\Admin\Contracts\AkunAdminProvider;
use App\Modules\Akun\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class AkunAdminService implements AkunAdminProvider
{
    public function ringkasan(): array
    {
        $perPeran = User::query()
            ->selectRaw('peran, COUNT(*) as jumlah')
            ->groupBy('peran')
            ->pluck('jumlah', 'peran');

        $aktif = User::where('aktif', true)->count();
        $nonaktif = User::where('aktif', false)->count();

        return [
            'total' => $aktif + $nonaktif,
            'aktif' => $aktif,
            'nonaktif' => $nonaktif,
            'per_peran' => [
                'konsumen' => (int) ($perPeran['konsumen'] ?? 0),
                'petani' => (int) ($perPeran['petani'] ?? 0),
                'distributor' => (int) ($perPeran['distributor'] ?? 0),
                'admin' => (int) ($perPeran['admin'] ?? 0),
            ],
        ];
    }

    public function daftar(?string $peran, ?string $status, string $cari, int $perHalaman = 15): array
    {
        $basis = fn(): Builder => User::query()
            ->when($status === 'aktif', fn(Builder $q) => $q->where('aktif', true))
            ->when($status === 'nonaktif', fn(Builder $q) => $q->where('aktif', false))
            ->when($cari !== '', function (Builder $q) use ($cari) {
                $pola = '%' . addcslashes($cari, '%_\\') . '%';

                $q->where(function (Builder $w) use ($pola) {
                    $w->where('name', 'like', $pola)
                        ->orWhere('email', 'like', $pola)
                        ->orWhere('nama_toko', 'like', $pola)
                        ->orWhere('nama_usaha', 'like', $pola);
                });
            });

        $hitung = [
            'semua' => $basis()->count(),
            'konsumen' => $basis()->where('peran', 'konsumen')->count(),
            'petani' => $basis()->where('peran', 'petani')->count(),
            'distributor' => $basis()->where('peran', 'distributor')->count(),
            'admin' => $basis()->where('peran', 'admin')->count(),
        ];

        $paginator = $basis()
            ->when(
                in_array($peran, ['konsumen', 'petani', 'distributor', 'admin'], true),
                fn(Builder $q) => $q->where('peran', $peran),
            )
            ->with('kabupatenKota.provinsi')
            ->latest()
            ->paginate($perHalaman)
            ->withQueryString()
            ->through(fn(User $u) => [
                'id' => $u->id,
                'name' => $u->name,
                'email' => $u->email,
                'peran' => $u->peran,
                'nama_toko' => $u->nama_toko,
                'nama_usaha' => $u->nama_usaha,
                'nama_publik' => $u->namaPublik(),
                'foto_url' => $u->fotoProfilUrl(),
                'wilayah' => $u->kabupatenKota?->wilayahLengkap(),
                'aktif' => (bool) $u->aktif,
                'bergabung' => $u->created_at?->translatedFormat('j M Y') ?? '-',
            ]);

        return [
            'hitung' => $hitung,
            'paginator' => $paginator,
        ];
    }

    public function detail(int $userId): ?array
    {
        $u = User::with('kabupatenKota.provinsi')->find($userId);

        if (! $u) {
            return null;
        }

        return [
            'id' => $u->id,
            'name' => $u->name,
            'email' => $u->email,
            'peran' => $u->peran,
            'nama_toko' => $u->nama_toko,
            'nama_usaha' => $u->nama_usaha,
            'nama_publik' => $u->namaPublik(),
            'foto_url' => $u->fotoProfilUrl(),
            'telepon' => $u->telepon,
            'wilayah' => $u->kabupatenKota?->wilayahLengkap(),
            'alamat_lengkap' => $u->alamat_lengkap,
            'tautan_maps' => $u->tautan_maps,
            'bio' => $u->bio,
            'kapasitas_min_kg' => $u->kapasitas_min_kg,
            'syarat_pasokan' => $u->syarat_pasokan,
            'aktif' => (bool) $u->aktif,
            'profil_lengkap' => $u->profilLengkap(),
            'bergabung' => $u->created_at?->translatedFormat('j F Y') ?? '-',
        ];
    }

    public function ubahStatusAktif(int $userId, int $adminId, bool $aktif): array
    {
        $user = User::find($userId);

        if (! $user) {
            return ['ok' => false, 'pesan' => 'Akun tidak ditemukan.'];
        }

        if ($user->id === $adminId) {
            return ['ok' => false, 'pesan' => 'Anda tidak dapat menonaktifkan akun Anda sendiri.'];
        }

        if ($user->adalah('admin')) {
            return ['ok' => false, 'pesan' => 'Akun dengan peran admin terlindungi dan tidak dapat diubah statusnya dari panel ini.'];
        }

        $user->aktif = $aktif;
        $user->save();

        if (! $aktif && config('session.driver') === 'database') {
            DB::table(config('session.table', 'sessions'))
                ->where('user_id', $user->id)
                ->delete();
        }

        $aksi = $aktif ? 'diaktifkan kembali' : 'dinonaktifkan';

        return [
            'ok' => true,
            'pesan' => "Akun {$user->name} ({$user->email}) berhasil {$aksi}.",
        ];
    }
}
