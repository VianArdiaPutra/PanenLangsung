<?php

namespace App\Modules\Akun\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Modules\Akun\Http\Requests\Auth\RegisterRequest;
use App\Modules\Akun\Models\Provinsi;
use App\Modules\Akun\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('akun::auth.register', [
            'provinsi' => Provinsi::orderBy('nama')->pluck('nama', 'id')->all(),
        ]);
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'], // di-hash otomatis oleh model
            'peran' => $data['peran'],
            'telepon' => $data['telepon'],
            'kabupaten_kota_id' => $data['kabupaten_kota_id'],
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('dashboard');
    }
}
