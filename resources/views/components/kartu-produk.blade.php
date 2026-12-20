{{-- Pemakaian: <x-kartu-produk :produk="$p" /> (relasi petani.kabupatenKota sebaiknya sudah dimuat) --}}
@props(['produk'])

@php
    $petani = $produk->petani;
    $wilayah = $petani->kabupatenKota?->namaLengkap();
@endphp

<a href="{{ route('produk.show', $produk) }}"
    class="group block h-full rounded-2xl border border-slate-200 bg-white p-3 transition duration-200 hover:shadow-md">
    <div class="relative overflow-hidden rounded-xl bg-slate-100">
        @if ($produk->fotoUrl())
            <img src="{{ $produk->fotoUrl() }}" alt="{{ $produk->nama }}" loading="lazy"
                class="aspect-square w-full object-cover transition duration-200 group-hover:scale-105">
        @else
            <div class="aspect-square w-full"></div>
        @endif

        @if ($produk->is_surplus)
            <span
                class="absolute left-2 top-2 rounded-lg bg-yellow-500 px-2 py-1 text-xs font-bold text-slate-900">-{{ $produk->diskonPersen() }}%</span>
        @endif
    </div>

    <div class="mt-3 space-y-1">
        <h3 class="truncate font-bold">{{ $produk->nama }}</h3>

        <p class="text-sm">
            @if ($produk->is_surplus && $produk->harga_normal)
                <span
                    class="text-slate-400 line-through">Rp{{ number_format($produk->harga_normal, 0, ',', '.') }}</span>
            @endif
            <span class="font-bold">Rp{{ number_format($produk->harga, 0, ',', '.') }}</span>
            <span class="text-slate-500">/ {{ $produk->satuan }}</span>
        </p>

        @if ($produk->is_surplus)
            <div class="flex flex-wrap items-center gap-2">
                <span
                    class="rounded-md bg-yellow-100 px-2 py-0.5 text-xs font-semibold text-yellow-800">{{ $produk->labelAlasan() }}</span>
                @if ($produk->sisaWaktu())
                    <span class="text-xs text-slate-500">Sisa {{ $produk->sisaWaktu() }}</span>
                @endif
            </div>
        @endif

        <p class="truncate text-xs text-slate-500">
            {{ $petani->namaPublik() }}@if ($wilayah)
                &middot; {{ $wilayah }}
            @endif
        </p>
    </div>
</a>
