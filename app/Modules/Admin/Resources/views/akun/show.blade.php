@extends('layouts.dashboard')

@section('title', 'Detail Akun — ' . $profil['name'])
@section('judul', 'Detail Akun')
@section('subjudul', $profil['peran'] === 'admin' ? 'Informasi profil akun administrator platform.' : 'Informasi profil
    dan riwayat transaksi akun untuk keperluan verifikasi admin.')
@section('menu_aktif', 'admin.akun.index')

@section('content')
    @php
        $adminId = auth()->id();
        $namaUsaha = $profil['nama_toko'] ?: $profil['nama_usaha'];
        $adalahDiriSendiri = $profil['id'] === $adminId;
        $adalahAdmin = $profil['peran'] === 'admin';
        $adalahPetani = $profil['peran'] === 'petani';
        $labelPeran =
            [
                'konsumen' => 'Konsumen',
                'petani' => 'Petani',
                'distributor' => 'Distributor (B2B)',
                'admin' => 'Admin',
            ][$profil['peran']] ?? ucfirst($profil['peran']);
    @endphp

    <div class="space-y-6">
        <a href="{{ route('admin.akun.index') }}" class="inline-block text-sm font-semibold text-green-800 hover:underline">
            &larr; Kembali ke Manajemen Akun
        </a>

        {{-- Kartu identitas akun --}}
        <x-kartu>
            <div class="p-5">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-start sm:justify-between">
                    <div class="flex items-start gap-4">
                        @if ($profil['foto_url'])
                            <img src="{{ $profil['foto_url'] }}" alt="{{ $profil['name'] }}"
                                class="h-16 w-16 shrink-0 rounded-full bg-slate-100 object-cover">
                        @else
                            <span
                                class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-green-50 text-2xl font-bold text-green-800">
                                {{ \Illuminate\Support\Str::of($profil['name'])->substr(0, 1)->upper() }}
                            </span>
                        @endif

                        <div class="min-w-0 leading-snug">
                            <div class="flex flex-wrap items-center gap-2.5">
                                <h2 class="text-xl font-bold text-slate-900">{{ $profil['name'] }}</h2>
                                @if ($profil['aktif'])
                                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-green-700">
                                        <span class="h-2 w-2 rounded-full bg-green-600"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-red-600">
                                        <span class="h-2 w-2 rounded-full bg-red-500"></span>
                                        Nonaktif
                                    </span>
                                @endif
                            </div>

                            @if ($namaUsaha)
                                <p class="mt-1 text-sm font-semibold text-slate-700">{{ $namaUsaha }}</p>
                            @endif

                            <p class="mt-0.5 text-sm text-slate-500">{{ $profil['email'] }}</p>
                            <p class="mt-1 text-xs text-slate-500">
                                {{ $labelPeran }} &middot; Bergabung {{ $profil['bergabung'] }}
                            </p>
                        </div>
                    </div>

                    <div class="flex shrink-0 flex-wrap items-center gap-2">
                        @if ($adalahPetani && $profil['aktif'])
                            <a href="{{ route('petani.publik', $profil['id']) }}" target="_blank"
                                class="rounded-xl border border-slate-200 px-3.5 py-2 text-xs font-semibold text-slate-700 transition duration-200 hover:bg-slate-50">
                                Lihat Lapak Publik
                            </a>
                        @elseif ($profil['peran'] === 'distributor' && $profil['aktif'])
                            <a href="{{ route('distributor.publik', $profil['id']) }}" target="_blank"
                                class="rounded-xl border border-slate-200 px-3.5 py-2 text-xs font-semibold text-slate-700 transition duration-200 hover:bg-slate-50">
                                Lihat Profil Mitra
                            </a>
                        @endif

                        @if ($adalahDiriSendiri)
                            <span class="rounded-xl bg-slate-100 px-3.5 py-2 text-xs font-medium text-slate-500">Akun
                                Anda</span>
                        @elseif ($adalahAdmin)
                            <span
                                class="rounded-xl bg-slate-100 px-3.5 py-2 text-xs font-medium text-slate-500">Terlindungi</span>
                        @elseif ($profil['aktif'])
                            <form method="POST" action="{{ route('admin.akun.status', $profil['id']) }}"
                                data-konfirmasi="Nonaktifkan akun **{{ $profil['name'] }}** ({{ $profil['email'] }})? Akun akan langsung keluar dari sesi, produknya disembunyikan dari etalase, dan tidak bisa bertransaksi baru."
                                data-konfirmasi-judul="Nonaktifkan akun" data-konfirmasi-tombol="Ya, nonaktifkan"
                                data-konfirmasi-bahaya>
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="aktif" value="0">
                                <button type="submit"
                                    class="rounded-xl border border-red-200 bg-red-50 px-4 py-2 text-xs font-semibold text-red-700 transition duration-200 hover:bg-red-100">
                                    Nonaktifkan Akun
                                </button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('admin.akun.status', $profil['id']) }}"
                                data-konfirmasi="Aktifkan kembali akun **{{ $profil['name'] }}** ({{ $profil['email'] }})?"
                                data-konfirmasi-judul="Aktifkan akun" data-konfirmasi-tombol="Ya, aktifkan">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="aktif" value="1">
                                <button type="submit"
                                    class="rounded-xl bg-green-800 px-4 py-2 text-xs font-semibold text-white transition duration-200 hover:bg-green-900">
                                    Aktifkan Akun
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                <dl class="mt-5 grid gap-4 border-t border-slate-100 pt-5 text-sm sm:grid-cols-2 lg:grid-cols-3">
                    <div>
                        <dt class="text-xs text-slate-500">Nomor HP</dt>
                        <dd class="mt-0.5 font-medium tabular-nums text-slate-900">{{ $profil['telepon'] ?: '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Wilayah</dt>
                        <dd class="mt-0.5 font-medium text-slate-900">{{ $profil['wilayah'] ?: '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Tautan Google Maps</dt>
                        <dd class="mt-0.5">
                            @if ($profil['tautan_maps'])
                                <a href="{{ $profil['tautan_maps'] }}" target="_blank" rel="noopener noreferrer"
                                    class="font-medium text-green-800 hover:underline">Buka lokasi &nearr;</a>
                            @else
                                <span class="text-slate-400">Belum diisi</span>
                            @endif
                        </dd>
                    </div>
                    <div class="sm:col-span-2 lg:col-span-3">
                        <dt class="text-xs text-slate-500">Alamat Lengkap</dt>
                        <dd class="mt-0.5 text-slate-700">{{ $profil['alamat_lengkap'] ?: '-' }}</dd>
                    </div>
                    @if ($profil['bio'])
                        <div class="sm:col-span-2 lg:col-span-3">
                            <dt class="text-xs text-slate-500">Bio / Deskripsi</dt>
                            <dd class="mt-0.5 whitespace-pre-line text-slate-700">{{ $profil['bio'] }}</dd>
                        </div>
                    @endif
                </dl>
            </div>
        </x-kartu>

        @if ($adalahAdmin)
            <x-kartu>
                <p class="p-4 text-sm text-slate-600">
                    Akun administrator digunakan untuk mengelola dan memoderasi platform sehingga tidak memiliki produk,
                    riwayat transaksi, maupun ulasan.
                </p>
            </x-kartu>
        @else
            {{-- Ringkasan aktivitas akun --}}
            <div class="grid grid-cols-2 gap-4 {{ $ringkasanProduk !== null ? 'lg:grid-cols-4' : 'lg:grid-cols-3' }}">
                <x-kartu>
                    <div class="p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Total Pesanan</p>
                        <p class="mt-1.5 text-2xl font-bold tabular-nums text-slate-900">
                            {{ number_format($ringkasanTransaksi['total'], 0, ',', '.') }}
                        </p>
                        <p class="mt-1 text-xs tabular-nums text-slate-500">
                            <span class="{{ $ringkasanTransaksi['selesai'] > 0 ? 'font-semibold text-green-700' : '' }}">
                                {{ $ringkasanTransaksi['selesai'] }} selesai
                            </span>
                            &middot;
                            <span
                                class="{{ $ringkasanTransaksi['batal_atau_tolak'] > 0 ? 'font-semibold text-red-600' : '' }}">
                                {{ $ringkasanTransaksi['batal_atau_tolak'] }} batal/tolak
                            </span>
                        </p>
                    </div>
                </x-kartu>

                <x-kartu>
                    <div class="p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Pesanan Aktif</p>
                        <p class="mt-1.5 text-2xl font-bold tabular-nums text-slate-900">
                            {{ number_format($ringkasanTransaksi['aktif'], 0, ',', '.') }}
                        </p>
                        <p class="mt-1 text-xs tabular-nums text-slate-500">
                            {{ $ringkasanTransaksi['sebagai_pembeli'] }} beli &middot;
                            {{ $ringkasanTransaksi['sebagai_petani'] }} jual
                        </p>
                    </div>
                </x-kartu>

                @if ($ringkasanProduk !== null)
                    <x-kartu>
                        <div class="p-4">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Produk Lapak</p>
                            <p class="mt-1.5 text-2xl font-bold tabular-nums text-slate-900">
                                {{ number_format($ringkasanProduk['total'], 0, ',', '.') }}
                            </p>
                            <p class="mt-1 text-xs tabular-nums text-slate-500">
                                <span class="{{ $ringkasanProduk['tayang'] > 0 ? 'font-semibold text-green-700' : '' }}">
                                    {{ $ringkasanProduk['tayang'] }} tayang
                                </span>
                                &middot;
                                <span
                                    class="{{ $ringkasanProduk['diturunkan_admin'] > 0 ? 'font-semibold text-red-600' : '' }}">
                                    {{ $ringkasanProduk['diturunkan_admin'] }} dibekukan
                                </span>
                            </p>
                        </div>
                    </x-kartu>
                @endif

                <x-kartu>
                    <div class="p-4">
                        @if ($adalahPetani)
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Reputasi &amp; Ulasan
                            </p>
                            <p class="mt-1.5 text-2xl font-bold tabular-nums text-slate-900">
                                @if ($ringkasanReputasi['rata_rating_diterima'] !== null)
                                    {{ number_format($ringkasanReputasi['rata_rating_diterima'], 1, ',', '.') }}
                                @else
                                    &mdash;
                                @endif
                            </p>
                            <p class="mt-1 text-xs tabular-nums text-slate-500">
                                {{ $ringkasanReputasi['ulasan_diterima'] }} diterima &middot;
                                {{ $ringkasanReputasi['ulasan_diberikan'] }} diberikan
                            </p>
                        @else
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Ulasan Diberikan</p>
                            <p class="mt-1.5 text-2xl font-bold tabular-nums text-slate-900">
                                {{ number_format($ringkasanReputasi['ulasan_diberikan'], 0, ',', '.') }}
                            </p>
                            <p class="mt-1 text-xs tabular-nums text-slate-500">
                                <span
                                    class="{{ $ringkasanReputasi['disembunyikan'] > 0 ? 'font-semibold text-red-600' : '' }}">
                                    {{ $ringkasanReputasi['disembunyikan'] }} disembunyikan admin
                                </span>
                            </p>
                        @endif
                    </div>
                </x-kartu>
            </div>

            {{-- Riwayat transaksi akun (read-only, 15 per halaman) --}}
            <div class="space-y-3">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Riwayat Transaksi</h2>
                    <p class="text-xs text-slate-500">Daftar seluruh pesanan yang melibatkan akun ini (hanya baca).</p>
                </div>

                @if ($riwayat->isEmpty())
                    <x-kartu>
                        <p class="p-8 text-center text-sm text-slate-500">Akun ini belum memiliki riwayat transaksi.</p>
                    </x-kartu>
                @else
                    <div class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white lg:block">
                        <table class="w-full text-left text-sm">
                            <thead
                                class="border-b border-slate-200 bg-slate-50/70 text-xs font-semibold uppercase tracking-wide text-slate-500">
                                <tr>
                                    <th class="px-5 py-3">Kode</th>
                                    <th class="px-4 py-3">Tanggal</th>
                                    <th class="px-4 py-3">Produk</th>
                                    <th class="px-4 py-3">Peran</th>
                                    <th class="px-4 py-3">Pihak Lain</th>
                                    <th class="px-4 py-3 text-right">Total</th>
                                    <th class="px-5 py-3 text-right">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($riwayat as $r)
                                    @php
                                        $warnaStatus = match ($r['status']) {
                                            'selesai' => 'text-green-700',
                                            'dibatalkan', 'ditolak' => 'text-red-600',
                                            default => 'text-amber-700',
                                        };
                                    @endphp
                                    <tr class="hover:bg-slate-50/70">
                                        <td class="px-5 py-3 font-mono text-xs font-semibold text-slate-900">
                                            {{ $r['kode'] }}
                                        </td>
                                        <td class="px-4 py-3 text-xs tabular-nums text-slate-500">{{ $r['tanggal'] }}</td>
                                        <td class="px-4 py-3">
                                            <p class="font-medium text-slate-900">{{ $r['nama_produk'] }}</p>
                                            <p class="text-xs tabular-nums text-slate-500">
                                                {{ number_format($r['jumlah'], 0, ',', '.') }} {{ $r['satuan'] }}
                                            </p>
                                        </td>
                                        <td class="px-4 py-3 text-xs font-medium text-slate-600">
                                            {{ $r['peran_di_pesanan'] }}</td>
                                        <td class="px-4 py-3 text-xs">
                                            @if ($r['pihak_lain_id'])
                                                <a href="{{ route('admin.akun.show', $r['pihak_lain_id']) }}"
                                                    class="font-medium text-green-800 hover:underline">
                                                    {{ $r['pihak_lain_nama'] }}
                                                </a>
                                            @else
                                                <span class="text-slate-500">{{ $r['pihak_lain_nama'] }}</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-right font-semibold tabular-nums text-slate-900">
                                            Rp {{ number_format($r['total_harga'], 0, ',', '.') }}
                                        </td>
                                        <td class="px-5 py-3 text-right text-xs font-semibold {{ $warnaStatus }}">
                                            {{ $r['label_status'] }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Mobile cards --}}
                    <div class="space-y-3 lg:hidden">
                        @foreach ($riwayat as $r)
                            @php
                                $warnaStatus = match ($r['status']) {
                                    'selesai' => 'text-green-700',
                                    'dibatalkan', 'ditolak' => 'text-red-600',
                                    default => 'text-amber-700',
                                };
                            @endphp
                            <x-kartu>
                                <div class="space-y-2 p-4 text-sm">
                                    <div class="flex items-center justify-between gap-2">
                                        <span
                                            class="font-mono text-xs font-semibold text-slate-900">{{ $r['kode'] }}</span>
                                        <span
                                            class="text-xs font-semibold {{ $warnaStatus }}">{{ $r['label_status'] }}</span>
                                    </div>
                                    <p class="font-semibold text-slate-900">{{ $r['nama_produk'] }}</p>
                                    <div class="flex items-center justify-between text-xs text-slate-600">
                                        <span class="tabular-nums">{{ number_format($r['jumlah'], 0, ',', '.') }}
                                            {{ $r['satuan'] }} &middot; {{ $r['peran_di_pesanan'] }}</span>
                                        <span class="font-bold tabular-nums text-slate-900">Rp
                                            {{ number_format($r['total_harga'], 0, ',', '.') }}</span>
                                    </div>
                                    <p class="text-xs text-slate-500">
                                        {{ $r['tanggal'] }} &middot; Pihak lain:
                                        @if ($r['pihak_lain_id'])
                                            <a href="{{ route('admin.akun.show', $r['pihak_lain_id']) }}"
                                                class="font-medium text-green-800 hover:underline">{{ $r['pihak_lain_nama'] }}</a>
                                        @else
                                            {{ $r['pihak_lain_nama'] }}
                                        @endif
                                    </p>
                                </div>
                            </x-kartu>
                        @endforeach
                    </div>

                    <div class="flex flex-col items-center justify-between gap-3 pt-1 text-xs text-slate-500 sm:flex-row">
                        <p class="tabular-nums">
                            Menampilkan
                            {{ number_format($riwayat->firstItem() ?? 0, 0, ',', '.') }}&ndash;{{ number_format($riwayat->lastItem() ?? 0, 0, ',', '.') }}
                            dari {{ number_format($riwayat->total(), 0, ',', '.') }} pesanan
                        </p>
                        @if ($riwayat->hasPages())
                            <div>{{ $riwayat->links() }}</div>
                        @endif
                    </div>
                @endif
            </div>
        @endif
    </div>
@endsection
