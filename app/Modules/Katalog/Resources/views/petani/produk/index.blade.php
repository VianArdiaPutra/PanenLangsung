@extends('layouts.dashboard')

@section('title', 'Produk Saya')
@section('judul', 'Produk Saya')
@section('subjudul', 'Kelola produk reguler dan Diskon Panen milik lapak Anda.')
@section('isi_penuh', '1')

@section('content')
    @php
        $tab = [
            'semua' => ['Semua', $hitung['semua']],
            'tayang' => ['Tayang', $hitung['tayang']],
            'tidak-tayang' => ['Tidak tayang', $hitung['tidak-tayang']],
            'surplus' => ['Diskon Panen', $hitung['surplus']],
        ];

        // Semua kolom stok selebar nilai terpanjang di halaman ini.
        $daftar = collect($produk->items());
        $digitMaks = max(1, (int) $daftar->map(fn($x) => strlen((string) $x->stok_tersedia))->max());
        $satuanMaks = max(2, (int) $daftar->map(fn($x) => strlen($x->satuan))->max());
        $lebarKolom = "calc({$digitMaks}ch + {$satuanMaks}ch + 2.75rem)";
        $isiKanan = "calc({$satuanMaks}ch + 1.25rem)";
    @endphp

    <div class="flex min-h-0 flex-1 flex-col">
        {{-- Tab dan pencarian --}}
        <div class="mb-4 flex shrink-0 flex-wrap items-end gap-x-8 gap-y-3 border-b border-slate-200">
            <nav class="flex flex-wrap gap-x-6 text-sm">
                @foreach ($tab as $kunci => [$label, $jumlah])
                    @php
                        // Klik tab yang sedang aktif saat ada pencarian = hapus pencarian.
                        $reset = $status === $kunci && $cari !== '';
                        $tujuan = route(
                            'petani.produk.index',
                            array_filter([
                                'status' => $kunci === 'semua' ? null : $kunci,
                                'q' => $reset ? null : $cari,
                            ]),
                        );
                    @endphp
                    <a href="{{ $tujuan }}"
                        @if ($reset) title="Klik lagi untuk menampilkan semua produk" @endif
                        class="-mb-px border-b-2 pb-3 font-semibold transition duration-200 {{ $status === $kunci ? 'border-green-800 text-slate-900' : 'border-transparent text-slate-500 hover:text-slate-900' }}">
                        {{ $label }} <span class="font-normal text-slate-400">{{ $jumlah }}</span>
                    </a>
                @endforeach
            </nav>

            <form method="GET" action="{{ route('petani.produk.index') }}" class="min-w-[14rem] flex-1 pb-2">
                @if ($status !== 'semua')
                    <input type="hidden" name="status" value="{{ $status }}">
                @endif
                <input type="search" name="q" value="{{ $cari }}" placeholder="Cari produk..."
                    aria-label="Cari produk"
                    class="block w-full rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">
            </form>
        </div>

        {{-- Hanya daftar ini yang bisa digulir --}}
        <div class="min-h-0 flex-1 rounded-2xl border border-slate-200 bg-white p-3">
            <div class="h-full divide-y divide-slate-100 overflow-y-auto rounded-xl">
                @forelse ($produk as $p)
                    @php($tayang = $p->statusTayang() === 'tayang')

                    <div class="flex flex-col gap-4 px-3 py-4 lg:flex-row lg:items-center">
                        {{-- Foto dan keterangan (diredupkan bila tidak tayang) --}}
                        <div class="flex min-w-0 flex-1 items-center gap-4 {{ $tayang ? '' : 'opacity-60' }}">
                            <a href="{{ route('produk.show', $p) }}" class="shrink-0">
                                @if ($p->fotoUrl())
                                    <img src="{{ $p->fotoUrl() }}" alt="{{ $p->nama }}"
                                        class="h-20 w-20 rounded-xl bg-slate-100 object-cover transition duration-200 hover:opacity-90">
                                @else
                                    <div
                                        class="flex h-20 w-20 items-center justify-center rounded-xl bg-red-50 text-2xl font-bold text-red-700 transition duration-200 hover:opacity-90">
                                        {{ \Illuminate\Support\Str::of($p->nama)->substr(0, 1)->upper() }}
                                    </div>
                                @endif
                            </a>

                            <div class="min-w-0 space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h2 class="font-bold">
                                        <a href="{{ route('produk.show', $p) }}"
                                            class="transition duration-200 hover:text-green-800 hover:underline">
                                            {{ $p->nama }}
                                        </a>
                                    </h2>
                                    @if ($p->is_surplus)
                                        <span
                                            class="rounded-lg bg-yellow-100 px-2 py-0.5 text-xs font-semibold text-yellow-800">Diskon
                                            Panen {{ $p->diskonPersen() }}%</span>
                                    @endif
                                    @if ($p->lewatBatasSegar())
                                        <span
                                            class="rounded-lg bg-yellow-500 px-2 py-0.5 text-xs font-bold text-slate-900">Lewat
                                            batas segar</span>
                                    @endif
                                    @if (!$p->aktif)
                                        <span
                                            class="rounded-lg bg-slate-100 px-2 py-0.5 text-xs font-semibold text-slate-600">Tidak
                                            tayang</span>
                                    @elseif ($p->stok_tersedia < 1)
                                        <span
                                            class="rounded-lg bg-slate-100 px-2 py-0.5 text-xs font-semibold text-slate-600">Stok
                                            habis</span>
                                    @endif
                                </div>

                                <p class="text-sm text-slate-500">{{ $p->kategori->nama }}</p>

                                <p class="text-sm">
                                    @if ($p->is_surplus && $p->harga_normal)
                                        <span
                                            class="text-slate-400 line-through">Rp{{ number_format($p->harga_normal, 0, ',', '.') }}</span>
                                    @endif
                                    <span class="font-bold">Rp{{ number_format($p->harga, 0, ',', '.') }}</span>
                                    <span class="text-slate-500">/ {{ $p->satuan }}</span>
                                </p>

                                @if ($p->is_surplus && $p->batas_segar)
                                    <p class="text-xs text-slate-500">Batas segar:
                                        {{ $p->batas_segar->translatedFormat('j M, H.i') }}</p>
                                @endif
                            </div>
                        </div>

                        {{-- Stok cepat: klik kolom, tombol OK menggeser masuk, angka harus diubah dulu agar OK aktif --}}
                        <form method="POST" action="{{ route('petani.produk.stok', $p) }}"
                            class="group shrink-0 space-y-1" data-stok-form data-nama="{{ $p->nama }}"
                            data-satuan="{{ $p->satuan }}"
                            data-konfirmasi="Yakin sudah benar? Stok **{{ $p->nama }}** menjadi **{{ $p->stok_tersedia }} {{ $p->satuan }}**."
                            data-konfirmasi-judul="Simpan stok">
                            @csrf
                            @method('PATCH')
                            <div class="flex items-center">
                                <label for="stok-{{ $p->id }}" class="mr-2 text-sm text-slate-500">Stok</label>
                                <div class="relative" style="width: {{ $lebarKolom }}">
                                    <input id="stok-{{ $p->id }}" type="number" name="stok_tersedia" min="0"
                                        step="1" inputmode="numeric" value="{{ $p->stok_tersedia }}"
                                        style="padding-right: {{ $isiKanan }}"
                                        class="w-full rounded-xl border border-slate-200 py-2 pl-3 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">
                                    <span
                                        class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-sm text-slate-400">{{ $p->satuan }}</span>
                                </div>
                                <button type="submit" data-stok-ok disabled
                                    class="max-w-0 overflow-hidden whitespace-nowrap rounded-xl bg-green-800 px-0 py-2 text-sm font-semibold text-white opacity-0 transition-all duration-300 hover:bg-green-900 disabled:bg-slate-300 group-focus-within:ml-2 group-focus-within:max-w-24 group-focus-within:px-4 group-focus-within:opacity-100">
                                    OK
                                </button>
                            </div>
                            @if (session('stok_diperbarui') === $p->id)
                                <p data-gulir="tengah" data-hilang
                                    class="text-xs font-medium text-green-700 transition-opacity duration-500">Stok berhasil
                                    diperbarui</p>
                            @endif
                            @if ($p->stok_tercadang > 0)
                                <p class="text-xs text-amber-700">{{ $p->stok_tercadang }} {{ $p->satuan }} dicadangkan
                                </p>
                            @endif
                        </form>

                        {{-- Aksi --}}
                        <div class="flex shrink-0 items-center gap-4 text-sm font-semibold">
                            @unless ($p->aktif)
                                <form method="POST" action="{{ route('petani.produk.tayang', $p) }}"
                                    data-konfirmasi="Tayangkan **{{ $p->nama }}** di **Pasar Tani**?"
                                    data-konfirmasi-judul="Tayangkan produk">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="rounded-xl border border-green-800 px-4 py-2 text-green-800 transition duration-200 hover:bg-green-50">
                                        Tayangkan
                                    </button>
                                </form>
                            @endunless

                            <a href="{{ route('petani.produk.edit', $p) }}" class="text-green-800 hover:underline">Kelola
                                Produk</a>

                            <form method="POST" action="{{ route('petani.produk.destroy', $p) }}"
                                data-konfirmasi="Hapus produk **{{ $p->nama }}**? Produk akan hilang dari Pasar Tani dan **tidak bisa dikembalikan**."
                                data-konfirmasi-judul="Hapus produk" data-konfirmasi-tombol="Ya, hapus"
                                data-konfirmasi-bahaya>
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="p-10 text-center">
                        @if (!$adaProduk)
                            <p class="font-bold">Belum ada produk</p>
                            <p class="mt-1 text-sm text-slate-600">Tambahkan produk pertama agar tampil di Pasar Tani.</p>
                            <a href="{{ route('petani.produk.create') }}"
                                class="mt-4 inline-block rounded-xl bg-green-800 px-5 py-3 text-sm font-semibold text-white transition duration-200 hover:bg-green-900">
                                Tambah Produk Pertama
                            </a>
                        @else
                            <p class="font-bold">Tidak ada produk yang cocok</p>
                            <a href="{{ route('petani.produk.index') }}"
                                class="mt-2 inline-block text-sm font-semibold text-green-800 hover:underline">Reset
                                filter</a>
                        @endif
                    </div>
                @endforelse

                @if ($produk->hasPages())
                    <div class="p-3">{{ $produk->links() }}</div>
                @endif
            </div>
        </div>
    </div>

    <a href="{{ route('petani.produk.create') }}"
        class="fixed bottom-6 right-6 z-30 rounded-full bg-green-800 px-5 py-3 text-sm font-bold text-white shadow-lg transition duration-200 hover:bg-green-900">
        + Tambah Produk
    </a>
@endsection
