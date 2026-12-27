<?php

namespace App\Modules\Transaksi\Models;

use App\Modules\Akun\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pesanan extends Model
{
    protected $table = 'pesanan';
    public function getRouteKeyName(): string
    {
        return 'kode';
    }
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
        'dikirim_at',
        'petani_selesai_at',
        'selesai_at',
    ];

    protected function casts(): array
    {
        return [
            'snap_batas_segar' => 'datetime',
            'perkiraan_tiba' => 'datetime',
            'diterima_at' => 'datetime',
            'dikirim_at' => 'datetime',
            'petani_selesai_at' => 'datetime',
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

    /** Nomor HP, alamat, dan Maps hanya boleh tampil pada status ini. */
    public function kontakTerbuka(): bool
    {
        return in_array($this->status, config('platform.status_kontak_terbuka'), true);
    }

    public function bisaDiperpanjang(): bool
    {
        return $this->status === 'dikirim_atau_siap'
            && $this->snap_metode === 'diantar_penjual'
            && $this->perkiraan_tiba !== null
            && $this->jumlah_perpanjangan < config('platform.perpanjangan.maks_kali');
    }

    /** Batas waktu petani menjawab pesanan diajukan: paling cepat antara +24 jam atau batas segar produk. */
    public function tenggatRespons(): Carbon
    {
        $batasJam = $this->created_at->copy()->addHours((int) config('platform.tenggat.respons_petani_jam'));

        if ($this->snap_batas_segar && $this->snap_batas_segar->lt($batasJam)) {
            return $this->snap_batas_segar->copy();
        }

        return $batasJam;
    }

    /** Batas waktu pembeli menjemput pesanan untuk metode ambil_sendiri. */
    public function batasAmbilSendiri(): ?Carbon
    {
        if ($this->snap_metode !== 'ambil_sendiri' || ! $this->dikirim_at) {
            return null;
        }

        return $this->dikirim_at->copy()->addHours((int) config('platform.tenggat.ambil_sendiri_jam'));
    }

    public function bisaDibatalkanAmbilSendiri(): bool
    {
        return $this->status === 'dikirim_atau_siap'
            && $this->batasAmbilSendiri()?->isPast() === true;
    }

    /** Batas waktu konfirmasi pembeli (3×24 jam setelah petani menandai selesai). */
    public function batasKonfirmasiSelesai(): ?Carbon
    {
        if (! $this->petani_selesai_at) {
            return null;
        }

        return $this->petani_selesai_at->copy()->addHours((int) config('platform.tenggat.konfirmasi_selesai_jam'));
    }

    public function snapFotoUrl(): ?string
    {
        return $this->snap_foto ? asset('storage/' . $this->snap_foto) : null;
    }

    public function labelStatus(): string
    {
        return match ($this->status) {
            'diajukan' => 'Menunggu konfirmasi',
            'diterima' => 'Diterima petani',
            'ditolak' => 'Ditolak',
            'dikirim_atau_siap' => $this->snap_metode === 'ambil_sendiri' ? 'Siap diambil' : 'Sedang dikirim',
            'menunggu_konfirmasi' => 'Menunggu konfirmasi pembeli',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
            default => $this->status,
        };
    }

    public function labelMetode(): string
    {
        return match ($this->snap_metode) {
            'diantar_penjual' => 'Diantar penjual',
            'ambil_sendiri' => 'Ambil sendiri (dijemput pembeli)',
            default => $this->snap_metode,
        };
    }
}
