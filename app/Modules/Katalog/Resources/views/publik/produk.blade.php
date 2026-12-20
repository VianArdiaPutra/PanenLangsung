@extends('layouts.public')

@section('title', $produk->nama)

@section('breadcrumb')
    <x-breadcrumb :items="[
        [
            'label' => $produk->is_surplus ? 'Pojok Surplus' : 'Etalase',
            'url' => route($produk->is_surplus ? 'pojok-surplus' : 'etalase'),
        ],
        ['label' => $produk->nama],
    ]" />
@endsection

{{-- Bar aksi menempel di bawah layar (hanya HP) --}}
@section('aksi_bawah')
    <div class="flex items-center justify-between gap-3">
        <div>
            <p class="text-xs text-slate-500">Harga</p>
            <p class="font-bold">Rp{{ number_format($produk->harga, 0, ',', '.') }} <span
                    class="text-sm font-normal text-slate-500">/ {{ $produk->satuan }}</span></p>
        </div>

        @if ($mode === 'pembeli')
            <a href="#pesan" class="rounded-xl bg-green-800 px-6 py-3 text-sm font-semibold text-white">Pesan</a>
        @elseif ($mode === 'tamu')
            <a href="{{ route('login') }}" class="rounded-xl bg-green-800 px-5 py-3 text-sm font-semibold text-white">Masuk
                untuk Memesan</a>
        @elseif ($mode === 'pemilik')
            <a href="{{ route('petani.produk.edit', $produk) }}"
                class="rounded-xl bg-green-800 px-5 py-3 text-sm font-semibold text-white">Kelola Produk</a>
        @endif
    </div>
@endsection

