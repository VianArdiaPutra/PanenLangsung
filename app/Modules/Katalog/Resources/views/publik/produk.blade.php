@extends('layouts.public')

@section('title', $produk->nama)

@section('breadcrumb')
    <x-breadcrumb :items="[
        [
            'label' => $produk->is_surplus ? 'Diskon Panen' : 'Pasar Tani',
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
            <p class="font-bold">Rp {{ number_format($produk->harga, 0, ',', '.') }} <span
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

    <div class="mx-auto max-w-screen-2xl px-4 pb-10 pt-4">
        @if ($berhasil = session('pesanan_berhasil'))
            <div data-gulir role="status"
                class="mb-5 flex scroll-mt-24 items-start gap-3.5 rounded-2xl border border-green-300 bg-green-50 p-4 shadow-sm">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-green-700 text-white">
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd"
                            d="M16.704 5.29a1 1 0 010 1.42l-7.25 7.25a1 1 0 01-1.414 0l-3.25-3.25a1 1 0 011.414-1.42l2.543 2.543 6.543-6.543a1 1 0 011.414 0z"
                            clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-bold text-green-950">Pesanan berhasil dibuat</p>
                    <p class="mt-0.5 text-sm text-green-900">
                        <strong class="font-semibold">{{ $berhasil['nama'] }}</strong>
                        &middot;
                        <strong class="font-semibold">{{ number_format($berhasil['jumlah'], 0, ',', '.') }}
                            {{ $berhasil['satuan'] }}</strong>
                        &middot;
                        <strong class="font-semibold">Rp
                            {{ number_format($berhasil['total_harga'], 0, ',', '.') }}</strong>
                    </p>
                    <p class="mt-1 text-xs text-green-800">Menunggu konfirmasi petani.</p>
                </div>
                <button type="button" onclick="this.closest('[role=status]').remove()" aria-label="Tutup pemberitahuan"
                    class="rounded-lg p-1 text-green-700 transition hover:bg-green-100 hover:text-green-900">
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path
                            d="M6.28 5.22a.75.75 0 00-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 101.06 1.06L10 11.06l3.72 3.72a.75.75 0 101.06-1.06L11.06 10l3.72-3.72a.75.75 0 00-1.06-1.06L10 8.94 6.28 5.22z" />
                    </svg>
                </button>
            </div>
        @elseif (session('status'))
            <div data-gulir
                class="mb-4 scroll-mt-24 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800">
                {{ session('status') }}
            </div>
        @endif

        <x-ringkasan-error />

        @unless ($tayang)
            <div class="mb-4 rounded-xl bg-slate-100 px-4 py-3 text-sm text-slate-700">
                Produk ini sedang tidak tayang di Pasar Tani. Halaman ini hanya dapat dibuka oleh pemilik produk dan admin.
            </div>
        @endunless

        {{-- Tiga kolom di desktop: foto | info | kotak pesanan (menempel). Tablet: foto | info, pesanan di bawah. --}}
        <div class="grid gap-8 md:grid-cols-[22rem_minmax(0,1fr)] lg:grid-cols-[26rem_minmax(0,1fr)_22rem]">
            <div class="h-fit overflow-hidden rounded-2xl bg-slate-100">
                @if ($produk->fotoUrl())
                    <img src="{{ $produk->fotoUrl() }}" alt="{{ $produk->nama }}" class="aspect-[5/4] w-full object-cover">
                @else
                    <div class="aspect-[5/4] w-full"></div>
                @endif
            </div>

            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    @if ($produk->is_surplus)
                        <span class="rounded-full bg-yellow-100 px-2.5 py-0.5 text-xs font-bold text-yellow-800">Diskon
                            Panen -{{ $produk->diskonPersen() }}%</span>
                        <span
                            class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600">{{ $produk->labelAlasan() }}</span>
                    @endif
                    <span class="text-xs text-slate-500">{{ $produk->kategori->nama }}</span>
                </div>

                <h1 class="mt-3 text-2xl font-bold">{{ $produk->nama }}</h1>

                <p class="mt-2">
                    @if ($produk->is_surplus && $produk->harga_normal)
                        <span class="mr-1 text-sm text-slate-400 line-through">Rp
                            {{ number_format($produk->harga_normal, 0, ',', '.') }}</span>
                    @endif
                    <span class="text-xl font-bold text-green-800">Rp
                        {{ number_format($produk->harga, 0, ',', '.') }}</span>
                    <span class="text-sm text-slate-500">/ {{ $produk->satuan }}</span>
                </p>

                <dl class="mt-5 grid grid-cols-2 gap-x-6 gap-y-4 border-t border-slate-200 pt-5 text-sm">
                    <div>
                        <dt class="text-xs text-slate-500">Stok tersedia</dt>
                        <dd class="font-semibold">{{ number_format($produk->stok_tersedia, 0, ',', '.') }}
                            {{ $produk->satuan }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Tanggal panen</dt>
                        <dd class="font-semibold">{{ $produk->tanggal_panen?->translatedFormat('j F Y') ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Serah terima</dt>
                        <dd class="font-semibold">{{ $labelMetode }}</dd>
                    </div>
                    @if ($produk->is_surplus && $produk->batas_segar)
                        <div>
                            <dt class="text-xs text-slate-500">Batas segar</dt>
                            <dd class="font-semibold">{{ $produk->batas_segar->translatedFormat('j M Y, H.i') }}
                                @if ($produk->sisaWaktu())
                                    <span class="block text-xs font-normal text-slate-500">Sisa
                                        {{ $produk->sisaWaktu() }}</span>
                                @endif
                            </dd>
                        </div>
                    @endif
                </dl>

                @if ($produk->deskripsi)
                    <div class="mt-5 border-t border-slate-200 pt-5">
                        <p class="text-xs text-slate-500">Deskripsi</p>
                        <p class="mt-1 whitespace-pre-line text-sm text-slate-700">{{ $produk->deskripsi }}</p>
                    </div>
                @endif

                {{-- Ringkasan petani: hanya nama dan wilayah, tanpa kontak --}}
                <a href="{{ route('petani.publik', $petani) }}"
                    class="mt-5 flex items-center gap-3 border-t border-slate-200 pt-5">
                    @if ($petani->fotoProfilUrl())
                        <img src="{{ $petani->fotoProfilUrl() }}" alt=""
                            class="h-10 w-10 shrink-0 rounded-full bg-slate-100 object-cover">
                    @else
                        <div
                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-green-50 text-sm font-bold text-green-800">
                            {{ \Illuminate\Support\Str::of($petani->namaPublik())->substr(0, 1)->upper() }}
                        </div>
                    @endif
                    <div class="min-w-0">
                        <p class="text-xs text-slate-500">Dijual oleh</p>
                        <p class="truncate text-sm font-semibold">{{ $petani->namaPublik() }}@if ($wilayah)
                                &middot; {{ $wilayah }}
                            @endif
                        </p>
                    </div>
                </a>
            </div>

            {{-- Kotak pesanan: kolom kanan, menempel saat digulir di desktop --}}
            <div class="md:col-span-2 lg:col-span-1 lg:sticky lg:top-24 lg:self-start">
                <div id="pesan" class="scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-5">
                    @if ($mode === 'tamu')
                        <h2 class="text-sm font-bold">Ingin memesan produk ini?</h2>
                        <p class="mt-1 text-xs text-slate-600">Masuk atau daftar terlebih dahulu untuk membuat pesanan.
                        </p>
                        <div class="mt-4 flex gap-3">
                            <a href="{{ route('login') }}"
                                class="rounded-xl bg-green-800 px-5 py-2.5 text-sm font-semibold text-white transition duration-200 hover:bg-green-900">Masuk</a>
                            <a href="{{ route('register') }}"
                                class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-700 transition duration-200 hover:bg-slate-50">Daftar</a>
                        </div>
                    @elseif ($mode === 'pemilik')
                        <h2 class="text-sm font-bold">Ini produk Anda</h2>
                        <p class="mt-1 text-xs text-slate-600">Anda tidak dapat memesan produk dari lapak sendiri.</p>
                        <a href="{{ route('petani.produk.edit', $produk) }}"
                            class="mt-4 inline-block rounded-xl bg-green-800 px-5 py-2.5 text-sm font-semibold text-white transition duration-200 hover:bg-green-900">
                            Kelola Produk Ini
                        </a>
                    @elseif ($mode === 'admin')
                        <p class="text-sm text-slate-600">Akun admin tidak dapat membuat pesanan.</p>
                    @else
                        <h2 class="mb-4 text-sm font-bold">Atur pesanan</h2>
                        <form method="POST" action="{{ route('pesanan.store') }}" data-form-pesanan
                            data-harga="{{ $produk->harga }}" data-nama="{{ $produk->nama }}"
                            data-satuan="{{ $produk->satuan }}"
                            data-konfirmasi="Kirim pesanan **1 {{ $produk->satuan }} {{ $produk->nama }}** ke petani?"
                            data-konfirmasi-judul="Kirim pesanan" data-konfirmasi-tombol="Kirim Pesanan" class="space-y-4">
                            @csrf
                            <input type="hidden" name="produk_id" value="{{ $produk->id }}">

                            <x-field label="Jumlah ({{ $produk->satuan }})" name="jumlah" type="number"
                                min="1" max="{{ $produk->stok_tersedia }}" step="1" inputmode="numeric"
                                value="1" data-jumlah required :bantuan="'Maksimal ' . $produk->stok_tersedia . ' ' . $produk->satuan . '.'" />

                            <x-field label="Catatan untuk petani (opsional)" name="catatan_pembeli" type="textarea"
                                rows="2" placeholder="Contoh: minta yang masih segar / jadwal ambil" />

                            <div class="flex items-center justify-between border-y border-slate-200 py-3">
                                <span class="text-sm text-slate-600">Estimasi total</span>
                                <span class="text-lg font-bold text-slate-900" data-total>Rp
                                    {{ number_format($produk->harga, 0, ',', '.') }}</span>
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
                        </form>
                    @endif
                </div>
            </div>
        </div>

        {{-- Produk serupa: kategori yang sama --}}
        @if ($serupa->isNotEmpty())
            <section class="mt-12 border-t border-slate-200 pt-8">
                <div class="flex items-end justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-bold">Produk serupa</h2>
                        <p class="mt-1 text-sm text-slate-600">Masih dalam kategori {{ $produk->kategori->nama }}.</p>
                    </div>
                    <a href="{{ route('etalase', ['kategori' => $produk->kategori_produk_id]) }}"
                        class="shrink-0 text-sm font-semibold text-slate-900 hover:underline">Lihat semua</a>
                </div>

                <div class="mt-5 grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5">
                    @foreach ($serupa as $p)
                        <x-kartu-produk :produk="$p" :dengan-stok="true" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
