{{-- Variabel: $d (distributor), $namaKategori (slug => nama). Tanpa HP, alamat, atau Maps. --}}
@php
    $kategoriDicari = collect($d->kategori_dicari ?? [])
        ->map(fn($slug) => $namaKategori[$slug] ?? null)
        ->filter()
        ->values();
@endphp

<a href="{{ route('distributor.publik', $d) }}"
    class="group block h-full rounded-2xl border border-slate-200 bg-white p-3 transition duration-200 hover:shadow-md">
    <div class="flex h-full flex-col gap-3 rounded-xl bg-slate-50 p-4">
        <div class="flex items-center gap-3">
            @if ($d->fotoProfilUrl())
                <img src="{{ $d->fotoProfilUrl() }}" alt="Foto {{ $d->namaPublik() }}" loading="lazy"
                    class="h-14 w-14 shrink-0 rounded-full bg-slate-100 object-cover">
            @else
                <div
                    class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-green-50 text-xl font-bold text-green-800">
                    {{ \Illuminate\Support\Str::of($d->namaPublik())->substr(0, 1)->upper() }}
                </div>
            @endif

            <div class="min-w-0">
                <h3 class="truncate font-bold">{{ $d->namaPublik() }}</h3>
                @if ($d->kabupatenKota)
                    <p class="truncate text-xs text-slate-500">{{ $d->kabupatenKota->wilayahLengkap() }}</p>
                @endif
            </div>
        </div>

        @if ($d->profilLengkap())
            <span class="w-fit rounded-md bg-green-50 px-2 py-0.5 text-xs font-semibold text-green-800">Profil
                Lengkap</span>
        @endif

        @if ($d->kapasitas_min_kg)
            <p class="text-sm text-slate-700">Kapasitas minimal
                <span class="font-semibold tabular-nums">{{ number_format($d->kapasitas_min_kg, 0, ',', '.') }}
                    kg</span>
            </p>
        @endif

        @if ($kategoriDicari->isNotEmpty())
            <div class="mt-auto flex flex-wrap gap-1.5">
                @foreach ($kategoriDicari->take(3) as $nama)
                    <span
                        class="rounded-md bg-white px-2 py-0.5 text-xs font-medium text-slate-700 ring-1 ring-slate-200">{{ $nama }}</span>
                @endforeach
                @if ($kategoriDicari->count() > 3)
                    <span class="px-1 py-0.5 text-xs text-slate-500">+{{ $kategoriDicari->count() - 3 }}</span>
                @endif
            </div>
        @endif
    </div>
</a>
