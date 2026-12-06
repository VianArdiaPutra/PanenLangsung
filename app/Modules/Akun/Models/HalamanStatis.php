<?php

namespace App\Modules\Akun\Models;

use Illuminate\Database\Eloquent\Model;

class HalamanStatis extends Model
{
    protected $table = 'halaman_statis';

    protected $fillable = ['slug', 'judul', 'isi'];
}
