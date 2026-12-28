@extends('layouts.dashboard')

@section('title', 'Moderasi Produk')
@section('judul', 'Moderasi Produk')
@section('subjudul', 'Tinjau produk tayang dan bekukan produk bermasalah tanpa memengaruhi pesanan aktif.')
@section('isi_penuh', '1')

@section('content')
    @php
        $tabDaftar = [
            'semua' => ['Semua', $hitung['semua']],
            'tayang' => ['Tayang', $hitung['tayang']],
            'surplus' => ['Diskon Panen', $hitung['surplus']],
            'diturunkan' => ['Dibekukan Admin', $hitung['diturunkan']],
            'nonaktif' => ['Nonaktif Petani', $hitung['nonaktif']],
        ];
    @endphp

    <div class="flex min-h-0 flex-1 flex-col">
        {{-- Tab status (tetap di atas) --}}
        <nav class="flex shrink-0 gap-6 overflow-x-auto overflow-y-hidden text-sm shadow-[inset_0_-1px_0_#e2e8f0]">
            @foreach ($tabDaftar as $kunci => [$label, $jumlah])
                @php
                    $tujuan = route(
                        'admin.produk.index',
                        array_filter([
                            'tab' => $kunci === 'semua' ? null : $kunci,
                            'kategori' => $kategoriId,
                            'q' => $cari !== '' ? $cari : null,
                        ]),
                    );
                @endphp
                <a href="{{ $tujuan }}"
                    class="shrink-0 border-b-2 pb-3 transition duration-200 {{ $tab === $kunci ? 'border-green-800 font-semibold text-slate-900' : 'border-transparent font-medium text-slate-500 hover:text-slate-900' }}">
                    {{ $label }}
                    <span class="ml-1 font-normal tabular-nums text-slate-400">{{ $jumlah }}</span>
                </a>
            @endforeach
        </nav>

        {{-- Toolbar filter (tetap di atas) --}}
        <form method="GET" action="{{ route('admin.produk.index') }}"
            class="mt-4 flex shrink-0 flex-col gap-3 sm:flex-row sm:items-center">
            @if ($tab !== 'semua')
                <input type="hidden" name="tab" value="{{ $tab }}">
            @endif

            <input type="search" name="q" value="{{ $cari }}"
                placeholder="Cari nama produk, toko, atau email petani..." aria-label="Cari produk"
                class="w-full flex-1 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">

            <select name="kategori" aria-label="Filter kategori" onchange="this.form.submit()"
                class="rounded-xl border border-slate-200 bg-white py-2 pl-3.5 pr-8 text-sm text-slate-700 focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">
                <option value="">Semua kategori</option>
                @foreach ($kategori as $id => $nama)
                    <option value="{{ $id }}" @selected((int) $kategoriId === (int) $id)>{{ $nama }}</option>
                @endforeach
            </select>

            <div class="flex items-center gap-2">
                <button type="submit"
                    class="rounded-xl bg-green-800 px-4 py-2 text-sm font-semibold text-white transition duration-200 hover:bg-green-900">
                    Cari
                </button>
                @if ($cari !== '' || $kategoriId || $tab !== 'semua')
                    <a href="{{ route('admin.produk.index') }}"
                        class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-600 transition duration-200 hover:bg-slate-50">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        {{-- Hanya daftar produk ini yang bisa di-scroll --}}
        @if ($daftarProduk->isEmpty())
            <div class="mt-4">
                <x-kartu>
                    <div class="p-10 text-center">
                        <p class="font-bold text-slate-900">Tidak ada produk yang cocok</p>
                        <p class="mt-1 text-sm text-slate-600">Coba ubah tab status, kategori, atau kata kunci pencarian.
                        </p>
                        <a href="{{ route('admin.produk.index') }}"
                            class="mt-4 inline-block rounded-xl bg-green-800 px-5 py-2.5 text-sm font-semibold text-white transition duration-200 hover:bg-green-900">
                            Reset Filter
                        </a>
                    </div>
                </x-kartu>
            </div>
        @else
            <div class="mt-4 flex min-h-0 flex-1 flex-col">
                <div class="min-h-0 flex-1 overflow-hidden rounded-2xl border border-slate-200 bg-white">
                    <div class="h-full divide-y divide-slate-100 overflow-y-auto">
                        @foreach ($daftarProduk as $p)
                            @php
                                $statusInfo = match (true) {
                                    $p['diturunkan_admin'] => ['Dibekukan Admin', 'text-red-600', 'bg-red-500'],
                                    !$p['petani_aktif'] => ['Akun Petani Nonaktif', 'text-red-600', 'bg-red-500'],
                                    $p['status_tayang'] === 'tayang' => ['Tayang', 'text-green-700', 'bg-green-600'],
                                    $p['status_tayang'] === 'nonaktif' => [
                                        'Nonaktif Petani',
                                        'text-slate-600',
                                        'bg-slate-400',
                                    ],
                                    $p['status_tayang'] === 'stok_habis' => [
                                        'Stok Habis',
                                        'text-slate-600',
                                        'bg-slate-400',
                                    ],
                                    default => ['Lewat Batas Segar', 'text-amber-700', 'bg-amber-500'],
                                };
                            @endphp
                            <div
                                class="grid gap-4 p-4 lg:grid-cols-[minmax(0,2fr)_minmax(0,1fr)_minmax(0,1fr)_auto] lg:items-center">
                                {{-- Zona 1: Produk --}}
                                <div class="flex min-w-0 items-start gap-3.5">
                                    <a href="{{ route('produk.show', $p['id']) }}" target="_blank" class="shrink-0">
                                        @if ($p['foto_url'])
                                            <img src="{{ $p['foto_url'] }}" alt="{{ $p['nama'] }}" loading="lazy"
                                                class="h-14 w-[4.5rem] rounded-lg bg-slate-100 object-cover">
                                        @else
                                            <div
                                                class="flex h-14 w-[4.5rem] items-center justify-center rounded-lg bg-slate-100 text-lg font-bold text-slate-400">
                                                {{ \Illuminate\Support\Str::of($p['nama'])->substr(0, 1)->upper() }}
                                            </div>
                                        @endif
                                    </a>

                                    <div class="min-w-0 flex-1">
                                        <div class="flex min-w-0 items-center gap-2">
                                            <a href="{{ route('produk.show', $p['id']) }}" target="_blank"
                                                class="min-w-0 truncate font-semibold text-slate-900 hover:text-green-800 hover:underline">
                                                {{ $p['nama'] }}
                                            </a>
                                            @if ($p['is_surplus'])
                                                <span
                                                    class="shrink-0 whitespace-nowrap rounded-md bg-amber-50 px-2 py-0.5 text-xs font-semibold tabular-nums text-amber-800 ring-1 ring-amber-200/80">
                                                    Diskon Panen -{{ $p['diskon_persen'] }}%
                                                </span>
                                            @endif
                                        </div>
                                        <p class="mt-0.5 truncate text-xs text-slate-500">
                                            {{ $p['petani_nama'] }} &middot; {{ $p['kategori_nama'] }}
                                        </p>
                                    </div>
                                </div>

                                {{-- Zona 2: Harga & Stok --}}
                                <div class="text-sm tabular-nums">
                                    <p class="font-semibold text-slate-900">
                                        @if ($p['is_surplus'] && $p['harga_normal'])
                                            <span class="mr-1 text-xs font-normal text-slate-400 line-through">
                                                Rp {{ number_format($p['harga_normal'], 0, ',', '.') }}
                                            </span>
                                        @endif
                                        Rp {{ number_format($p['harga'], 0, ',', '.') }}
                                        <span class="text-xs font-normal text-slate-500">/ {{ $p['satuan'] }}</span>
                                    </p>
                                    <p class="mt-0.5 text-xs text-slate-500">
                                        Stok: {{ number_format($p['stok_tersedia'], 0, ',', '.') }} {{ $p['satuan'] }}
                                        @if ($p['stok_tercadang'] > 0)
                                            <span class="ml-1 font-medium text-amber-700">
                                                &middot; Dicadangkan:
                                                {{ number_format($p['stok_tercadang'], 0, ',', '.') }}
                                            </span>
                                        @endif
                                    </p>
                                </div>

                                {{-- Zona 3: Status Tayang --}}
                                <div class="min-w-0">
                                    <span
                                        class="inline-flex items-center gap-1.5 text-xs font-semibold {{ $statusInfo[1] }}">
                                        <span class="h-2 w-2 rounded-full {{ $statusInfo[2] }}"></span>
                                        {{ $statusInfo[0] }}
                                    </span>
                                    @if ($p['diturunkan_admin'] && $p['alasan_moderasi'])
                                        <p class="mt-1 truncate text-xs text-slate-500"
                                            title="{{ $p['alasan_moderasi'] }}">
                                            {{ $p['alasan_moderasi'] }}
                                        </p>
                                    @endif
                                </div>

                                {{-- Zona 4: Aksi --}}
                                <div class="flex flex-wrap items-center gap-2 lg:justify-end">
                                    <a href="{{ route('produk.show', $p['id']) }}" target="_blank"
                                        class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-slate-600 transition duration-200 hover:bg-slate-100 hover:text-slate-900">
                                        Lihat
                                    </a>

                                    <a href="{{ route('admin.akun.index', ['q' => $p['petani_email']]) }}"
                                        class="rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs font-semibold text-green-800 transition duration-200 hover:bg-green-50">
                                        Lihat akun
                                    </a>

                                    @if ($p['diturunkan_admin'])
                                        <form method="POST" action="{{ route('admin.produk.pulihkan', $p['id']) }}"
                                            data-konfirmasi="Pulihkan produk **{{ $p['nama'] }}** milik {{ $p['petani_nama'] }}?"
                                            data-konfirmasi-judul="Pulihkan produk" data-konfirmasi-tombol="Ya, pulihkan">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="rounded-lg border border-green-800 px-3 py-1.5 text-xs font-semibold text-green-800 transition duration-200 hover:bg-green-50">
                                                Pulihkan
                                            </button>
                                        </form>
                                    @else
                                        <button type="button" data-modal-turunkan
                                            data-aksi="{{ route('admin.produk.turunkan', $p['id']) }}"
                                            data-nama="{{ $p['nama'] }}" data-petani="{{ $p['petani_nama'] }}"
                                            class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 transition duration-200 hover:border-red-200 hover:bg-red-50 hover:text-red-600">
                                            Bekukan
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Footer rentang & pagination (tetap di bawah) --}}
                <div
                    class="mt-3 flex shrink-0 flex-col items-center justify-between gap-2 text-xs text-slate-500 sm:flex-row">
                    <p class="tabular-nums">
                        Menampilkan
                        {{ number_format($daftarProduk->firstItem() ?? 0, 0, ',', '.') }}&ndash;{{ number_format($daftarProduk->lastItem() ?? 0, 0, ',', '.') }}
                        dari {{ number_format($daftarProduk->total(), 0, ',', '.') }} produk
                    </p>
                    @if ($daftarProduk->hasPages())
                        <div>{{ $daftarProduk->links() }}</div>
                    @endif
                </div>
            </div>
        @endif
    </div>

    {{-- Modal Bekukan Produk --}}
    <dialog id="modal-turunkan-produk"
        class="w-full max-w-md rounded-2xl border border-slate-200 p-0 shadow-xl backdrop:bg-slate-900/40">
        <form method="POST" id="form-turunkan-produk" class="space-y-4 p-6">
            @csrf
            @method('PATCH')

            <div>
                <h2 class="text-lg font-bold text-slate-900">Bekukan Produk</h2>
                <p class="mt-1 text-sm text-slate-600">
                    <strong id="modal-produk-nama" class="font-semibold text-slate-900"></strong>
                    oleh <span id="modal-produk-petani"></span>
                </p>
            </div>

            <div class="rounded-xl bg-slate-50 px-3.5 py-2.5 text-xs text-slate-600">
                Pesanan yang sudah masuk tetap berjalan aman. Produk tidak akan tampil di etalase dan petani tidak dapat
                menayangkannya kembali sampai dipulihkan admin.
            </div>

            <div>
                <label for="alasan-turunkan" class="block text-sm font-semibold text-slate-700">Alasan moderasi</label>
                <textarea id="alasan-turunkan" name="alasan_moderasi" rows="3" required minlength="5" maxlength="255"
                    placeholder="Contoh: Harga tidak wajar atau foto tidak sesuai produk."
                    class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800"></textarea>

                <div class="mt-2 flex flex-wrap gap-1.5">
                    @foreach (['Harga tidak wajar', 'Foto tidak sesuai produk', 'Duplikat atau spam'] as $saran)
                        <button type="button" data-saran-alasan="{{ $saran }}"
                            class="rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-xs text-slate-600 transition hover:border-green-800 hover:text-green-800">
                            {{ $saran }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-1">
                <button type="button" data-tutup-modal
                    class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                    Batal
                </button>
                <button type="submit"
                    class="rounded-xl bg-red-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-red-700">
                    Bekukan Produk
                </button>
            </div>
        </form>
    </dialog>
@endsection

@push('scripts')
    <script>
        (() => {
            const modal = document.getElementById('modal-turunkan-produk');
            const form = document.getElementById('form-turunkan-produk');
            const namaEl = document.getElementById('modal-produk-nama');
            const petaniEl = document.getElementById('modal-produk-petani');
            const alasanEl = document.getElementById('alasan-turunkan');
            if (!modal || !form) return;

            document.querySelectorAll('[data-modal-turunkan]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    form.action = btn.dataset.aksi;
                    namaEl.textContent = btn.dataset.nama;
                    petaniEl.textContent = btn.dataset.petani;
                    alasanEl.value = '';
                    modal.showModal();
                    alasanEl.focus();
                });
            });

            modal.querySelectorAll('[data-saran-alasan]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    alasanEl.value = btn.dataset.saranAlasan;
                    alasanEl.focus();
                });
            });

            modal.querySelectorAll('[data-tutup-modal]').forEach((btn) => {
                btn.addEventListener('click', () => modal.close());
            });
        })();
    </script>
@endpush
