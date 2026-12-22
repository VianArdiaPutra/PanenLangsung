@extends('layouts.public')

@section('title', 'Etalase')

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
    @endphp

    <div class="mx-auto max-w-screen-2xl px-4 pb-10 pt-8">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold">Etalase Produk</h1>
                <p class="mt-1 text-sm text-slate-600">Hasil panen segar reguler dan Pojok Surplus langsung dari petani
                    Pulau Jawa.</p>
            </div>
            <button type="button" data-filter-tombol
                class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 lg:hidden">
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
                    <div
                        class="grid grid-cols-2 gap-4 md:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5">
                        @foreach ($produk as $p)
                            <x-kartu-produk :produk="$p" :dengan-stok="true" />
                        @endforeach
                    </div>

                    <div class="mt-6">{{ $produk->links() }}</div>
                @endif
            </div>
        </div>
    </div>
@endsection
