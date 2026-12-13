<?php

namespace App\Modules\Katalog\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use App\Modules\Akun\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Produk extends Model
{
    use SoftDeletes;
    protected $table = 'produk';

    protected $fillable = [
        'petani_id',
        'kategori_produk_id',
        'nama',
        'deskripsi',
        'harga',
        'harga_normal',
        'satuan',
        'foto',
        'tanggal_panen',
        'metode',
        'stok_tersedia',
        'stok_tercadang',
        'is_surplus',
        'alasan_surplus',
        'batas_segar',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'is_surplus' => 'boolean',
            'aktif' => 'boolean',
            'batas_segar' => 'datetime',
            'tanggal_panen' => 'date',
        ];
    }

    public function petani(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petani_id');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriProduk::class, 'kategori_produk_id');
    }

    /**
     * Produk yang boleh tampil di etalase publik:
     * aktif, stok ada, dan surplus yang belum lewat batas_segar.
     * Dievaluasi saat query, jadi tanpa cron job.
     */
    public function scopeDiEtalase(Builder $query): Builder
    {
        return $query->where('aktif', true)
            ->where('stok_tersedia', '>', 0)
            ->where(function (Builder $q) {
                $q->where('is_surplus', false)
                    ->orWhereNull('batas_segar')
                    ->orWhere('batas_segar', '>', now());
            });
    }

    public function scopeSurplus(Builder $query): Builder
    {
        return $query->where('is_surplus', true);
    }

    public function diskonPersen(): int
    {
        if (! $this->harga_normal) {
            return 0;
        }

        return (int) round((1 - $this->harga / $this->harga_normal) * 100);
    }
}
