<?php

namespace App\Modules\Akun\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KabupatenKota extends Model
{
    protected $table = 'kabupaten_kota';

    public $timestamps = false;

    protected $fillable = ['provinsi_id', 'nama', 'jenis'];

    public function provinsi(): BelongsTo
    {
        return $this->belongsTo(Provinsi::class);
    }

    /** Contoh: "Kota Semarang" */
    public function namaLengkap(): string
    {
        return ucfirst($this->jenis) . ' ' . $this->nama;
    }

    /** Contoh: "Kota Semarang, Jawa Tengah" */
    public function wilayahLengkap(): string
    {
        return $this->namaLengkap() . ', ' . $this->provinsi->nama;
    }
}
