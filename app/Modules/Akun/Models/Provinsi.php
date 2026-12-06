<?php

namespace App\Modules\Akun\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Provinsi extends Model
{
    protected $table = 'provinsi';

    public $timestamps = false;

    protected $fillable = ['nama'];

    public function kabupatenKota(): HasMany
    {
        return $this->hasMany(KabupatenKota::class);
    }
}
