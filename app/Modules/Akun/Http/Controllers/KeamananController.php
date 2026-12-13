<?php

namespace App\Modules\Akun\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Akun\Http\Requests\GantiEmailRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class KeamananController extends Controller
{
    public function editEmail(): View
    {
        return view('akun::ganti-email');
    }

    public function updateEmail(GantiEmailRequest $request): RedirectResponse
    {
        $request->user()->update(['email' => $request->validated('email')]);

        return redirect()->route('profile.edit')
            ->with('status', 'Email berhasil diganti. Gunakan email baru saat masuk berikutnya.');
    }

    public function editKataSandi(): View
    {
        return view('akun::ganti-kata-sandi');
    }
}