@section('content')
    @php
        $petani = $produk->petani;
        $labelMetode =
            ['diantar_penjual' => 'Diantar penjual', 'ambil_sendiri' => 'Ambil sendiri (dijemput pembeli)'][
                $produk->metode
            ] ?? $produk->metode;
    @endphp

    <div class="mx-auto max-w-6xl px-4 pb-10 pt-4">
        @unless ($tayang)
            <div class="mb-4 rounded-xl bg-slate-100 px-4 py-3 text-sm text-slate-700">
                Produk ini sedang tidak tayang di etalase. Halaman ini hanya dapat dibuka oleh pemilik produk dan admin.
            </div>
        @endunless

        <div class="grid gap-6 md:grid-cols-2">
            <div class="h-fit rounded-2xl border border-slate-200 bg-white p-3">
                <div class="overflow-hidden rounded-xl bg-slate-100">
                    @if ($produk->fotoUrl())
                        <img src="{{ $produk->fotoUrl() }}" alt="{{ $produk->nama }}"
                            class="aspect-square w-full object-cover">
                    @else
                        <div class="aspect-square w-full"></div>
                    @endif
                </div>
            </div>

            <div class="space-y-4">
                <div class="space-y-2">
                    @if ($produk->is_surplus)
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-lg bg-yellow-500 px-2.5 py-1 text-xs font-bold text-slate-900">Pojok
                                Surplus -{{ $produk->diskonPersen() }}%</span>
                            <span
                                class="rounded-lg bg-yellow-100 px-2.5 py-1 text-xs font-semibold text-yellow-800">{{ $produk->labelAlasan() }}</span>
                        </div>
                    @endif

                    <h1 class="text-2xl font-bold md:text-3xl">{{ $produk->nama }}</h1>
                    <p class="text-sm text-slate-500">{{ $produk->kategori->nama }}</p>

                    <p>
                        @if ($produk->is_surplus && $produk->harga_normal)
                            <span
                                class="mr-2 text-slate-400 line-through">Rp{{ number_format($produk->harga_normal, 0, ',', '.') }}</span>
                        @endif
                        <span class="text-3xl font-bold">Rp{{ number_format($produk->harga, 0, ',', '.') }}</span>
                        <span class="text-slate-500">/ {{ $produk->satuan }}</span>
                    </p>
                </div>

                <x-kartu>
                    <dl class="grid grid-cols-2 gap-4 p-5 text-sm">
                        <div>
                            <dt class="text-slate-500">Stok tersedia</dt>
                            <dd class="font-semibold">{{ $produk->stok_tersedia }} {{ $produk->satuan }}</dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">Tanggal panen</dt>
                            <dd class="font-semibold">{{ $produk->tanggal_panen?->translatedFormat('j F Y') ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">Serah terima</dt>
                            <dd class="font-semibold">{{ $labelMetode }}</dd>
                        </div>
                        @if ($produk->is_surplus && $produk->batas_segar)
                            <div>
                                <dt class="text-slate-500">Batas segar</dt>
                                <dd class="font-semibold">{{ $produk->batas_segar->translatedFormat('j F Y, H.i') }}
                                    @if ($produk->sisaWaktu())
                                        <span class="block text-xs font-normal text-slate-500">Sisa
                                            {{ $produk->sisaWaktu() }}</span>
                                    @endif
                                </dd>
                            </div>
                        @endif
                    </dl>
                </x-kartu>

                @if ($produk->deskripsi)
                    <div>
                        <h2 class="font-bold">Deskripsi</h2>
                        <p class="mt-1 whitespace-pre-line text-sm text-slate-700">{{ $produk->deskripsi }}</p>
                    </div>
                @endif

                {{-- Ringkasan petani: hanya nama dan wilayah, tanpa kontak --}}
                <x-kartu>
                    <a href="{{ route('petani.publik', $petani) }}"
                        class="flex items-center gap-4 p-4 transition duration-200 hover:bg-slate-50">
                        @if ($petani->fotoProfilUrl())
                            <img src="{{ $petani->fotoProfilUrl() }}" alt=""
                                class="h-14 w-14 shrink-0 rounded-full bg-slate-100 object-cover">
                        @else
                            <div
                                class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-green-50 text-xl font-bold text-green-800">
                                {{ \Illuminate\Support\Str::of($petani->namaPublik())->substr(0, 1)->upper() }}
                            </div>
                        @endif
                        <div class="min-w-0">
                            <p class="text-xs text-slate-500">Dijual oleh</p>
                            <p class="truncate font-bold">{{ $petani->namaPublik() }}</p>
                            @if ($wilayah)
                                <p class="truncate text-sm text-slate-500">{{ $wilayah }}</p>
                            @endif
                        </div>
                    </a>
                </x-kartu>

                {{-- Area pemesanan --}}
                <x-kartu>
                    <div id="pesan" class="scroll-mt-24 p-5">
                        @if ($mode === 'tamu')
                            <h2 class="font-bold">Ingin memesan produk ini?</h2>
                            <p class="mt-1 text-sm text-slate-600">Masuk atau daftar terlebih dahulu untuk membuat pesanan.
                            </p>
                            <div class="mt-4 flex gap-3">
                                <a href="{{ route('login') }}"
                                    class="rounded-xl bg-green-800 px-5 py-2.5 text-sm font-semibold text-white transition duration-200 hover:bg-green-900">Masuk</a>
                                <a href="{{ route('register') }}"
                                    class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-700 transition duration-200 hover:bg-slate-50">Daftar</a>
                            </div>
                        @elseif ($mode === 'pemilik')
                            <h2 class="font-bold">Ini produk Anda</h2>
                            <p class="mt-1 text-sm text-slate-600">Anda tidak dapat memesan produk dari lapak sendiri.</p>
                            <a href="{{ route('petani.produk.edit', $produk) }}"
                                class="mt-4 inline-block rounded-xl bg-green-800 px-5 py-2.5 text-sm font-semibold text-white transition duration-200 hover:bg-green-900">
                                Kelola Produk Ini
                            </a>
                        @elseif ($mode === 'admin')
                            <p class="text-sm text-slate-600">Akun admin tidak dapat membuat pesanan.</p>
                        @else
                            <form data-form-pesanan data-harga="{{ $produk->harga }}" class="space-y-4">
                                <x-field label="Jumlah ({{ $produk->satuan }})" name="jumlah" type="number"
                                    min="1" max="{{ $produk->stok_tersedia }}" step="1" inputmode="numeric"
                                    value="1" data-jumlah required :bantuan="'Maksimal ' . $produk->stok_tersedia . ' ' . $produk->satuan . '.'" />

                                <div class="flex items-center justify-between rounded-xl bg-green-50 px-4 py-3">
                                    <span class="text-sm text-slate-600">Estimasi total</span>
                                    <span class="text-lg font-bold text-green-800"
                                        data-total>Rp{{ number_format($produk->harga, 0, ',', '.') }}</span>
                                </div>

                                <p class="text-xs text-slate-500">
                                    Serah terima: {{ $labelMetode }}. Pembayaran dan pengiriman disepakati langsung dengan
                                    petani.
                                    Kuota pesanan aktif Anda maksimal {{ auth()->user()->kuotaPesananAktif() }}.
                                </p>

                                <button type="submit" data-pesan-tombol
                                    class="w-full rounded-xl bg-green-800 px-5 py-3 text-sm font-semibold text-white transition duration-200 hover:bg-green-900 disabled:bg-slate-300">
                                    Buat Pesanan
                                </button>

                                <p data-pesan-info class="hidden rounded-xl bg-slate-100 px-4 py-3 text-sm text-slate-700">
                                    Fitur pemesanan akan diaktifkan pada tahap berikutnya.
                                </p>
                            </form>
                        @endif
                    </div>
                </x-kartu>
            </div>
        </div>
    </div>
@endsection
