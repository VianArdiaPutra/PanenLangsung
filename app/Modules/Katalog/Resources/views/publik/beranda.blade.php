@extends('layouts.public')

@section('title', config('app.name') . ' - Hasil Tani Langsung dari Petani')

@section('content')
    @php
        // Foto hero: taruh file di public/images dengan nama hero.webp (atau hero.jpg / hero.png).
        $ekstensiHero = collect(['webp', 'jpg', 'png'])->first(fn($e) => file_exists(public_path("images/hero.$e")));
    @endphp

    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto grid max-w-screen-2xl items-center gap-8 px-4 py-10 md:grid-cols-2">
            <div>
                <h1 class="max-w-md text-3xl font-bold md:text-4xl">Hasil tani langsung dari petani ke tangan Anda</h1>
                <p class="mt-4 max-w-md text-slate-600">Belanja sayur, buah, dan hasil panen segar dari petani Pulau
                    Jawa tanpa perantara berlapis.</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('etalase') }}"
                        class="rounded-xl bg-green-800 px-5 py-3 text-sm font-semibold text-white transition duration-200 hover:bg-green-900">Lihat
                        Pasar Tani</a>
                    <a href="{{ route('pojok-surplus') }}"
                        class="rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition duration-200 hover:bg-slate-50">Pojok
                        Surplus</a>
                </div>
            </div>

            <div class="overflow-hidden rounded-2xl bg-green-50">
                @if ($ekstensiHero)
                    <img src="{{ asset("images/hero.$ekstensiHero") }}" alt="Sayur dan hasil panen segar"
                        class="aspect-[5/3] w-full object-cover" fetchpriority="high">
                @else
                    {{-- Placeholder sampai foto hero ditaruh --}}
                    <div class="flex aspect-[5/3] w-full items-center justify-center">
                        <svg class="h-24 w-24 text-green-800/40" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 21V11m0 0c0-4 3-7 8-7 0 5-3 7-8 7Zm0 3c0-3-2.5-5-6-5 0 3.5 2.5 5 6 5Z" />
                        </svg>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Sorotan Diskon Panen: geser menyamping di HP, grid di layar lebar --}}
    <section class="mx-auto max-w-screen-2xl px-4 pt-12">
        <div class="flex items-end justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold">Sorotan Diskon Panen</h2>
                <p class="mt-1 text-sm text-slate-600">Segar dan hemat, diskon minimal
                    {{ config('platform.surplus.diskon_minimal_persen') }}%, dengan batas segar yang jelas.</p>
            </div>
            <a href="{{ route('pojok-surplus') }}"
                class="shrink-0 text-sm font-semibold text-slate-900 hover:underline">Lihat semua</a>
        </div>

        @if ($surplus->isEmpty())
            <x-kartu class="mt-6">
                <p class="p-6 text-center text-sm text-slate-600">Belum ada produk di Diskon Panen saat ini.</p>
            </x-kartu>
        @else
            <div
                class="-mx-4 mt-6 flex snap-x snap-mandatory gap-4 overflow-x-auto px-4 pb-2 md:mx-0 md:grid md:grid-cols-3 md:overflow-visible xl:grid-cols-5 md:px-0">
                @foreach ($surplus as $p)
                    <div class="w-64 shrink-0 snap-start md:w-auto">
                        <x-kartu-produk :produk="$p" :rating="$ratingProduk[$p->id] ?? null" />
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    <section class="mx-auto max-w-screen-2xl px-4 pt-12">
        <div class="flex items-end justify-between gap-4">
            <h2 class="text-2xl font-bold">Produk Segar Terbaru</h2>
            <a href="{{ route('etalase') }}" class="shrink-0 text-sm font-semibold text-slate-900 hover:underline">Lihat
                semua</a>
        </div>

        @if ($terbaru->isEmpty())
            <x-kartu class="mt-6">
                <p class="p-6 text-center text-sm text-slate-600">Belum ada produk di Pasar Tani.</p>
            </x-kartu>
        @else
            <div class="mt-6 grid grid-cols-2 gap-4 md:grid-cols-4 xl:grid-cols-5">
                @foreach ($terbaru as $p)
                    <x-kartu-produk :produk="$p" :rating="$ratingProduk[$p->id] ?? null" />
                @endforeach
            </div>
        @endif
    </section>

    <section class="mx-auto max-w-screen-2xl px-4 pt-12">
        <h2 class="text-2xl font-bold">Cara Kerja</h2>
        <div class="mt-6 grid gap-4 md:grid-cols-3">
            @foreach ([['1', 'Pilih produk', 'Jelajahi Pasar Tani atau Diskon Panen, lalu pilih hasil panen yang Anda butuhkan.'], ['2', 'Ajukan pesanan', 'Kirim pesanan langsung ke petani. Petani menerima atau menolak dalam batas waktu yang jelas.'], ['3', 'Pengiriman & pembayaran', 'Setelah pesanan diterima, kontak dibuka dan Anda menyepakati pembayaran dan pengiriman dengan petani.']] as [$nomor, $judul, $isi])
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
