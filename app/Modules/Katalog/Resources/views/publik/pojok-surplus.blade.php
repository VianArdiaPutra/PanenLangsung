@extends('layouts.public')

@section('title', 'Pojok Surplus')

@section('breadcrumb')
    <x-breadcrumb :items="[['label' => 'Pojok Surplus']]" />
@endsection

@section('content')
    @php
        $chip =
            ['' => 'Semua'] +
            collect(config('platform.surplus.alasan'))
                ->mapWithKeys(fn($k) => [$k => ucfirst(str_replace('_', ' ', $k))])
                ->all();

        // Filter lain dibawa saat berpindah chip.
        $bawa = array_filter([
            'q' => $f['q'],
            'kategori' => $f['kategori'],
            'provinsi' => $f['provinsi'],
            'kabupaten' => $f['kabupaten'],
            'urut' => $f['urut'] !== 'mepet' ? $f['urut'] : null,
        ]);
    @endphp

    <div class="mx-auto max-w-6xl px-4 pb-10 pt-4">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold">Pojok Surplus</h1>
                <p class="mt-1 text-sm text-slate-600">Diskon minimal {{ config('platform.surplus.diskon_minimal_persen') }}%
                    untuk produk dengan batas segar tertentu.</p>
            </div>
            <button type="button" data-filter-tombol
                class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 lg:hidden">
                Filter
            </button>
        </div>

        <nav class="mt-5 flex gap-2 overflow-x-auto pb-1">
            @foreach ($chip as $kunci => $label)
                <a href="{{ route('pojok-surplus', $bawa + ($kunci !== '' ? ['alasan' => $kunci] : [])) }}"
                    class="shrink-0 rounded-full border px-4 py-2 text-sm font-semibold transition duration-200 {{ ($f['alasan'] ?? '') === (string) $kunci ? 'border-yellow-500 bg-yellow-500 text-slate-900' : 'border-slate-200 bg-white text-slate-700 hover:bg-yellow-100' }}">
                    {{ $label }}
                </a>
            @endforeach
        </nav>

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
                            <p class="font-bold">Belum ada produk surplus yang cocok</p>
                            <p class="mt-1 text-sm text-slate-600">Coba ubah filter atau kembali lagi nanti.</p>
                            <a href="{{ route('pojok-surplus') }}"
                                class="mt-4 inline-block rounded-xl bg-green-800 px-5 py-2.5 text-sm font-semibold text-white transition duration-200 hover:bg-green-900">
                                Reset Filter
                            </a>
                        </div>
                    </x-kartu>
                @else
                    <div class="grid grid-cols-2 gap-4 md:grid-cols-3">
                        @foreach ($produk as $p)
                            <x-kartu-produk :produk="$p" />
                        @endforeach
                    </div>

                    <div class="mt-6">{{ $produk->links() }}</div>
                @endif
            </div>
        </div>
    </div>
@endsection
