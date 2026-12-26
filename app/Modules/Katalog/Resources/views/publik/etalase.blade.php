@extends('layouts.public')

@section('title', 'Pasar Tani')

@section('content')
    @php
        // Filter lain dibawa saat berpindah tab kategori.
        $bawa = array_filter([
            'q' => $f['q'],
            'tipe' => $f['tipe'],
            'provinsi' => $f['provinsi'],
            'kabupaten' => $f['kabupaten'],
            'panen_mulai' => $f['panen_mulai'],
            'urut' => $f['urut'] !== 'terbaru' ? $f['urut'] : null,
        ]);

        $tab = [['label' => 'Semua', 'url' => route('etalase', $bawa), 'aktif' => !$f['kategori']]];
        foreach ($kategori as $id => $nama) {
            $tab[] = [
                'label' => $nama,
                'url' => route('etalase', $bawa + ['kategori' => $id]),
                'aktif' => (int) $f['kategori'] === (int) $id,
            ];
        }

        // Tujuan tombol "Jual Produk" menyesuaikan akun (distributor dan admin tidak melihatnya).
        $pengguna = auth()->user();
        $urlJual = match (true) {
            !$pengguna => route('register'),
            $pengguna->peran === 'konsumen' => route('akun.buka-lapak.create'),
            $pengguna->peran === 'petani' => route('petani.produk.create'),
            default => null,
        };
    @endphp

    <x-strip-langkah :langkah="[
        ['Telusuri kategori', 'atau ketik nama produk di kolom cari untuk menemukan hasil panen yang Anda butuhkan.'],
        ['Saring wilayah dan tipe produk', 'untuk membandingkan harga, stok, dan tanggal panen antar petani.'],
        ['Buka halaman produk', 'untuk melihat detailnya, lalu ajukan pesanan langsung ke petani.'],
    ]" />

    <x-hero-halaman judul="Pasar Tani — Hasil panen segar langsung dari petani"
        deskripsi="Telusuri hasil panen reguler dan produk Diskon Panen dari petani Pulau Jawa, lengkap dengan informasi stok dan tanggal panen yang jelas."
        gambar="hero-pasar" alt="Sayur dan hasil panen segar">
        <a href="#produk"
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
        <a href="{{ route('pojok-surplus') }}"
            class="rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition duration-200 hover:bg-slate-50 active:scale-[0.98]">Lihat
            Diskon Panen</a>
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
                'aksi' => route('etalase'),
                'denganPanen' => true,
                'denganTipe' => true,
                'kategoriTab' => true,
                'opsiUrut' => [
                    'terbaru' => 'Terbaru',
                    'harga_terendah' => 'Harga terendah',
                    'harga_tertinggi' => 'Harga tertinggi',
                ],
            ])

            <div>
                @if ($produk->isEmpty())
                    <x-kartu>
                        <div class="p-10 text-center">
                            <p class="font-bold">Produk tidak ditemukan</p>
                            <p class="mt-1 text-sm text-slate-600">Coba ubah kata kunci atau filter Anda.</p>
                            <a href="{{ route('etalase') }}"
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
                            'denganStok' => true,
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
