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

        $filterAktif = $cari !== '' || $kategoriId !== null || $metode !== '';

        // Semua kolom stok selebar nilai terpanjang di daftar yang tampil.
        $digitMaks = max(1, (int) $produk->map(fn($x) => strlen((string) $x->stok_tersedia))->max());
        $satuanMaks = max(2, (int) $produk->map(fn($x) => strlen($x->satuan))->max());
        $lebarKolom = "calc({$digitMaks}ch + {$satuanMaks}ch + 2.75rem)";
        $isiKanan = "calc({$satuanMaks}ch + 1.25rem)";
    @endphp

    <div class="flex min-h-0 flex-1 flex-col">
        {{-- Tab status (tetap di atas) --}}
        <nav
            class="flex shrink-0 gap-6 overflow-x-auto overflow-y-hidden text-sm shadow-[inset_0_-1px_0_#e2e8f0] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
            @foreach ($tab as $kunci => [$label, $jumlah])
                @php
                    $tujuan = route(
                        'petani.produk.index',
                        array_filter([
                            'status' => $kunci === 'semua' ? null : $kunci,
                            'q' => $cari !== '' ? $cari : null,
                            'kategori' => $kategoriId,
                            'metode' => $metode !== '' ? $metode : null,
                        ]),
                    );
                @endphp
                <a href="{{ $tujuan }}"
                    class="shrink-0 border-b-2 pb-3 transition duration-200 {{ $status === $kunci ? 'border-green-800 font-semibold text-slate-900' : 'border-transparent font-medium text-slate-500 hover:text-slate-900' }}">
                    {{ $label }}
                    <span class="ml-1 font-normal tabular-nums text-slate-400">{{ $jumlah }}</span>
                </a>
            @endforeach
        </nav>

        {{-- Toolbar pencarian & filter (tetap di atas) --}}
        <form method="GET" action="{{ route('petani.produk.index') }}"
            class="mt-3 flex shrink-0 flex-col gap-3 lg:flex-row lg:items-center">
            @if ($status !== 'semua')
                <input type="hidden" name="status" value="{{ $status }}">
            @endif

            <input type="search" name="q" value="{{ $cari }}" placeholder="Cari nama produk..."
                aria-label="Cari produk"
                class="w-full flex-1 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">

            <div class="flex flex-wrap items-center gap-2">
                <x-filter-pilih name="kategori" label="Filter kategori" :value="$kategoriId" :opsi="['' => 'Semua kategori'] + $daftarKategori" />

                <x-filter-pilih name="metode" label="Filter metode pengiriman" :value="$metode" rata-kanan
                    :opsi="[
                        '' => 'Semua metode',
                        'ambil_sendiri' => 'Ambil sendiri',
                        'diantar_penjual' => 'Diantar penjual',
                        'keduanya' => 'Ambil sendiri / Diantar',
                    ]" />

                <button type="submit"
                    class="rounded-xl bg-green-800 px-4 py-2 text-sm font-semibold text-white transition duration-200 hover:bg-green-900">
                    Cari
                </button>

                @if ($filterAktif || $status !== 'semua')
                    <a href="{{ route('petani.produk.index') }}"
                        class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-600 transition duration-200 hover:bg-slate-50">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        {{-- Hanya daftar produk ini yang bisa di-scroll --}}
        <div class="mt-3 min-h-0 flex-1 overflow-y-auto pr-1">
            <div class="pb-20" data-daftar-produk>
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
                    <div class="divide-y divide-slate-100">
                        @forelse ($produk as $p)
                            @php
                                $tayang = $p->statusTayang() === 'tayang';
                                $dibekukan = $p->diturunkanAdmin();

                                [$labelStatus, $warnaStatus] = match (true) {
                                    $dibekukan => ['Dibekukan Admin', 'text-red-600'],
                                    !$p->aktif => ['Tidak tayang', 'text-slate-500'],
                                    $p->lewatBatasSegar() => ['Lewat batas segar', 'text-red-600'],
                                    $p->stok_tersedia < 1 => ['Stok habis', 'text-red-600'],
                                    default => ['Tayang', 'text-green-600'],
                                };
                            @endphp

                            <div class="flex flex-col gap-3 px-4 py-3 lg:flex-row lg:items-center">
                                {{-- Foto dan keterangan (diredupkan bila tidak tayang) --}}
                                <div class="flex min-w-0 flex-1 items-center gap-3.5 {{ $tayang ? '' : 'opacity-60' }}">
                                    <a href="{{ route('produk.show', $p) }}" class="shrink-0">
                                        @if ($p->fotoUrl())
                                            <img src="{{ $p->fotoUrl() }}" alt="{{ $p->nama }}" loading="lazy"
                                                class="h-16 w-16 rounded-xl bg-slate-100 object-cover transition duration-200 hover:opacity-90">
                                        @else
                                            <div
                                                class="flex h-16 w-16 items-center justify-center rounded-xl bg-red-50 text-xl font-bold text-red-700 transition duration-200 hover:opacity-90">
                                                {{ \Illuminate\Support\Str::of($p->nama)->substr(0, 1)->upper() }}
                                            </div>
                                        @endif
                                    </a>

                                    <div class="min-w-0 space-y-0.5">
                                        <div class="flex flex-wrap items-center gap-x-2.5 gap-y-0.5">
                                            <span
                                                class="inline-flex items-center gap-1.5 text-xs font-semibold {{ $warnaStatus }}">
                                                <span class="h-2 w-2 shrink-0 rounded-full bg-current"
                                                    aria-hidden="true"></span>
                                                {{ $labelStatus }}
                                            </span>

                                            @if ($p->is_surplus)
                                                <span class="text-slate-300">&middot;</span>
                                                <span
                                                    class="inline-flex items-center gap-1.5 text-xs font-semibold text-amber-500">
                                                    <span class="h-2 w-2 shrink-0 rounded-full bg-current"
                                                        aria-hidden="true"></span>
                                                    Diskon Panen {{ $p->diskonPersen() }}%
                                                </span>
                                            @endif
                                        </div>

                                        <h2 class="truncate font-bold text-slate-900">
                                            <a href="{{ route('produk.show', $p) }}"
                                                class="transition duration-200 hover:text-green-800 hover:underline">
                                                {{ $p->nama }}
                                            </a>
                                        </h2>

                                        <p class="text-sm">
                                            @if ($p->is_surplus && $p->harga_normal)
                                                <span
                                                    class="text-slate-400 line-through">Rp{{ number_format($p->harga_normal, 0, ',', '.') }}</span>
                                            @endif
                                            <span
                                                class="font-bold text-slate-900">Rp{{ number_format($p->harga, 0, ',', '.') }}</span>
                                            <span class="text-slate-500">/ {{ $p->satuan }}</span>
                                        </p>

                                        <p class="text-xs text-slate-500">
                                            {{ $p->kategori->nama }}
                                            @if ($p->is_surplus && $p->batas_segar)
                                                <span class="mx-1 text-slate-300">&middot;</span>
                                                Batas segar: {{ $p->batas_segar->translatedFormat('j M, H.i') }}
                                            @endif
                                        </p>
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
                                        <label for="stok-{{ $p->id }}"
                                            class="mr-2 text-sm text-slate-500">Stok</label>
                                        <div class="relative" style="width: {{ $lebarKolom }}">
                                            <input id="stok-{{ $p->id }}" type="number" name="stok_tersedia"
                                                min="0" step="1" inputmode="numeric"
                                                value="{{ $p->stok_tersedia }}" style="padding-right: {{ $isiKanan }}"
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
                                            class="text-xs font-medium text-green-700 transition-opacity duration-500">Stok
                                            berhasil diperbarui</p>
                                    @endif
                                    @if ($p->stok_tercadang > 0)
                                        <p class="text-xs text-amber-700">{{ $p->stok_tercadang }} {{ $p->satuan }}
                                            dicadangkan</p>
                                    @endif
                                </form>

                                {{-- Aksi --}}
                                <div class="flex shrink-0 items-center gap-4 text-sm font-semibold">
                                    @if (!$p->aktif && !$dibekukan)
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
                                    @endif

                                    <a href="{{ route('petani.produk.edit', $p) }}"
                                        class="text-green-800 hover:underline">Kelola Produk</a>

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
                                    <p class="font-bold text-slate-900">Belum ada produk</p>
                                    <p class="mt-1 text-sm text-slate-600">Tambahkan produk pertama agar tampil di Pasar
                                        Tani.</p>
                                    <a href="{{ route('petani.produk.create') }}"
                                        class="mt-4 inline-block rounded-xl bg-green-800 px-5 py-3 text-sm font-semibold text-white transition duration-200 hover:bg-green-900">
                                        Tambah Produk Pertama
                                    </a>
                                @else
                                    <p class="font-bold text-slate-900">Tidak ada produk yang cocok</p>
                                    <p class="mt-1 text-sm text-slate-600">Coba ubah kata kunci pencarian atau filter yang
                                        dipilih.</p>
                                    <a href="{{ route('petani.produk.index') }}"
                                        class="mt-4 inline-block rounded-xl bg-green-800 px-5 py-2.5 text-sm font-semibold text-white transition duration-200 hover:bg-green-900">
                                        Reset Filter
                                    </a>
                                @endif
                            </div>
                        @endforelse
                    </div>
                </div>

                @if ($produk->isNotEmpty())
                    <div class="mt-4 flex flex-col items-center gap-2">
                        @if ($adaLagi)
                            <a href="{{ request()->fullUrlWithQuery(['batas' => $batas + 30]) }}" data-muat-produk
                                class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition duration-200 hover:border-green-800 hover:text-green-800">
                                Muat lebih banyak
                            </a>
                        @endif
                        <p class="text-xs tabular-nums text-slate-400">
                            Menampilkan {{ number_format($produk->count(), 0, ',', '.') }} dari
                            {{ number_format($totalTab, 0, ',', '.') }} produk
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <a href="{{ route('petani.produk.create') }}"
        class="fixed bottom-20 right-6 z-30 rounded-full bg-green-800 px-5 py-3 text-sm font-bold text-white shadow-lg transition duration-200 hover:bg-green-900 md:bottom-6">
        + Tambah Produk
    </a>
@endsection

@push('scripts')
    <script>
        (() => {
            document.addEventListener('click', async (e) => {
                const tombol = e.target.closest('[data-muat-produk]');
                if (!tombol) return;

                e.preventDefault();
                const wadah = document.querySelector('[data-daftar-produk]');
                if (!wadah) return;

                const teksAsli = tombol.textContent;
                tombol.textContent = 'Memuat...';
                tombol.classList.add('pointer-events-none', 'opacity-60');

                try {
                    const res = await fetch(tombol.href, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                    });
                    if (!res.ok) throw new Error('Gagal memuat');

                    const doc = new DOMParser().parseFromString(await res.text(), 'text/html');
                    const isiBaru = doc.querySelector('[data-daftar-produk]');
                    if (isiBaru) {
                        wadah.innerHTML = isiBaru.innerHTML;
                    } else {
                        window.location.href = tombol.href;
                    }
                } catch {
                    tombol.textContent = teksAsli;
                    tombol.classList.remove('pointer-events-none', 'opacity-60');
                    window.location.href = tombol.href;
                }
            });
        })();
    </script>
@endpush
