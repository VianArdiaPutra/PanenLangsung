@extends('layouts.dashboard')

@section('title', 'Dashboard Admin')
@section('judul', 'Dashboard Admin')
@section('subjudul', 'Ringkasan aktivitas platform, kualitas katalog, dan moderasi ' . config('app.name') . '.')

@section('content')
    @php
        $totalAkun = max(1, (int) $akun['total']);
        $daftarPeran = [
            'konsumen' => 'Konsumen',
            'petani' => 'Petani',
            'distributor' => 'Distributor (B2B)',
            'admin' => 'Admin',
        ];
    @endphp

    <div class="space-y-6">
        {{-- 4 KPI Utama --}}
        <div class="grid grid-cols-2 gap-4 xl:grid-cols-4">
            <x-kartu>
                <div class="p-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Pengguna Terdaftar</p>
                    <p class="mt-2 text-3xl font-bold tabular-nums text-slate-900">
                        {{ number_format($akun['total'], 0, ',', '.') }}
                    </p>
                    <p class="mt-2 text-xs tabular-nums text-slate-500">
                        <span class="{{ $akun['aktif'] > 0 ? 'font-semibold text-green-700' : 'text-slate-500' }}">
                            {{ number_format($akun['aktif'], 0, ',', '.') }} aktif
                        </span>
                        <span class="mx-1 text-slate-300">&middot;</span>
                        <span class="{{ $akun['nonaktif'] > 0 ? 'font-semibold text-red-600' : 'text-slate-500' }}">
                            {{ number_format($akun['nonaktif'], 0, ',', '.') }} nonaktif
                        </span>
                    </p>
                </div>
            </x-kartu>

            <x-kartu>
                <div class="p-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Produk Tayang</p>
                    <p class="mt-2 text-3xl font-bold tabular-nums text-slate-900">
                        {{ number_format($katalog['tayang'], 0, ',', '.') }}
                    </p>
                    <p class="mt-2 text-xs tabular-nums text-slate-500">
                        <span
                            class="{{ $katalog['diskon_panen_aktif'] > 0 ? 'font-semibold text-amber-700' : 'text-slate-500' }}">
                            {{ number_format($katalog['diskon_panen_aktif'], 0, ',', '.') }} Diskon Panen aktif
                        </span>
                        <span class="mx-1 text-slate-300">&middot;</span>
                        <span
                            class="{{ $katalog['diturunkan_admin'] > 0 ? 'font-semibold text-red-600' : 'text-slate-500' }}">
                            {{ number_format($katalog['diturunkan_admin'], 0, ',', '.') }} dibekukan
                        </span>
                    </p>
                </div>
            </x-kartu>

            <x-kartu>
                <div class="p-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Pesanan Berjalan</p>
                    <p class="mt-2 text-3xl font-bold tabular-nums text-slate-900">
                        {{ number_format($transaksi['aktif'], 0, ',', '.') }}
                    </p>
                    <p class="mt-2 text-xs tabular-nums text-slate-500">
                        <span class="{{ $transaksi['selesai'] > 0 ? 'font-semibold text-green-700' : 'text-slate-500' }}">
                            {{ number_format($transaksi['selesai'], 0, ',', '.') }} selesai
                        </span>
                        <span class="mx-1 text-slate-300">&middot;</span>
                        <span
                            class="{{ $transaksi['batal_atau_tolak'] > 0 ? 'font-semibold text-red-600' : 'text-slate-500' }}">
                            {{ number_format($transaksi['batal_atau_tolak'], 0, ',', '.') }} batal/tolak
                        </span>
                    </p>
                </div>
            </x-kartu>

            <x-kartu>
                <div class="p-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Ulasan Pembeli</p>
                    <p class="mt-2 text-3xl font-bold tabular-nums text-slate-900">
                        {{ number_format($reputasi['total'], 0, ',', '.') }}
                    </p>
                    <p class="mt-2 text-xs tabular-nums text-slate-500">
                        @if ($reputasi['rata_rating'] !== null)
                            <span class="font-semibold text-amber-700">
                                Rata-rata {{ number_format($reputasi['rata_rating'], 1, ',', '.') }}
                            </span>
                        @else
                            <span class="text-slate-500">Belum ada rating</span>
                        @endif
                        <span class="mx-1 text-slate-300">&middot;</span>
                        <span
                            class="{{ $reputasi['disembunyikan'] > 0 ? 'font-semibold text-red-600' : 'text-slate-500' }}">
                            {{ number_format($reputasi['disembunyikan'], 0, ',', '.') }} disembunyikan
                        </span>
                    </p>
                </div>
            </x-kartu>
        </div>

        {{-- 2 Kolom Bawah: Komposisi Pengguna & Akses Cepat Moderasi --}}
        <div class="grid gap-6 lg:grid-cols-2">
            <x-kartu>
                <div class="p-4">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="text-base font-bold text-slate-900">Komposisi Pengguna per Peran</h2>
                        <span class="text-xs tabular-nums text-slate-500">Total
                            {{ number_format($akun['total'], 0, ',', '.') }}</span>
                    </div>

                    <div class="mt-5 space-y-4">
                        @foreach ($daftarPeran as $kunci => $label)
                            @php
                                $jumlah = (int) ($akun['per_peran'][$kunci] ?? 0);
                                $persen = $akun['total'] > 0 ? round(($jumlah / $totalAkun) * 100) : 0;
                            @endphp
                            <div>
                                <div class="flex items-center justify-between text-sm">
                                    <span class="font-medium text-slate-700">{{ $label }}</span>
                                    <span class="tabular-nums text-slate-600">
                                        <strong
                                            class="font-semibold text-slate-900">{{ number_format($jumlah, 0, ',', '.') }}</strong>
                                        <span class="text-xs text-slate-400">({{ $persen }}%)</span>
                                    </span>
                                </div>
                                <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full rounded-full bg-green-800" style="width: {{ $persen }}%;">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </x-kartu>

            <x-kartu>
                <div class="p-4">
                    <h2 class="text-base font-bold text-slate-900">Ringkasan Status &amp; Antrean Moderasi</h2>
                    <p class="mt-1 text-xs text-slate-500">Akses cepat ke area pengawasan akun, katalog, dan ulasan.</p>

                    <div class="mt-4 divide-y divide-slate-100">
                        <a href="{{ route('admin.akun.index') }}"
                            class="flex items-center justify-between gap-4 py-3.5 transition duration-200 hover:text-green-800">
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-slate-900">Manajemen Akun</p>
                                <p class="mt-0.5 text-xs tabular-nums text-slate-500">
                                    {{ number_format($akun['aktif'], 0, ',', '.') }} akun aktif &middot;
                                    <span class="{{ $akun['nonaktif'] > 0 ? 'font-semibold text-red-600' : '' }}">
                                        {{ number_format($akun['nonaktif'], 0, ',', '.') }} nonaktif
                                    </span>
                                </p>
                            </div>
                            <span class="shrink-0 text-xs font-semibold text-green-800">Kelola &rarr;</span>
                        </a>

                        <a href="{{ route('admin.produk.index') }}"
                            class="flex items-center justify-between gap-4 py-3.5 transition duration-200 hover:text-green-800">
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-slate-900">Moderasi Produk</p>
                                <p class="mt-0.5 text-xs tabular-nums text-slate-500">
                                    {{ number_format($katalog['diskon_panen_aktif'], 0, ',', '.') }} Diskon Panen aktif
                                    &middot;
                                    <span
                                        class="{{ $katalog['diturunkan_admin'] > 0 ? 'font-semibold text-red-600' : '' }}">
                                        {{ number_format($katalog['diturunkan_admin'], 0, ',', '.') }} dibekukan admin
                                    </span>
                                </p>
                            </div>
                            <span class="shrink-0 text-xs font-semibold text-green-800">Tinjau &rarr;</span>
                        </a>

                        <a href="{{ route('admin.ulasan.index') }}"
                            class="flex items-center justify-between gap-4 py-3.5 transition duration-200 hover:text-green-800">
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-slate-900">Moderasi Ulasan</p>
                                <p class="mt-0.5 text-xs tabular-nums text-slate-500">
                                    {{ number_format($reputasi['tampil'], 0, ',', '.') }} tampil publik &middot;
                                    <span class="{{ $reputasi['disembunyikan'] > 0 ? 'font-semibold text-red-600' : '' }}">
                                        {{ number_format($reputasi['disembunyikan'], 0, ',', '.') }} disembunyikan
                                    </span>
                                </p>
                            </div>
                            <span class="shrink-0 text-xs font-semibold text-green-800">Tinjau &rarr;</span>
                        </a>
                    </div>
                </div>
            </x-kartu>
        </div>
    </div>
@endsection
