@extends('layouts.dashboard')

@section('title', 'Manajemen Akun')
@section('judul', 'Manajemen Akun')
@section('subjudul', 'Awasi akun pengguna dan nonaktifkan aktivitas mencurigakan tanpa menghapus riwayat transaksi.')
@section('isi_penuh', '1')

@section('content')
    @php
        $adminId = auth()->id();
        $tabPeran = [
            'semua' => ['Semua', $hitung['semua']],
            'konsumen' => ['Konsumen', $hitung['konsumen']],
            'petani' => ['Petani', $hitung['petani']],
            'distributor' => ['Distributor', $hitung['distributor']],
            'admin' => ['Admin', $hitung['admin']],
        ];
        $labelPeran = [
            'konsumen' => 'Konsumen',
            'petani' => 'Petani',
            'distributor' => 'Distributor',
            'admin' => 'Admin',
        ];
    @endphp

    <div class="flex min-h-0 flex-1 flex-col">
        {{-- Tab peran (tetap di atas) --}}
        <nav class="flex shrink-0 gap-6 overflow-x-auto overflow-y-hidden text-sm shadow-[inset_0_-1px_0_#e2e8f0]">
            @foreach ($tabPeran as $kunci => [$label, $jumlah])
                @php
                    $tujuan = route(
                        'admin.akun.index',
                        array_filter([
                            'peran' => $kunci === 'semua' ? null : $kunci,
                            'status' => $status !== '' ? $status : null,
                            'q' => $cari !== '' ? $cari : null,
                        ]),
                    );
                @endphp
                <a href="{{ $tujuan }}"
                    class="shrink-0 border-b-2 pb-3 transition duration-200 {{ $peran === $kunci ? 'border-green-800 font-semibold text-slate-900' : 'border-transparent font-medium text-slate-500 hover:text-slate-900' }}">
                    {{ $label }}
                    <span class="ml-1 font-normal tabular-nums text-slate-400">{{ $jumlah }}</span>
                </a>
            @endforeach
        </nav>

        {{-- Toolbar filter (tetap di atas) --}}
        <form method="GET" action="{{ route('admin.akun.index') }}"
            class="mt-4 flex shrink-0 flex-col gap-3 sm:flex-row sm:items-center">
            @if ($peran !== 'semua')
                <input type="hidden" name="peran" value="{{ $peran }}">
            @endif

            <input type="search" name="q" value="{{ $cari }}"
                placeholder="Cari nama, nama toko/usaha, atau email..." aria-label="Cari akun"
                class="w-full flex-1 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">

            <select name="status" aria-label="Filter status akun" onchange="this.form.submit()"
                class="rounded-xl border border-slate-200 bg-white py-2 pl-3.5 pr-8 text-sm text-slate-700 focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">
                <option value="" @selected($status === '')>Semua status</option>
                <option value="aktif" @selected($status === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected($status === 'nonaktif')>Nonaktif</option>
            </select>

            <div class="flex items-center gap-2">
                <button type="submit"
                    class="rounded-xl bg-green-800 px-4 py-2 text-sm font-semibold text-white transition duration-200 hover:bg-green-900">
                    Cari
                </button>
                @if ($cari !== '' || $status !== '' || $peran !== 'semua')
                    <a href="{{ route('admin.akun.index') }}"
                        class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-600 transition duration-200 hover:bg-slate-50">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        {{-- Hanya daftar akun ini yang bisa di-scroll --}}
        @if ($daftarAkun->isEmpty())
            <div class="mt-4">
                <x-kartu>
                    <div class="p-10 text-center">
                        <p class="font-bold text-slate-900">Tidak ada akun yang cocok</p>
                        <p class="mt-1 text-sm text-slate-600">Coba ubah kata kunci pencarian atau filter status.</p>
                        <a href="{{ route('admin.akun.index') }}"
                            class="mt-4 inline-block rounded-xl bg-green-800 px-5 py-2.5 text-sm font-semibold text-white transition duration-200 hover:bg-green-900">
                            Reset Filter
                        </a>
                    </div>
                </x-kartu>
            </div>
        @else
            <div class="mt-4 flex min-h-0 flex-1 flex-col">
                {{-- Tampilan desktop: tabel bersih dengan header sticky --}}
                <div
                    class="hidden min-h-0 flex-1 flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white lg:flex">
                    <div class="min-h-0 flex-1 overflow-y-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                                <tr>
                                    <th class="sticky top-0 z-10 bg-slate-50 px-5 py-3.5 shadow-[inset_0_-1px_0_#e2e8f0]">
                                        Pengguna</th>
                                    <th class="sticky top-0 z-10 bg-slate-50 px-4 py-3.5 shadow-[inset_0_-1px_0_#e2e8f0]">
                                        Peran</th>
                                    <th class="sticky top-0 z-10 bg-slate-50 px-4 py-3.5 shadow-[inset_0_-1px_0_#e2e8f0]">
                                        Wilayah</th>
                                    <th class="sticky top-0 z-10 bg-slate-50 px-4 py-3.5 shadow-[inset_0_-1px_0_#e2e8f0]">
                                        Bergabung</th>
                                    <th class="sticky top-0 z-10 bg-slate-50 px-4 py-3.5 shadow-[inset_0_-1px_0_#e2e8f0]">
                                        Status</th>
                                    <th
                                        class="sticky top-0 z-10 bg-slate-50 px-5 py-3.5 text-right shadow-[inset_0_-1px_0_#e2e8f0]">
                                        Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($daftarAkun as $a)
                                    @php
                                        $namaUsaha = $a['nama_toko'] ?: $a['nama_usaha'];
                                        $adalahDiriSendiri = $a['id'] === $adminId;
                                        $adalahAdmin = $a['peran'] === 'admin';
                                    @endphp
                                    <tr class="transition duration-150 hover:bg-slate-50/70">
                                        <td class="px-5 py-3.5">
                                            <div class="flex items-start gap-3">
                                                @if ($a['foto_url'])
                                                    <img src="{{ $a['foto_url'] }}" alt="{{ $a['name'] }}"
                                                        loading="lazy"
                                                        class="mt-0.5 h-10 w-10 shrink-0 rounded-full bg-slate-100 object-cover">
                                                @else
                                                    <span
                                                        class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-green-50 text-sm font-bold text-green-800">
                                                        {{ \Illuminate\Support\Str::of($a['name'])->substr(0, 1)->upper() }}
                                                    </span>
                                                @endif

                                                <div class="min-w-0 leading-snug">
                                                    <a href="{{ route('admin.akun.show', $a['id']) }}"
                                                        class="block truncate font-semibold text-slate-900 hover:text-green-800 hover:underline">
                                                        {{ $a['name'] }}
                                                    </a>
                                                    @if ($namaUsaha)
                                                        <p class="mt-0.5 truncate text-xs font-medium text-slate-700">
                                                            {{ $namaUsaha }}
                                                        </p>
                                                    @endif
                                                    <p class="mt-0.5 truncate text-xs text-slate-500">{{ $a['email'] }}
                                                    </p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3.5 text-slate-700">
                                            {{ $labelPeran[$a['peran']] ?? ucfirst($a['peran']) }}
                                        </td>
                                        <td class="px-4 py-3.5 text-slate-600">
                                            {{ $a['wilayah'] ?? '-' }}
                                        </td>
                                        <td class="px-4 py-3.5 tabular-nums text-slate-500">
                                            {{ $a['bergabung'] }}
                                        </td>
                                        <td class="px-4 py-3.5">
                                            @if ($a['aktif'])
                                                <span
                                                    class="inline-flex items-center gap-1.5 text-xs font-semibold text-green-700">
                                                    <span class="h-2 w-2 rounded-full bg-green-600"></span>
                                                    Aktif
                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex items-center gap-1.5 text-xs font-semibold text-red-600">
                                                    <span class="h-2 w-2 rounded-full bg-red-500"></span>
                                                    Nonaktif
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-5 py-3.5 text-right">
                                            <div class="inline-flex items-center gap-3">
                                                <a href="{{ route('admin.akun.show', $a['id']) }}"
                                                    class="text-xs font-semibold text-green-800 hover:underline">
                                                    Detail
                                                </a>

                                                @if ($adalahDiriSendiri)
                                                    <span class="text-xs font-medium text-slate-400">Akun Anda</span>
                                                @elseif ($adalahAdmin)
                                                    <span class="text-xs font-medium text-slate-400">Terlindungi</span>
                                                @elseif ($a['aktif'])
                                                    <form method="POST"
                                                        action="{{ route('admin.akun.status', $a['id']) }}"
                                                        data-konfirmasi="Nonaktifkan akun **{{ $a['name'] }}** ({{ $a['email'] }})? Akun akan langsung keluar dari sesi, produknya disembunyikan dari etalase, dan tidak bisa bertransaksi baru. Riwayat pesanan dan ulasan tetap tersimpan."
                                                        data-konfirmasi-judul="Nonaktifkan akun"
                                                        data-konfirmasi-tombol="Ya, nonaktifkan" data-konfirmasi-bahaya>
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="aktif" value="0">
                                                        <button type="submit"
                                                            class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 transition duration-200 hover:border-red-200 hover:bg-red-50 hover:text-red-600">
                                                            Nonaktifkan
                                                        </button>
                                                    </form>
                                                @else
                                                    <form method="POST"
                                                        action="{{ route('admin.akun.status', $a['id']) }}"
                                                        data-konfirmasi="Aktifkan kembali akun **{{ $a['name'] }}** ({{ $a['email'] }})?"
                                                        data-konfirmasi-judul="Aktifkan akun"
                                                        data-konfirmasi-tombol="Ya, aktifkan">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="aktif" value="1">
                                                        <button type="submit"
                                                            class="rounded-lg border border-green-800 px-3 py-1.5 text-xs font-semibold text-green-800 transition duration-200 hover:bg-green-50">
                                                            Aktifkan
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Tampilan mobile/tablet: kartu bertumpuk --}}
                <div class="min-h-0 flex-1 space-y-3 overflow-y-auto pb-2 pr-1 lg:hidden">
                    @foreach ($daftarAkun as $a)
                        @php
                            $namaUsaha = $a['nama_toko'] ?: $a['nama_usaha'];
                            $adalahDiriSendiri = $a['id'] === $adminId;
                            $adalahAdmin = $a['peran'] === 'admin';
                        @endphp
                        <x-kartu>
                            <div class="space-y-3 p-4">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex min-w-0 items-start gap-3">
                                        @if ($a['foto_url'])
                                            <img src="{{ $a['foto_url'] }}" alt="{{ $a['name'] }}" loading="lazy"
                                                class="h-10 w-10 shrink-0 rounded-full bg-slate-100 object-cover">
                                        @else
                                            <span
                                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-green-50 text-sm font-bold text-green-800">
                                                {{ \Illuminate\Support\Str::of($a['name'])->substr(0, 1)->upper() }}
                                            </span>
                                        @endif

                                        <div class="min-w-0 leading-snug">
                                            <a href="{{ route('admin.akun.show', $a['id']) }}"
                                                class="block truncate font-semibold text-slate-900 hover:text-green-800">
                                                {{ $a['name'] }}
                                            </a>
                                            @if ($namaUsaha)
                                                <p class="mt-0.5 truncate text-xs font-medium text-slate-700">
                                                    {{ $namaUsaha }}</p>
                                            @endif
                                            <p class="mt-0.5 truncate text-xs text-slate-500">{{ $a['email'] }}</p>
                                        </div>
                                    </div>

                                    @if ($a['aktif'])
                                        <span
                                            class="inline-flex shrink-0 items-center gap-1.5 text-xs font-semibold text-green-700">
                                            <span class="h-2 w-2 rounded-full bg-green-600"></span>
                                            Aktif
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex shrink-0 items-center gap-1.5 text-xs font-semibold text-red-600">
                                            <span class="h-2 w-2 rounded-full bg-red-500"></span>
                                            Nonaktif
                                        </span>
                                    @endif
                                </div>

                                <div class="flex flex-wrap gap-x-4 gap-y-1 text-xs text-slate-600">
                                    <span>{{ $labelPeran[$a['peran']] ?? ucfirst($a['peran']) }}</span>
                                    <span>{{ $a['wilayah'] ?? 'Wilayah belum diisi' }}</span>
                                    <span class="tabular-nums text-slate-400">Bergabung {{ $a['bergabung'] }}</span>
                                </div>

                                <div class="flex items-center justify-between border-t border-slate-100 pt-3">
                                    <a href="{{ route('admin.akun.show', $a['id']) }}"
                                        class="text-xs font-semibold text-green-800 hover:underline">
                                        Lihat detail &amp; riwayat &rarr;
                                    </a>

                                    @if ($adalahDiriSendiri)
                                        <span class="text-xs font-medium text-slate-400">Akun Anda</span>
                                    @elseif ($adalahAdmin)
                                        <span class="text-xs font-medium text-slate-400">Terlindungi</span>
                                    @elseif ($a['aktif'])
                                        <form method="POST" action="{{ route('admin.akun.status', $a['id']) }}"
                                            data-konfirmasi="Nonaktifkan akun **{{ $a['name'] }}** ({{ $a['email'] }})? Akun akan langsung keluar dari sesi, produknya disembunyikan dari etalase, dan tidak bisa bertransaksi baru."
                                            data-konfirmasi-judul="Nonaktifkan akun"
                                            data-konfirmasi-tombol="Ya, nonaktifkan" data-konfirmasi-bahaya>
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="aktif" value="0">
                                            <button type="submit"
                                                class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-red-600 transition duration-200 hover:bg-red-50">
                                                Nonaktifkan
                                            </button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('admin.akun.status', $a['id']) }}"
                                            data-konfirmasi="Aktifkan kembali akun **{{ $a['name'] }}** ({{ $a['email'] }})?"
                                            data-konfirmasi-judul="Aktifkan akun" data-konfirmasi-tombol="Ya, aktifkan">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="aktif" value="1">
                                            <button type="submit"
                                                class="rounded-lg border border-green-800 px-3 py-1.5 text-xs font-semibold text-green-800 transition duration-200 hover:bg-green-50">
                                                Aktifkan
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </x-kartu>
                    @endforeach
                </div>

                {{-- Footer rentang & pagination (tetap di bawah) --}}
                <div
                    class="mt-3 flex shrink-0 flex-col items-center justify-between gap-2 text-xs text-slate-500 sm:flex-row">
                    <p class="tabular-nums">
                        Menampilkan
                        {{ number_format($daftarAkun->firstItem() ?? 0, 0, ',', '.') }}&ndash;{{ number_format($daftarAkun->lastItem() ?? 0, 0, ',', '.') }}
                        dari {{ number_format($daftarAkun->total(), 0, ',', '.') }} akun
                    </p>
                    @if ($daftarAkun->hasPages())
                        <div>{{ $daftarAkun->links() }}</div>
                    @endif
                </div>
            </div>
        @endif
    </div>
@endsection
