<?php

namespace App\Modules\Katalog\Models;

use App\Modules\Akun\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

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
        'diturunkan_admin_at',
        'alasan_moderasi',
    ];

    protected function casts(): array
    {
        return [
            'is_surplus' => 'boolean',
            'aktif' => 'boolean',
            'batas_segar' => 'datetime',
            'tanggal_panen' => 'date',
            'diturunkan_admin_at' => 'datetime',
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
     * Produk yang boleh tampil di etalase publik: produk aktif, tidak diturunkan admin,
     * stok ada, surplus belum lewat batas_segar, dan akun petaninya aktif.
     * Dievaluasi saat query, jadi tanpa cron job.
     */
    public function scopeDiEtalase(Builder $query): Builder
    {
        return $query->where('aktif', true)
            ->whereNull('diturunkan_admin_at')
            ->where('stok_tersedia', '>', 0)
            ->where(function (Builder $q) {
                $q->where('is_surplus', false)
                    ->orWhereNull('batas_segar')
                    ->orWhere('batas_segar', '>', now());
            })
            ->whereHas('petani', fn(Builder $p) => $p->where('aktif', true));
    }

    public function scopeSurplus(Builder $query): Builder
    {
        return $query->where('is_surplus', true);
    }

    /** Untuk daftar milik petani: diturunkan admin, nonaktif, stok habis, atau surplus lewat batas segar. */
    public function scopeTidakTayang(Builder $query): Builder
    {
        return $query->where(function (Builder $q) {
            $q->whereNotNull('diturunkan_admin_at')
                ->orWhere('aktif', false)
                ->orWhere('stok_tersedia', '<', 1)
                ->orWhere(function (Builder $s) {
                    $s->where('is_surplus', true)
                        ->whereNotNull('batas_segar')
                        ->where('batas_segar', '<=', now());
                });
        });
    }

    public function diturunkanAdmin(): bool
    {
        return $this->diturunkan_admin_at !== null;
    }

    public function diskonPersen(): int
    {
        if (! $this->harga_normal) {
            return 0;
        }

        return (int) round((1 - $this->harga / $this->harga_normal) * 100);
    }

    public function lewatBatasSegar(): bool
    {
        return $this->is_surplus && $this->batas_segar !== null && $this->batas_segar->isPast();
    }

    /** Contoh: "Cepat rusak". */
    public function labelAlasan(): ?string
    {
        return $this->alasan_surplus ? ucfirst(str_replace('_', ' ', $this->alasan_surplus)) : null;
    }

    /** Sisa waktu menuju batas segar, contoh "1 hari 3 jam". Null bila bukan surplus atau sudah lewat. */
    public function sisaWaktu(): ?string
    {
        if (! $this->is_surplus || $this->batas_segar === null || $this->batas_segar->isPast()) {
            return null;
        }

        return $this->batas_segar->diffForHumans([
            'syntax' => CarbonInterface::DIFF_ABSOLUTE,
            'parts' => 2,
        ]);
    }

    /** tayang | diturunkan_admin | lewat_batas_segar | stok_habis | nonaktif */
    public function statusTayang(): string
    {
        return match (true) {
            $this->diturunkanAdmin() => 'diturunkan_admin',
            ! $this->aktif => 'nonaktif',
            $this->lewatBatasSegar() => 'lewat_batas_segar',
            $this->stok_tersedia < 1 => 'stok_habis',
            default => 'tayang',
        };
    }

    /** Tautan relatif agar gambar tetap tampil di host mana pun (localhost, 127.0.0.1, atau hosting). */
    public function fotoUrl(): ?string
    {
        return $this->foto ? asset('storage/' . $this->foto) : null;
    }
}
