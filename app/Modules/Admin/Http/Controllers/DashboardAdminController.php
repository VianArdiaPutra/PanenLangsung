<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Contracts\AkunAdminProvider;
use App\Modules\Admin\Contracts\KatalogAdminProvider;
use App\Modules\Admin\Contracts\ReputasiAdminProvider;
use App\Modules\Admin\Contracts\TransaksiAdminProvider;
use Illuminate\View\View;

class DashboardAdminController extends Controller
{
    public function __construct(
        private readonly AkunAdminProvider $akun,
        private readonly KatalogAdminProvider $katalog,
        private readonly TransaksiAdminProvider $transaksi,
        private readonly ReputasiAdminProvider $reputasi,
    ) {}

    public function index(): View
    {
        return view('admin::dashboard', [
            'akun' => $this->akun->ringkasan(),
            'katalog' => $this->katalog->ringkasan(),
            'transaksi' => $this->transaksi->ringkasan(),
            'reputasi' => $this->reputasi->ringkasan(),
        ]);
    }
}
