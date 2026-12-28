@extends('layouts.public')

@section('title', 'Diskon')

@section('content')
    @php
        $diskon = config('platform.surplus.diskon_minimal_persen');

        // Filter lain dibawa saat berpindah tab alasan.
        $bawa = array_filter([
            'q' => $f['q'],
            'kategori' => $f['kategori'],
            'provinsi' => $f['provinsi'],
            'kabupaten' => $f['kabupaten'],
            'urut' => $f['urut'] !== 'mepet' ? $f['urut'] : null,
        ]);

        $tab = [['label' => 'Semua', 'url' => route('pojok-surplus', $bawa), 'aktif' => !$f['alasan']]];
        foreach (config('platform.surplus.alasan') as $alasan) {
            $tab[] = [
                'label' => ucfirst(str_replace('_', ' ', $alasan)),
                'url' => route('pojok-surplus', $bawa + ['alasan' => $alasan]),
                'aktif' => $f['alasan'] === $alasan,
            ];
        }

        $pengguna = auth()->user();
        $urlJual = match (true) {
            !$pengguna => route('register'),
            $pengguna->peran === 'konsumen' => route('akun.buka-lapak.create'),
            $pengguna->peran === 'petani' => route('petani.produk.create'),
            default => null,
        };
    @endphp

    <x-hero-halaman judul="Diskon — Hemat minimal {{ $diskon }}%, bantu kurangi sisa panen"
        deskripsi="Hasil panen yang masih layak dikonsumsi dengan batas segar yang tertera jelas, dijual lebih hemat langsung oleh petani agar tidak terbuang percuma."
        gambar="hero-diskon" alt="Keranjang sayur dan buah segar">
        <a href="{{ route('etalase') }}"
            class="rounded-xl bg-green-800 px-5 py-2.5 text-sm font-semibold text-white transition duration-200 hover:bg-green-900 active:scale-[0.98]">Jelajahi
            Produk</a>
        @if ($urlJual)
            <a href="{{ $urlJual }}"
                class="inline-flex items-center gap-1 px-1 text-sm font-semibold text-slate-700 transition duration-200 hover:text-green-800">
                Jual Produk
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7m0 0H8m9 0v9" />
                </svg>
            </a>
        @endif
        <a href="#produk"
            class="rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition duration-200 hover:bg-slate-50 active:scale-[0.98]">Lihat
            Diskon</a>
    </x-hero-halaman>

    <div id="produk" class="mx-auto max-w-screen-2xl scroll-mt-20 px-4 pb-10 pt-8">
        <div class="flex justify-end lg:hidden">
            <button type="button" data-filter-tombol
                class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700">
                Filter
            </button>
        </div>

        <x-tab-garis :items="$tab" />

        <div class="mt-6 grid gap-6 lg:grid-cols-[16rem_1fr]">
            @include('katalog::publik._filter', [
                'aksi' => route('pojok-surplus'),
                'denganPanen' => false,
                'opsiUrut' => [
                    'mepet' => 'Sisa waktu paling mepet',
                    'diskon_terbesar' => 'Diskon terbesar',
                    'harga_terendah' => 'Harga terendah',
                ],
            ])

            <div>
                @if ($produk->isEmpty())
                    <x-kartu>
                        <div class="p-10 text-center">
                            <p class="font-bold">Belum ada produk diskon yang cocok</p>
                            <p class="mt-1 text-sm text-slate-600">Coba ubah filter atau kembali lagi nanti.</p>
                            <a href="{{ route('pojok-surplus') }}"
                                class="mt-4 inline-block rounded-xl bg-green-800 px-5 py-2.5 text-sm font-semibold text-white transition duration-200 hover:bg-green-900">
                                Reset Filter
                            </a>
                        </div>
                    </x-kartu>
                @else
                    <p class="mb-3 text-sm text-slate-500">Menampilkan <span data-hitung>{{ $produk->count() }}</span> dari
                        {{ $produk->total() }} produk</p>

                    <div data-scroll-tak-hingga data-berikutnya="{{ $produk->nextPageUrl() }}"
                        class="grid grid-cols-2 gap-4 md:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5">
                        @include('katalog::publik._daftar-kartu', [
                            'produk' => $produk,
                            'denganStok' => false,
                            'ratingPetani' => $ratingPetani ?? [],
                        ])
                    </div>

                    <div data-sentinel class="h-6"></div>
                    <p data-status class="pb-6 text-center text-sm text-slate-500"></p>
                    <noscript>
                        <div class="mt-6">{{ $produk->links() }}</div>
                    </noscript>
                @endif
            </div>
        </div>
    </div>
@endsection
