<?php

namespace App\Modules\Reputasi\Models;

use App\Modules\Akun\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ulasan extends Model
{
    protected $table = 'ulasan';

    protected $fillable = [
        'pesanan_id',
        'pembeli_id',
        'petani_id',
        'produk_id',
        'rating',
        'komentar',
        'disembunyikan_at',
        'alasan_moderasi',
    ];

    protected function casts(): array
    {
        return [
            'disembunyikan_at' => 'datetime',
        ];
    }

    public function scopeTampil(Builder $query): Builder
    {
        return $query->whereNull('disembunyikan_at');
    }

    public function disembunyikan(): bool
    {
        return $this->disembunyikan_at !== null;
    }

    public function pembeli(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pembeli_id');
    }

    public function petani(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petani_id');
    }
}
