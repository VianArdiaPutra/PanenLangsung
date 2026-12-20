@extends('layouts.public')

@section('title', 'Etalase')

@section('breadcrumb')
    <x-breadcrumb :items="[['label' => 'Etalase']]" />
@endsection

@section('content')
    <div class="mx-auto max-w-6xl px-4 pb-10 pt-4">
        <div class="flex items-center justify-between gap-3">
            <h1 class="text-2xl font-bold">Etalase</h1>
            <button type="button" data-filter-tombol
                class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 lg:hidden">
                Filter
            </button>
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-[16rem_1fr]">
            @include('katalog::publik._filter', [
                'aksi' => route('etalase'),
                'denganPanen' => true,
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
