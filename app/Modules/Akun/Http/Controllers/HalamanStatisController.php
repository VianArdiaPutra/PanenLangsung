<?php

namespace App\Modules\Akun\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Akun\Models\HalamanStatis;
use Illuminate\Contracts\View\View;

class HalamanStatisController extends Controller
{
    public function show(string $slug): View
    {
        $halaman = HalamanStatis::where('slug', $slug)->firstOrFail();

        return view('akun::halaman-statis', compact('halaman'));
    }
}
