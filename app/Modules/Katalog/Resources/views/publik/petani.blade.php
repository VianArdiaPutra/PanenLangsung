@extends('layouts.public')

@section('title', $petani->namaPublik())

@section('breadcrumb')
    <x-breadcrumb :items="[['label' => $petani->namaPublik()]]" />
@endsection

@section('content')
    <div class="mx-auto max-w-screen-2xl space-y-6 px-4 pb-10 pt-4">
        {{-- Identitas lapak: tanpa HP, alamat, atau tautan Maps --}}
        <x-kartu>
            <div class="flex flex-col gap-5 p-5 sm:flex-row sm:items-center">
                @if ($petani->fotoProfilUrl())
                    <img src="{{ $petani->fotoProfilUrl() }}" alt="Foto {{ $petani->namaPublik() }}"
                        class="h-28 w-28 shrink-0 rounded-full bg-slate-100 object-cover">
                @else
                    <div
                        class="flex h-28 w-28 shrink-0 items-center justify-center rounded-full bg-green-50 text-4xl font-bold text-green-800">
                        {{ \Illuminate\Support\Str::of($petani->namaPublik())->substr(0, 1)->upper() }}
                    </div>
                @endif

                <div class="min-w-0 flex-1 space-y-2">
                    <h1 class="text-2xl font-bold">{{ $petani->namaPublik() }}</h1>
                    @if ($petani->kabupatenKota)
                        <p class="text-sm text-slate-500">{{ $petani->kabupatenKota->wilayahLengkap() }}</p>
                    @endif
                    @if ($petani->bio)
                        <p class="whitespace-pre-line text-slate-700">{{ $petani->bio }}</p>
                    @endif
                </div>
            </div>
        </x-kartu>

        {{-- Placeholder reputasi, diisi di Sprint 3 --}}
        <x-kartu>
            <div class="p-5">
                <h2 class="font-bold">Reputasi</h2>
                <div class="mt-3 grid gap-4 sm:grid-cols-3">
                    @foreach (['Rating', 'Pesanan selesai', 'Ulasan'] as $label)
                        <div class="rounded-xl bg-slate-50 px-4 py-3">
                            <p class="text-xs text-slate-500">{{ $label }}</p>
                            <p class="text-xl font-bold text-slate-400">-</p>
                        </div>
                    @endforeach
                </div>
                <p class="mt-3 text-xs text-slate-500">Reputasi akan tampil setelah ada pesanan yang selesai.</p>
            </div>
        </x-kartu>

        <section>
            <h2 class="text-xl font-bold">Produk dari lapak ini</h2>

            @if ($produk->isEmpty())
                <x-kartu class="mt-4">
                    <p class="p-8 text-center text-sm text-slate-600">Belum ada produk yang tayang dari lapak ini.</p>
                </x-kartu>
            @else
                <div class="mt-4 grid grid-cols-2 gap-4 md:grid-cols-4">
                    @foreach ($produk as $p)
                        <x-kartu-produk :produk="$p" />
                    @endforeach
                </div>

                <div class="mt-6">{{ $produk->links() }}</div>
            @endif
        </section>
    </div>
@endsection
