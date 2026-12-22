{{-- Pemakaian: <x-kartu-produk :produk="$p" /> atau dengan baris stok: <x-kartu-produk :produk="$p" :dengan-stok="true" /> --}}
@props(['produk', 'denganStok' => false])

@php
    $petani = $produk->petani;
    $wilayah = $petani->kabupatenKota?->namaLengkap();
@endphp

<a href="{{ route('produk.show', $produk) }}"
    class="group flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white transition duration-200 hover:shadow-md">
    <div class="relative overflow-hidden bg-slate-100">
        @if ($produk->fotoUrl())
            <img src="{{ $produk->fotoUrl() }}" alt="{{ $produk->nama }}" loading="lazy"
                class="aspect-[4/3] w-full object-cover transition duration-200 group-hover:scale-105">
        @else
            <div class="aspect-[4/3] w-full"></div>
        @endif

        @if ($produk->is_surplus)
            <span
                class="absolute left-3 top-3 rounded-full bg-yellow-100 px-2.5 py-0.5 text-xs font-bold text-yellow-800 shadow-sm">-{{ $produk->diskonPersen() }}%</span>
        @endif
    </div>

    <div class="flex flex-1 flex-col p-4">
        <h3 class="truncate font-bold">{{ $produk->nama }}</h3>

        <p class="mt-1 text-sm">
            @if ($produk->is_surplus && $produk->harga_normal)
                <span class="text-slate-400 line-through">Rp
                    {{ number_format($produk->harga_normal, 0, ',', '.') }}</span>
            @endif
            <span class="font-bold">Rp {{ number_format($produk->harga, 0, ',', '.') }}</span>
            <span class="text-slate-500">/ {{ $produk->satuan }}</span>
        </p>

        <div class="mt-3 space-y-1.5 border-t border-slate-100 pt-3">
            @if ($denganStok)
                <p class="text-xs text-slate-500">Stok {{ number_format($produk->stok_tersedia, 0, ',', '.') }}
                    {{ $produk->satuan }} &middot;
                    {{ $produk->is_surplus ? 'Pojok Surplus' : $produk->kategori?->nama }}</p>
            @elseif ($produk->is_surplus)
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
    </div>
</a>
