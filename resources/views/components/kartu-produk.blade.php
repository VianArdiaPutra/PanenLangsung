{{-- Pemakaian: <x-kartu-produk :produk="$p" /> atau dengan baris stok: <x-kartu-produk :produk="$p" :dengan-stok="true" /> --}}
@props(['produk', 'denganStok' => false, 'rating' => null])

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
                <p class="text-xs text-slate-500">
                    {{ $produk->is_surplus ? 'Diskon Panen' : $produk->kategori?->nama }}</p>
            @elseif ($produk->is_surplus)
                <div class="flex flex-wrap items-center gap-2">
                    <span
                        class="rounded-md bg-yellow-100 px-2 py-0.5 text-xs font-semibold text-yellow-800">{{ $produk->labelAlasan() }}</span>
                    @if ($produk->sisaWaktu())
                        <span class="text-xs text-slate-500">Sisa {{ $produk->sisaWaktu() }}</span>
                    @endif
                </div>
            @endif

            <div class="flex items-center justify-between gap-2 text-xs text-slate-500">
                <p class="truncate">
                    {{ $petani->namaPublik() }}@if ($wilayah)
                        &middot; {{ $wilayah }}
                    @endif
                </p>

                @if ($rating)
                    <span class="inline-flex shrink-0 items-center gap-0.5 font-semibold text-slate-700"
                        title="Rating {{ number_format($rating['rata_rating'], 1, ',', '.') }} dari {{ $rating['jumlah_ulasan'] }} ulasan">
                        <svg class="h-3.5 w-3.5 text-amber-400" viewBox="0 0 20 20" fill="currentColor"
                            aria-hidden="true">
                            <path
                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292Z" />
                        </svg>
                        {{ number_format($rating['rata_rating'], 1, ',', '.') }}
                        <span class="font-normal text-slate-400">({{ $rating['jumlah_ulasan'] }})</span>
                    </span>
                @endif
            </div>
        </div>
    </div>
</a>
