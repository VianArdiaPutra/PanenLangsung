@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
    <section class="bg-green-50">
        <div class="mx-auto max-w-6xl px-4 py-16 md:py-24">
            <h1 class="max-w-2xl text-3xl font-bold md:text-5xl">Hasil tani langsung dari petani ke tangan Anda</h1>
            <p class="mt-4 max-w-xl text-slate-600">Platform jual beli hasil pertanian untuk konsumen dan distributor di
                Pulau Jawa.</p>
            <div class="mt-8 flex gap-3">
                <a href="{{ route('register') }}"
                    class="rounded-xl bg-green-800 px-5 py-3 text-sm font-semibold text-white transition duration-200 hover:bg-green-900">Daftar
                    Sekarang</a>
                <a href="{{ route('login') }}"
                    class="rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition duration-200 hover:bg-slate-50">Masuk</a>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 py-12">
        <div class="grid gap-4 md:grid-cols-3">
            <x-kartu>
                <div class="bg-slate-50 p-5">
                    <h2 class="font-bold">Langsung dari Petani</h2>
                    <p class="mt-1 text-sm text-slate-600">Tanpa perantara berlapis, harga lebih adil.</p>
                </div>
            </x-kartu>

            <x-kartu>
                <div class="bg-yellow-100 p-5">
                    <span class="rounded-lg bg-yellow-500 px-2 py-1 text-xs font-bold text-slate-900">Pojok Surplus</span>
                    <h2 class="mt-2 font-bold">Diskon Minimal 20%</h2>
                    <p class="mt-1 text-sm text-slate-700">Produk segar berlebih dengan batas segar yang jelas.</p>
                </div>
            </x-kartu>

            <x-kartu>
                <div class="bg-slate-50 p-5">
                    <h2 class="font-bold">Privasi Terjaga</h2>
                    <p class="mt-1 text-sm text-slate-600">Nomor HP dan alamat hanya terbuka setelah pesanan diterima.</p>
                </div>
            </x-kartu>
        </div>
    </section>
@endsection
