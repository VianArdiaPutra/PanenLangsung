@extends('layouts.dashboard')

@section('title', 'Dashboard')
@section('judul', 'Dashboard')

@section('content')
    <div class="space-y-4">
        <x-kartu class="max-w-xl">
            <div class="p-5">
                <p class="text-sm text-slate-500">Selamat datang,</p>
                <p class="text-xl font-bold">{{ auth()->user()->name }}</p>
                <span
                    class="mt-3 inline-block rounded-lg bg-green-50 px-3 py-1 text-xs font-semibold capitalize text-green-800">
                    {{ auth()->user()->peran }}
                </span>
            </div>
        </x-kartu>

        @if (auth()->user()->adalah('konsumen'))
            <x-kartu class="max-w-xl">
                <div class="bg-green-50 p-5">
                    <h2 class="font-bold">Ingin Jual Hasil Panen?</h2>
                    <p class="mt-1 text-sm text-slate-600">Buka lapak petani kapan saja. Anda tetap bisa berbelanja seperti
                        biasa.</p>
                    <a href="{{ route('akun.buka-lapak.create') }}"
                        class="mt-4 inline-block rounded-xl bg-green-800 px-4 py-2.5 text-sm font-semibold text-white transition duration-200 hover:bg-green-900">
                        Buka Lapak Petani
                    </a>
                </div>
            </x-kartu>
        @endif
    </div>
@endsection
