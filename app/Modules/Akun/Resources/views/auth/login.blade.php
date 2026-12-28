@extends('layouts.public')

@section('title', 'Masuk')

@section('breadcrumb')
    <x-breadcrumb :items="[['label' => 'Masuk']]" />
@endsection

@section('content')
    <div class="mx-auto max-w-md px-4 py-8">
        <x-kartu>
            <div class="p-5 md:p-6">
                <h1 class="text-2xl font-bold">Masuk</h1>
                <p class="mt-1 text-sm text-slate-600">Masuk ke akun {{ config('app.name') }} Anda.</p>

                @if (session('status'))
                    <div class="mt-4 rounded-xl bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
                    @csrf

                    <x-field label="Email" name="email" type="text" inputmode="email" required autofocus
                        autocomplete="username" pattern="[^\s@]+@[^\s@]+\.[^\s@]{2,}"
                        title="Masukkan email lengkap dengan domain, contoh: nama@gmail.com" />
                    <x-field label="Kata Sandi" name="password" type="password" required autocomplete="current-password" />

                    <label class="flex items-center gap-2 text-sm text-slate-600">
                        <input type="checkbox" name="remember"
                            class="rounded border-slate-300 text-green-800 focus:ring-green-800">
                        Ingat saya
                    </label>

                    <button type="submit"
                        class="w-full rounded-xl bg-green-800 px-4 py-3 text-sm font-semibold text-white transition duration-200 hover:bg-green-900">
                        Masuk
                    </button>
                </form>

                <p class="mt-6 text-center text-sm text-slate-600">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-semibold text-green-800 hover:underline">Daftar</a>
                </p>
            </div>
        </x-kartu>
    </div>
@endsection
