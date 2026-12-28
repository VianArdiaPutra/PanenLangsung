@extends('layouts.dashboard')

@section('title', 'Ganti Kata Sandi')
@section('judul', 'Ganti Kata Sandi')

@section('content')
    <div class="max-w-xl space-y-3">
        <a href="{{ route('profile.edit') }}" class="inline-block text-sm font-semibold text-green-800 hover:underline">&larr;
            Kembali ke Profil</a>

        <x-kartu>
            <form method="POST" data-konfirmasi="**Kata sandi** akun akan diganti." data-konfirmasi-judul="Ganti kata sandi"
                action="{{ route('password.update') }}" class="space-y-4 p-5">
                @csrf
                @method('PUT')

                <x-field label="Kata Sandi Saat Ini" name="current_password" type="password" bag="updatePassword" required
                    autocomplete="current-password" />
                <x-field label="Kata Sandi Baru" name="password" type="password" bag="updatePassword" required
                    autocomplete="new-password" minlength="8"
                    pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[^a-zA-Z0-9\s]).{8,}"
                    title="Minimal 8 karakter, wajib huruf besar, huruf kecil, angka, dan simbol."
                    bantuan="Minimal 8 karakter, wajib huruf besar, huruf kecil, angka, dan simbol." />
                <x-field label="Konfirmasi Kata Sandi Baru" name="password_confirmation" type="password"
                    bag="updatePassword" required minlength="8" autocomplete="new-password" />

                <button type="submit"
                    class="rounded-xl bg-green-800 px-6 py-3 text-sm font-semibold text-white transition duration-200 hover:bg-green-900">
                    Simpan Kata Sandi Baru
                </button>
            </form>
        </x-kartu>
    </div>
@endsection
