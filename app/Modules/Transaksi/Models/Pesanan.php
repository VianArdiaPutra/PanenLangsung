<?php

namespace App\Modules\Transaksi\Models;

use App\Modules\Akun\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pesanan extends Model
{
    protected $table = 'pesanan';

    protected $fillable = [
        'kode',
        'pembeli_id',
        'petani_id',
        'produk_id',
        'jumlah',
        'total_harga',
        'status',
        'catatan_pembeli',
        'alasan',
        'dampak_batal_ke',
        'snap_nama',
        'snap_harga',
        'snap_satuan',
        'snap_foto',
        'snap_metode',
        'snap_batas_segar',
        'perkiraan_tiba',
        'jumlah_perpanjangan',
        'diterima_at',
        'selesai_at',
    ];

    protected function casts(): array
    {
        return [
            'snap_batas_segar' => 'datetime',
            'perkiraan_tiba' => 'datetime',
            'diterima_at' => 'datetime',
            'selesai_at' => 'datetime',
        ];
    }

    public function pembeli(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pembeli_id');
    }

    public function petani(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petani_id');
    }

    /** Pesanan yang dihitung untuk kuota pembeli. */
    public function scopeAktif(Builder $query): Builder
    {
        return $query->whereIn('status', config('platform.status_aktif'));
    }

    /** Nomor HP, alamat, dan Maps pembeli hanya boleh tampil pada status ini. */
    public function kontakTerbuka(): bool
    {
        return in_array($this->status, config('platform.status_kontak_terbuka'), true);
    }

    public function bisaDiperpanjang(): bool
    {
        return $this->jumlah_perpanjangan < config('platform.perpanjangan.maks_kali');
    }
}
