@extends('layouts.dashboard')

@section('title', 'Ganti Email')
@section('judul', 'Ganti Email')

@section('content')
    <div class="max-w-xl space-y-3">
        <a href="{{ route('profile.edit') }}" class="inline-block text-sm font-semibold text-green-800 hover:underline">&larr;
            Kembali ke Profil</a>

        <x-kartu>
            <form method="POST" data-konfirmasi="Email akun akan diganti. Gunakan **email baru** saat masuk berikutnya."
                data-konfirmasi-judul="Ganti email" action="{{ route('profile.email.update') }}" class="space-y-4 p-5">
                @csrf
                @method('PUT')

                <p class="text-sm text-slate-600">
                    Email saat ini: <strong>{{ auth()->user()->email }}</strong>
                </p>

                <x-field label="Email Baru" name="email" type="text" inputmode="email" required autocomplete="email"
                    pattern="[^\s@]+@[^\s@]+\.[^\s@]{2,}"
                    title="Masukkan email lengkap dengan domain, contoh: nama@gmail.com" />
                <x-field label="Kata Sandi Saat Ini" name="password" type="password" required
                    autocomplete="current-password" bantuan="Dibutuhkan untuk memastikan ini benar-benar Anda." />

                <button type="submit"
                    class="rounded-xl bg-green-800 px-6 py-3 text-sm font-semibold text-white transition duration-200 hover:bg-green-900">
                    Simpan Email Baru
                </button>
            </form>
        </x-kartu>
    </div>
@endsection
