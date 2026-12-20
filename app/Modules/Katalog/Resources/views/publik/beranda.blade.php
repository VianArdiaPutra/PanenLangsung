@extends('layouts.public')

@section('title', config('app.name') . ' - Hasil Tani Langsung dari Petani')

@section('content')
    <section class="bg-green-50">
        <div class="mx-auto max-w-6xl px-4 py-14 md:py-20">
            <h1 class="max-w-2xl text-3xl font-bold md:text-5xl">Hasil tani langsung dari petani ke tangan Anda</h1>
            <p class="mt-4 max-w-xl text-slate-600">Belanja sayur, buah, dan hasil panen segar dari petani Pulau Jawa tanpa
                perantara berlapis.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('etalase') }}"
                    class="rounded-xl bg-green-800 px-5 py-3 text-sm font-semibold text-white transition duration-200 hover:bg-green-900">Lihat
                    Etalase</a>
                <a href="{{ route('pojok-surplus') }}"
                    class="rounded-xl border border-green-800 bg-white px-5 py-3 text-sm font-semibold text-green-800 transition duration-200 hover:bg-green-50">Pojok
                    Surplus</a>
            </div>
        </div>
    </section>

    {{-- Sorotan Pojok Surplus: geser menyamping di HP, grid di layar lebar --}}
    <section class="mx-auto max-w-6xl px-4 pt-12">
        <div class="flex items-end justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold">Sorotan Pojok Surplus</h2>
                <p class="mt-1 text-sm text-slate-600">Segar dan hemat, diskon minimal
                    {{ config('platform.surplus.diskon_minimal_persen') }}%, dengan batas segar yang jelas.</p>
            </div>
            <a href="{{ route('pojok-surplus') }}"
                class="shrink-0 text-sm font-semibold text-green-800 hover:underline">Lihat semua</a>
        </div>

        @if ($surplus->isEmpty())
            <x-kartu class="mt-6">
                <p class="p-6 text-center text-sm text-slate-600">Belum ada produk di Pojok Surplus saat ini.</p>
            </x-kartu>
        @else
            <div
                class="-mx-4 mt-6 flex snap-x snap-mandatory gap-4 overflow-x-auto px-4 pb-2 md:mx-0 md:grid md:grid-cols-3 md:overflow-visible md:px-0">
                @foreach ($surplus as $p)
                    <div class="w-64 shrink-0 snap-start md:w-auto">
                        <x-kartu-produk :produk="$p" />
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    <section class="mx-auto max-w-6xl px-4 pt-12">
        <div class="flex items-end justify-between gap-4">
            <h2 class="text-2xl font-bold">Produk Segar Terbaru</h2>
            <a href="{{ route('etalase') }}" class="shrink-0 text-sm font-semibold text-green-800 hover:underline">Lihat
                semua</a>
        </div>

        @if ($terbaru->isEmpty())
            <x-kartu class="mt-6">
                <p class="p-6 text-center text-sm text-slate-600">Belum ada produk di etalase.</p>
            </x-kartu>
        @else
            <div class="mt-6 grid grid-cols-2 gap-4 md:grid-cols-4">
                @foreach ($terbaru as $p)
                    <x-kartu-produk :produk="$p" />
                @endforeach
            </div>
        @endif
    </section>

    <section class="mx-auto max-w-6xl px-4 pt-12">
        <h2 class="text-2xl font-bold">Cara Kerja</h2>
        <div class="mt-6 grid gap-4 md:grid-cols-3">
            @foreach ([['1', 'Pilih produk', 'Jelajahi etalase atau Pojok Surplus, lalu pilih hasil panen yang Anda butuhkan.'], ['2', 'Ajukan pesanan', 'Kirim pesanan langsung ke petani. Petani menerima atau menolak dalam batas waktu yang jelas.'], ['3', 'Serah terima langsung', 'Setelah pesanan diterima, kontak dibuka dan Anda menyepakati pembayaran dan pengiriman dengan petani.']] as [$nomor, $judul, $isi])
                <x-kartu>
                    <div class="p-5">
                        <span
                            class="flex h-9 w-9 items-center justify-center rounded-full bg-green-800 text-sm font-bold text-white">{{ $nomor }}</span>
                        <h3 class="mt-3 font-bold">{{ $judul }}</h3>
                        <p class="mt-1 text-sm text-slate-600">{{ $isi }}</p>
                    </div>
                </x-kartu>
            @endforeach
        </div>
    </section>
@endsection
