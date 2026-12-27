<?php

namespace App\Modules\Transaksi\Models;

use App\Modules\Akun\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotifikasiPesanan extends Model
{
    protected $table = 'notifikasi_pesanan';

    protected $fillable = [
        'user_id',
        'pesanan_id',
        'jenis',
        'judul',
        'keterangan',
        'dibaca_at',
    ];

    protected function casts(): array
    {
        return [
            'dibaca_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class);
    }
}
