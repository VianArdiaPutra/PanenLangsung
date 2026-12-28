<?php

namespace App\Modules\Akun\Models;

use App\Modules\Akun\Services\TeleponNormalizer;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'peran',
        'telepon',
        'kabupaten_kota_id',
        'alamat_lengkap',
        'tautan_maps',
        'nama_toko',
        'nama_usaha',
        'bio',
        'kapasitas_min_kg',
        'kategori_dicari',
        'syarat_pasokan',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected static function newFactory(): UserFactory
    {
        return UserFactory::new();
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'aktif' => 'boolean',
            'kategori_dicari' => 'array',
        ];
    }

    /** Nomor HP otomatis dinormalisasi ke format 628... saat disimpan. */
    protected function telepon(): Attribute
    {
        return Attribute::make(
            set: fn(?string $nilai) => TeleponNormalizer::normalisasi($nilai),
        );
    }

    public function kabupatenKota(): BelongsTo
    {
        return $this->belongsTo(KabupatenKota::class);
    }

    public function adalah(string $peran): bool
    {
        return $this->peran === $peran;
    }

    /** Semua peran kecuali admin boleh membuat pesanan. Petani berbelanja sebagai pembeli. */
    public function bisaMemesan(): bool
    {
        return in_array($this->peran, ['konsumen', 'distributor', 'petani'], true);
    }

    /** Batas pesanan aktif sebagai pembeli. Petani mengikuti kuota konsumen. */
    public function kuotaPesananAktif(): int
    {
        $kunci = $this->peran === 'petani' ? 'konsumen' : $this->peran;

        return (int) config('platform.kuota_pesanan_aktif.' . $kunci, 0);
    }

    /** Petani tidak boleh memesan produknya sendiri. */
    public function bisaMemesanDari(int $petaniId): bool
    {
        return $this->bisaMemesan() && $this->id !== $petaniId;
    }

    /** Nama yang ditampilkan ke publik: nama toko, nama usaha, atau nama akun. */
    public function namaPublik(): string
    {
        return match ($this->peran) {
            'petani' => $this->nama_toko ?: $this->name,
            'distributor' => $this->nama_usaha ?: $this->name,
            default => $this->name,
        };
    }

    /** Tautan relatif agar foto tampil di host mana pun. */
    public function fotoProfilUrl(): ?string
    {
        return $this->foto_profil ? asset('storage/' . $this->foto_profil) : null;
    }

    /** Lencana "Profil Lengkap". */
    public function profilLengkap(): bool
    {
        $umum = $this->telepon && $this->kabupaten_kota_id && $this->alamat_lengkap;

        return (bool) match ($this->peran) {
            'admin' => true,
            'petani' => $umum && $this->nama_toko && $this->bio,
            'distributor' => $umum && $this->nama_usaha && $this->bio && $this->kapasitas_min_kg
                && ! empty($this->kategori_dicari) && $this->syarat_pasokan,
            default => $umum,
        };
    }

    /** Progress bar kelengkapan profil (semua kolom termasuk foto, bio, dan tautan maps). */
    public function kelengkapanProfil(): array
    {
        $kolom = [
            'Foto profil' => filled($this->foto_profil),
            'Nomor HP' => filled($this->telepon),
            'Wilayah' => filled($this->kabupaten_kota_id),
            'Alamat lengkap' => filled($this->alamat_lengkap),
            'Tautan Google Maps' => filled($this->tautan_maps),
        ];

        if ($this->peran === 'petani') {
            $kolom['Nama toko'] = filled($this->nama_toko);
            $kolom['Bio'] = filled($this->bio);
        } elseif ($this->peran === 'distributor') {
            $kolom['Nama usaha'] = filled($this->nama_usaha);
            $kolom['Bio'] = filled($this->bio);
            $kolom['Kapasitas minimum'] = (int) $this->kapasitas_min_kg > 0;
            $kolom['Kategori dicari'] = ! empty($this->kategori_dicari);
            $kolom['Syarat pasokan'] = filled($this->syarat_pasokan);
        }

        $total = count($kolom);
        $terisi = count(array_filter($kolom));
        $persen = $total > 0 ? (int) round(($terisi / $total) * 100) : 100;
        $pentingLengkap = $this->profilLengkap();

        $warna = match (true) {
            $pentingLengkap => 'hijau',
            $persen >= 40 => 'kuning',
            default => 'merah',
        };

        $belum = array_keys(array_filter($kolom, fn(bool $ok) => ! $ok));

        return [
            'persen' => $persen,
            'warna' => $warna,
            'penting_lengkap' => $pentingLengkap,
            'belum' => $belum,
        ];
    }
}
