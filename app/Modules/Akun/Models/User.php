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
}
