@extends('layouts.public')

@section('title', $distributor->namaPublik())

@section('breadcrumb')
    <x-breadcrumb :items="[
        ['label' => 'Mitra Grosir', 'url' => route('distributor.index')],
        ['label' => $distributor->namaPublik()],
    ]" />
@endsection

@section('content')
    @php
        $kategoriDicari = collect($distributor->kategori_dicari ?? [])
            ->map(fn($slug) => $namaKategori[$slug] ?? null)
            ->filter()
            ->values();
    @endphp

    <div class="mx-auto max-w-4xl space-y-6 px-4 pb-10 pt-4">
        {{-- Identitas usaha: tanpa HP, alamat, atau tautan Maps --}}
        <x-kartu>
            <div class="flex flex-col gap-5 p-5 sm:flex-row sm:items-center">
                @if ($distributor->fotoProfilUrl())
                    <img src="{{ $distributor->fotoProfilUrl() }}" alt="Foto {{ $distributor->namaPublik() }}"
                        class="h-28 w-28 shrink-0 rounded-full bg-slate-100 object-cover">
                @else
                    <div
                        class="flex h-28 w-28 shrink-0 items-center justify-center rounded-full bg-green-50 text-4xl font-bold text-green-800">
                        {{ \Illuminate\Support\Str::of($distributor->namaPublik())->substr(0, 1)->upper() }}
                    </div>
                @endif

                <div class="min-w-0 flex-1 space-y-2">
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="text-2xl font-bold">{{ $distributor->namaPublik() }}</h1>
                        @if ($distributor->profilLengkap())
                            <span class="rounded-md bg-green-50 px-2 py-0.5 text-xs font-semibold text-green-800">Profil
                                Lengkap</span>
                        @endif
                    </div>
                    @if ($distributor->kabupatenKota)
                        <p class="text-sm text-slate-500">{{ $distributor->kabupatenKota->wilayahLengkap() }}</p>
                    @endif
                    @if ($distributor->bio)
                        <p class="whitespace-pre-line text-slate-700">{{ $distributor->bio }}</p>
                    @endif
                </div>
            </div>
        </x-kartu>

        <x-kartu>
            <div class="space-y-5 p-5">
                <h2 class="font-bold">Kebutuhan pasokan</h2>

                <div class="rounded-xl bg-slate-50 px-4 py-3">
                    <p class="text-xs text-slate-500">Kapasitas minimal</p>
                    <p class="text-xl font-bold tabular-nums">
                        @if ($distributor->kapasitas_min_kg)
                            {{ number_format($distributor->kapasitas_min_kg, 0, ',', '.') }} kg
                        @else
                            <span class="text-slate-400">Belum diisi</span>
                        @endif
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-500">Kategori yang dicari</p>
                    @if ($kategoriDicari->isEmpty())
                        <p class="mt-1 text-sm text-slate-400">Belum diisi</p>
                    @else
                        <div class="mt-2 flex flex-wrap gap-2">
                            @foreach ($kategoriDicari as $nama)
                                <span
                                    class="rounded-lg bg-green-50 px-3 py-1 text-sm font-medium text-green-800">{{ $nama }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div>
                    <p class="text-xs text-slate-500">Syarat pasokan</p>
                    @if ($distributor->syarat_pasokan)
                        <p class="mt-1 whitespace-pre-line text-slate-700">{{ $distributor->syarat_pasokan }}</p>
                    @else
                        <p class="mt-1 text-sm text-slate-400">Belum diisi</p>
                    @endif
                </div>
            </div>
        </x-kartu>

        <p class="text-xs text-slate-500">
            Kontak distributor tidak ditampilkan di halaman publik. Kontak terbuka setelah pesanan diterima.
        </p>
    </div>
@endsection
