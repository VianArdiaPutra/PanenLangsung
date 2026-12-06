<?php

namespace App\Modules\Katalog\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriProduk extends Model
{
    protected $table = 'kategori_produk';

    public $timestamps = false;

    protected $fillable = ['nama', 'slug'];

    public function produk(): HasMany
    {
        return $this->hasMany(Produk::class);
    }
}
