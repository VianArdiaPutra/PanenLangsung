@extends('layouts.public')

@section('title', 'Mitra')

@section('content')
    @php
        $pengguna = auth()->user();
        $urlJual = match (true) {
            !$pengguna => route('register'),
            $pengguna->peran === 'konsumen' => route('akun.buka-lapak.create'),
            $pengguna->peran === 'petani' => route('petani.produk.create'),
            default => null,
        };
    @endphp

    <x-hero-halaman judul="Mitra — Jual hasil panen dalam jumlah besar"
        deskripsi="Temukan distributor yang siap menyerap hasil panen petani Pulau Jawa, baik secara rutin maupun musiman."
        gambar="hero-grosir" alt="Peti sayur dan buah di gudang distributor">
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
        <a href="{{ route('pojok-surplus') }}"
            class="rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition duration-200 hover:bg-slate-50 active:scale-[0.98]">Lihat
            Diskon</a>
    </x-hero-halaman>

    <div id="mitra" class="mx-auto max-w-screen-2xl scroll-mt-20 px-4 pb-10 pt-8">
        <div class="flex justify-end lg:hidden">
            <button type="button" data-filter-tombol
                class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700">
                Filter
            </button>
        </div>

        <div class="mt-6 grid gap-6 lg:mt-0 lg:grid-cols-[16rem_1fr]">
            <aside data-filter-panel class="hidden lg:block">
                <form method="GET" action="{{ route('distributor.index') }}"
                    class="space-y-4 rounded-2xl border border-slate-200 bg-white p-4" data-wilayah
                    data-url="{{ url('/api/wilayah/kabupaten') }}">
                    <x-field label="Cari" name="q" :value="$f['q']" placeholder="Nama usaha" />

                    <x-field label="Kategori dicari" name="kategori" :value="$f['kategori']" kosong="Semua kategori"
                        :pilihan="$kategori" />

                    <x-field label="Provinsi" name="provinsi" :value="$f['provinsi']" data-wilayah-provinsi
                        kosong="Semua provinsi" :pilihan="$provinsi" />
                    <x-field label="Kabupaten/Kota" name="kabupaten" data-wilayah-kabupaten
                        data-kosong="Semua kabupaten/kota" data-terpilih="{{ $f['kabupaten'] }}" :pilihan="[]"
                        kosong="Pilih provinsi dulu" />

                    <x-field label="Pasokan saya (kg)" name="pasokan" type="number" min="1" :value="$f['pasokan']"
                        placeholder="Contoh: 500" bantuan="Tampilkan mitra yang sanggup menampung jumlah ini." />

                    <div class="flex items-center gap-3">
                        <button type="submit"
                            class="flex-1 rounded-xl bg-green-800 px-4 py-2.5 text-sm font-semibold text-white transition duration-200 hover:bg-green-900">
                            Terapkan
                        </button>
                        <a href="{{ route('distributor.index') }}"
                            class="text-sm font-semibold text-slate-600 hover:underline">Reset</a>
                    </div>
                </form>
            </aside>

            <div>
                @if ($distributor->isEmpty())
                    <x-kartu>
                        <div class="p-10 text-center">
                            <p class="font-bold">Mitra tidak ditemukan</p>
                            <p class="mt-1 text-sm text-slate-600">Coba ubah kata kunci atau filter Anda.</p>
                            <a href="{{ route('distributor.index') }}"
                                class="mt-4 inline-block rounded-xl bg-green-800 px-5 py-2.5 text-sm font-semibold text-white transition duration-200 hover:bg-green-900">
                                Reset Filter
                            </a>
                        </div>
                    </x-kartu>
                @else
                    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4">
                        @foreach ($distributor as $d)
                            @include('akun::distributor._kartu', [
                                'd' => $d,
                                'namaKategori' => $namaKategori,
                            ])
                        @endforeach
                    </div>

                    <div class="mt-6">{{ $distributor->links() }}</div>
                @endif
            </div>
        </div>
    </div>
@endsection
