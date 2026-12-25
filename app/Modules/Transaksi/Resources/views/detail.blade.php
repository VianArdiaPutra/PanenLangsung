@extends('layouts.dashboard')

@section('title', 'Detail Pesanan ' . $pesanan->kode)
@section('judul', 'Detail Pesanan')
@section('subjudul', $pesanan->kode . ' · Dibuat ' . $pesanan->created_at->translatedFormat('j F Y, H.i'))

@section('content')
    @php
        $adalahPetani = $peranDiPesanan === 'petani';
        $lawan = $adalahPetani ? $pesanan->pembeli : $pesanan->petani;
        $ruteKembali = $adalahPetani ? route('petani.pesanan.index') : route('pembeli.pesanan.index');
        $labelKembali = $adalahPetani
            ? 'Kembali ke Pesanan Masuk'
            : (auth()->user()->adalah('petani')
                ? 'Kembali ke Belanjaan Saya'
                : 'Kembali ke Pesanan Saya');

        $badgeStatus = match ($pesanan->status) {
            'diajukan' => 'bg-amber-100 text-amber-800',
            'diterima' => 'bg-blue-100 text-blue-800',
            'dikirim_atau_siap' => 'bg-indigo-100 text-indigo-800',
            'selesai' => 'bg-green-100 text-green-800',
            default => 'bg-slate-100 text-slate-600',
        };

        $wilayahLawan = collect([$lawan?->kabupatenKota?->nama, $lawan?->kabupatenKota?->provinsi?->nama])
            ->filter()
            ->implode(', ');

        // Format Y-m-d H:i mengikuti konfigurasi flatpickr di resources/js/tanggal.js
        $minKirim = now()->addMinutes(15)->format('Y-m-d H:i');
        $maksKirim = now()->addHours((int) config('platform.tenggat.perkiraan_tiba_maks_jam'))->format('Y-m-d H:i');

        $minPerpanjang = $pesanan->perkiraan_tiba?->copy()->addMinutes(15)->format('Y-m-d H:i');
        $maksPerpanjang = $pesanan->perkiraan_tiba
            ?->copy()
            ->addHours((int) config('platform.perpanjangan.maks_jam'))
            ->format('Y-m-d H:i');
    @endphp

    <div class="mb-4">
        <a href="{{ $ruteKembali }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">
            &larr; {{ $labelKembali }}
        </a>
    </div>

    {{-- Banner sukses pembuatan pesanan --}}
    @if ($berhasil = session('pesanan_berhasil'))
        <div data-gulir role="status"
            class="mb-5 flex items-start gap-3.5 rounded-2xl border border-green-300 bg-green-50 p-4 shadow-sm">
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
                    <strong class="font-semibold">Rp {{ number_format($berhasil['total_harga'], 0, ',', '.') }}</strong>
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
    @endif

    <x-ringkasan-error />

    <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_22rem]">
        {{-- Kolom utama --}}
        <div class="space-y-6">
            {{-- Status & ringkasan produk (snapshot saat pemesanan) --}}
            <section class="rounded-2xl border border-slate-200 bg-white p-5">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-4">
                    <div class="flex items-center gap-2.5">
                        <span class="rounded-full px-3 py-1 text-xs font-bold {{ $badgeStatus }}">
                            {{ $pesanan->labelStatus() }}
                        </span>
                        <span class="text-xs text-slate-500">{{ $pesanan->labelMetode() }}</span>
                    </div>
                    <span class="text-xs font-medium text-slate-500">{{ $pesanan->kode }}</span>
                </div>

                <div class="mt-4 flex items-center gap-4">
                    @if ($pesanan->snapFotoUrl())
                        <img src="{{ $pesanan->snapFotoUrl() }}" alt="{{ $pesanan->snap_nama }}"
                            class="h-20 w-20 shrink-0 rounded-xl bg-slate-100 object-cover">
                    @else
                        <div
                            class="flex h-20 w-20 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-xl font-bold text-slate-500">
                            {{ \Illuminate\Support\Str::of($pesanan->snap_nama)->substr(0, 1)->upper() }}
                        </div>
                    @endif

                    <div class="min-w-0 flex-1">
                        <h2 class="text-lg font-bold text-slate-900">{{ $pesanan->snap_nama }}</h2>
                        <p class="mt-1 text-sm text-slate-600">
                            {{ number_format($pesanan->jumlah, 0, ',', '.') }} {{ $pesanan->snap_satuan }}
                            &times; Rp {{ number_format($pesanan->snap_harga, 0, ',', '.') }}
                        </p>
                    </div>
                </div>

                <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-4">
                    <span class="text-sm text-slate-600">Total pesanan</span>
                    <span class="text-xl font-bold text-slate-900">
                        Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
                    </span>
                </div>

                <dl class="mt-4 grid gap-3 border-t border-slate-100 pt-4 text-sm sm:grid-cols-2">
                    @if ($pesanan->status === 'diajukan')
                        <div>
                            <dt class="text-xs text-slate-500">Batas konfirmasi petani</dt>
                            <dd class="font-semibold text-slate-900">
                                {{ $pesanan->tenggatRespons()->translatedFormat('j M Y, H.i') }}
                            </dd>
                        </div>
                    @endif
                    @if ($pesanan->diterima_at)
                        <div>
                            <dt class="text-xs text-slate-500">Diterima pada</dt>
                            <dd class="font-semibold text-slate-900">
                                {{ $pesanan->diterima_at->translatedFormat('j M Y, H.i') }}
                            </dd>
                        </div>
                    @endif
                    @if ($pesanan->dikirim_at)
                        <div>
                            <dt class="text-xs text-slate-500">
                                {{ $pesanan->snap_metode === 'ambil_sendiri' ? 'Siap diambil sejak' : 'Dikirim pada' }}
                            </dt>
                            <dd class="font-semibold text-slate-900">
                                {{ $pesanan->dikirim_at->translatedFormat('j M Y, H.i') }}
                            </dd>
                        </div>
                    @endif
                    @if ($pesanan->perkiraan_tiba)
                        <div>
                            <dt class="text-xs text-slate-500">Perkiraan tiba</dt>
                            <dd class="font-semibold text-slate-900">
                                {{ $pesanan->perkiraan_tiba->translatedFormat('j M Y, H.i') }}
                                @if ($pesanan->jumlah_perpanjangan > 0)
                                    <span class="text-xs font-normal text-slate-500">(diperpanjang)</span>
                                @endif
                            </dd>
                        </div>
                    @endif
                    @if ($pesanan->batasAmbilSendiri() && $pesanan->status === 'dikirim_atau_siap')
                        <div>
                            <dt class="text-xs text-slate-500">Batas pengambilan (24 jam)</dt>
                            <dd class="font-semibold text-slate-900">
                                {{ $pesanan->batasAmbilSendiri()->translatedFormat('j M Y, H.i') }}
                            </dd>
                        </div>
                    @endif
                    @if ($pesanan->selesai_at)
                        <div>
                            <dt class="text-xs text-slate-500">Selesai pada</dt>
                            <dd class="font-semibold text-slate-900">
                                {{ $pesanan->selesai_at->translatedFormat('j M Y, H.i') }}
                            </dd>
                        </div>
                    @endif
                </dl>

                @if ($pesanan->catatan_pembeli)
                    <div class="mt-4 border-t border-slate-100 pt-4">
                        <p class="text-xs text-slate-500">Catatan pembeli</p>
                        <p class="mt-1 whitespace-pre-line text-sm text-slate-800">{{ $pesanan->catatan_pembeli }}</p>
                    </div>
                @endif

                @if ($pesanan->alasan)
                    <div class="mt-4 rounded-xl bg-slate-50 p-3.5 text-sm">
                        <p class="text-xs font-semibold text-slate-500">
                            {{ $pesanan->status === 'ditolak' ? 'Alasan penolakan' : 'Alasan pembatalan' }}
                        </p>
                        <p class="mt-1 text-slate-800">{{ $pesanan->alasan }}</p>
                    </div>
                @endif
            </section>

            {{-- Informasi pihak lawan: alamat tampil sejak awal, kontak dibuka saat diterima / dikirim_atau_siap --}}
            {{-- Informasi pihak lawan: foto profil, nama, alamat sejak awal, kontak saat diterima/dikirim --}}
            <section class="rounded-2xl border border-slate-200 bg-white p-5">
                <h3 class="text-sm font-bold text-slate-900">
                    {{ $adalahPetani ? 'Informasi Pembeli' : 'Informasi Penjual' }}
                </h3>

                <div class="mt-3 flex items-center justify-between gap-3">
                    <div class="flex min-w-0 items-center gap-3">
                        @if ($lawan?->fotoProfilUrl())
                            <img src="{{ $lawan->fotoProfilUrl() }}" alt="{{ $lawan->namaPublik() }}"
                                class="h-11 w-11 shrink-0 rounded-full object-cover ring-1 ring-slate-200">
                        @else
                            <span
                                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-green-50 text-sm font-bold text-green-800 ring-1 ring-green-200">
                                {{ \Illuminate\Support\Str::of($lawan?->namaPublik() ?? '?')->substr(0, 1)->upper() }}
                            </span>
                        @endif

                        <div class="min-w-0">
                            <p class="truncate font-semibold text-slate-900">{{ $lawan?->namaPublik() ?? '-' }}</p>
                            @if ($lawan && $lawan->namaPublik() !== $lawan->name)
                                <p class="truncate text-xs text-slate-600">{{ $lawan->name }}</p>
                            @endif
                            @if ($wilayahLawan)
                                <p class="truncate text-xs text-slate-500">{{ $wilayahLawan }}</p>
                            @endif
                        </div>
                    </div>

                    @if (!$adalahPetani && $lawan)
                        <a href="{{ route('petani.publik', $lawan) }}"
                            class="shrink-0 text-xs font-semibold text-green-800 hover:underline">
                            Lihat profil lapak
                        </a>
                    @endif
                </div>

                @if ($adalahPetani && $riwayatPembeli)
                    <div class="mt-4 border-t border-slate-100 pt-3">
                        <p class="text-xs text-slate-500">Rekam jejak pembeli di semua lapak</p>
                        <div class="mt-1 flex flex-wrap gap-x-4 gap-y-1 text-xs text-slate-600">
                            <span><strong class="font-semibold text-slate-900">{{ $riwayatPembeli['selesai'] }}</strong>
                                transaksi selesai</span>
                            <span><strong class="font-semibold text-slate-900">{{ $riwayatPembeli['batal'] }}</strong> kali
                                membatalkan</span>
                        </div>
                    </div>
                @endif

                <dl class="mt-4 space-y-3 border-t border-slate-100 pt-4 text-sm">
                    <div>
                        <dt class="text-xs text-slate-500">Kontak</dt>
                        <dd class="mt-0.5">
                            @if ($pesanan->kontakTerbuka())
                                @if ($lawan?->telepon)
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <span class="font-semibold text-slate-900">+{{ $lawan->telepon }}</span>
                                        <a href="https://wa.me/{{ $lawan->telepon }}" target="_blank"
                                            rel="noopener noreferrer"
                                            class="rounded-xl bg-green-800 px-4 py-2 text-xs font-semibold text-white transition hover:bg-green-900">
                                            Hubungi via WhatsApp
                                        </a>
                                    </div>
                                @else
                                    <span class="text-slate-500">Nomor belum diisi.</span>
                                @endif
                            @elseif ($pesanan->status === 'diajukan')
                                <span class="text-slate-500">Akan dibuka setelah pesanan diterima.</span>
                            @else
                                <span class="text-slate-500">Disembunyikan setelah pesanan ditutup.</span>
                            @endif
                        </dd>
                    </div>

                    <div>
                        <dt class="text-xs text-slate-500">Alamat</dt>
                        <dd class="mt-0.5 text-slate-800">
                            @if ($lawan?->alamat_lengkap)
                                <p class="whitespace-pre-line">{{ $lawan->alamat_lengkap }}</p>
                            @elseif ($wilayahLawan)
                                <p>{{ $wilayahLawan }}</p>
                            @else
                                <p class="text-slate-500">Alamat belum diisi.</p>
                            @endif

                            @if ($pesanan->kontakTerbuka() && $lawan?->tautan_maps)
                                <a href="{{ $lawan->tautan_maps }}" target="_blank" rel="noopener noreferrer"
                                    class="mt-1.5 inline-block text-xs font-semibold text-green-800 hover:underline">
                                    Buka lokasi di Google Maps &rarr;
                                </a>
                            @endif
                        </dd>
                    </div>
                </dl>
            </section>
        </div>

        {{-- Kolom aksi --}}
        <div class="space-y-4">
            <section class="rounded-2xl border border-slate-200 bg-white p-5">
                <h3 class="text-sm font-bold text-slate-900">Tindakan Pesanan</h3>

                {{-- AKSI PETANI --}}
                @if ($adalahPetani)
                    @if ($pesanan->status === 'diajukan')
                        <p class="mt-2 text-xs text-slate-600">
                            Menerima pesanan akan mencadangkan <strong>{{ $pesanan->jumlah }}
                                {{ $pesanan->snap_satuan }}</strong> stok dan membuka kontak kedua pihak.
                        </p>

                        <form method="POST" action="{{ route('pesanan.terima', $pesanan) }}" class="mt-4"
                            data-konfirmasi="Terima pesanan **{{ $pesanan->jumlah }} {{ $pesanan->snap_satuan }} {{ $pesanan->snap_nama }}** senilai **Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}**? Stok akan dicadangkan."
                            data-konfirmasi-judul="Terima pesanan" data-konfirmasi-tombol="Ya, terima">
                            @csrf
                            <button type="submit"
                                class="w-full rounded-xl bg-green-800 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-green-900">
                                Terima Pesanan
                            </button>
                        </form>

                        <form method="POST" action="{{ route('pesanan.tolak', $pesanan) }}"
                            class="mt-5 space-y-3 border-t border-slate-100 pt-4"
                            data-konfirmasi="Tolak pesanan **{{ $pesanan->snap_nama }}** dari **{{ $lawan?->namaPublik() ?? 'pembeli' }}**?"
                            data-konfirmasi-judul="Tolak pesanan" data-konfirmasi-tombol="Ya, tolak"
                            data-konfirmasi-bahaya>
                            @csrf
                            <x-field label="Alasan penolakan" name="alasan" type="textarea" rows="2" required
                                placeholder="Contoh: stok panen hari ini habis" />
                            <button type="submit"
                                class="w-full rounded-xl border border-red-200 px-4 py-2.5 text-sm font-semibold text-red-700 transition hover:bg-red-50">
                                Tolak Pesanan
                            </button>
                        </form>
                    @elseif ($pesanan->status === 'diterima')
                        <form method="POST" action="{{ route('pesanan.kirim', $pesanan) }}" class="mt-4 space-y-3"
                            data-konfirmasi="{{ $pesanan->snap_metode === 'ambil_sendiri' ? 'Tandai pesanan **' . $pesanan->snap_nama . '** sudah **siap diambil** pembeli?' : 'Tandai pesanan **' . $pesanan->snap_nama . '** sedang **dikirim**?' }}"
                            data-konfirmasi-judul="{{ $pesanan->snap_metode === 'ambil_sendiri' ? 'Tandai siap diambil' : 'Tandai dikirim' }}"
                            data-konfirmasi-tombol="Konfirmasi">
                            @csrf
                            @if ($pesanan->snap_metode === 'diantar_penjual')
                                <x-field label="Perkiraan tiba" name="perkiraan_tiba" type="text" data-tanggal-waktu
                                    data-wajib data-min="{{ $minKirim }}" data-max="{{ $maksKirim }}"
                                    bantuan="Maksimal {{ config('platform.tenggat.perkiraan_tiba_maks_jam') }} jam dari sekarang." />
                            @endif
                            <button type="submit"
                                class="w-full rounded-xl bg-green-800 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-green-900">
                                {{ $pesanan->snap_metode === 'ambil_sendiri' ? 'Tandai Siap Diambil' : 'Tandai Dikirim' }}
                            </button>
                        </form>

                        <form method="POST" action="{{ route('pesanan.batalkan', $pesanan) }}"
                            class="mt-5 space-y-3 border-t border-slate-100 pt-4"
                            data-konfirmasi="Batalkan pesanan **{{ $pesanan->snap_nama }}**? Stok tercadang akan dikembalikan dan pembatalan ini **dicatat ke akun petani**."
                            data-konfirmasi-judul="Batalkan pesanan" data-konfirmasi-tombol="Ya, batalkan"
                            data-konfirmasi-bahaya>
                            @csrf
                            <x-field label="Alasan pembatalan" name="alasan" type="textarea" rows="2" required
                                placeholder="Jelaskan alasan pembatalan" />
                            <button type="submit"
                                class="w-full rounded-xl border border-red-200 px-4 py-2.5 text-sm font-semibold text-red-700 transition hover:bg-red-50">
                                Batalkan Pesanan
                            </button>
                        </form>
                    @elseif ($pesanan->status === 'dikirim_atau_siap')
                        <form method="POST" action="{{ route('pesanan.selesai', $pesanan) }}" class="mt-4"
                            data-konfirmasi="Tandai pesanan **{{ $pesanan->snap_nama }}** sudah **selesai**? Stok akan dipotong permanen."
                            data-konfirmasi-judul="Selesaikan pesanan" data-konfirmasi-tombol="Ya, selesai">
                            @csrf
                            <button type="submit"
                                class="w-full rounded-xl bg-green-800 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-green-900">
                                Tandai Selesai
                            </button>
                        </form>

                        @if ($pesanan->bisaDiperpanjang())
                            <form method="POST" action="{{ route('pesanan.perpanjang', $pesanan) }}"
                                class="mt-5 space-y-3 border-t border-slate-100 pt-4"
                                data-konfirmasi="Perpanjang **perkiraan tiba** pesanan ini? Perpanjangan hanya bisa dilakukan **1 kali**."
                                data-konfirmasi-judul="Perpanjang perkiraan tiba" data-konfirmasi-tombol="Perpanjang">
                                @csrf
                                <x-field label="Perkiraan tiba baru" name="perkiraan_tiba" type="text"
                                    data-tanggal-waktu data-wajib data-min="{{ $minPerpanjang }}"
                                    data-max="{{ $maksPerpanjang }}"
                                    bantuan="Maksimal +{{ config('platform.perpanjangan.maks_jam') }} jam dari perkiraan sebelumnya (hanya 1 kali)." />
                                <button type="submit"
                                    class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-800 transition hover:bg-slate-50">
                                    Perpanjang Perkiraan Tiba
                                </button>
                            </form>
                        @endif

                        @if ($pesanan->bisaDibatalkanAmbilSendiri())
                            <form method="POST" action="{{ route('pesanan.batalkan', $pesanan) }}"
                                class="mt-5 space-y-3 border-t border-slate-100 pt-4"
                                data-konfirmasi="Batalkan pesanan karena pembeli **tidak mengambil lewat 24 jam**? Stok akan dilepaskan."
                                data-konfirmasi-judul="Batalkan pesanan" data-konfirmasi-tombol="Ya, batalkan"
                                data-konfirmasi-bahaya>
                                @csrf
                                <x-field label="Alasan pembatalan" name="alasan" type="textarea" rows="2"
                                    required value="Pembeli tidak mengambil pesanan melewati batas 24 jam." />
                                <button type="submit"
                                    class="w-full rounded-xl border border-red-200 px-4 py-2.5 text-sm font-semibold text-red-700 transition hover:bg-red-50">
                                    Batalkan (Lewat 24 Jam)
                                </button>
                            </form>
                        @endif
                    @else
                        <p class="mt-2 text-xs text-slate-500">
                            Pesanan sudah selesai atau ditutup. Tidak ada tindakan lanjutan.
                        </p>
                    @endif

                    {{-- AKSI PEMBELI --}}
                @else
                    @if ($pesanan->status === 'diajukan')
                        <p class="mt-2 text-xs text-slate-600">
                            Menunggu petani menanggapi pesanan sebelum
                            {{ $pesanan->tenggatRespons()->translatedFormat('j M Y, H.i') }}.
                        </p>

                        <form method="POST" action="{{ route('pesanan.batalkan', $pesanan) }}"
                            class="mt-4 space-y-3 border-t border-slate-100 pt-4"
                            data-konfirmasi="Batalkan pesanan **{{ $pesanan->snap_nama }}**?"
                            data-konfirmasi-judul="Batalkan pesanan" data-konfirmasi-tombol="Ya, batalkan"
                            data-konfirmasi-bahaya>
                            @csrf
                            <x-field label="Alasan pembatalan" name="alasan" type="textarea" rows="2" required
                                placeholder="Contoh: salah memilih jumlah" />
                            <button type="submit"
                                class="w-full rounded-xl border border-red-200 px-4 py-2.5 text-sm font-semibold text-red-700 transition hover:bg-red-50">
                                Batalkan Pesanan
                            </button>
                        </form>
                    @elseif ($pesanan->status === 'diterima')
                        <p class="mt-2 text-xs text-slate-600">
                            Pesanan sedang disiapkan petani. Anda dapat berkoordinasi langsung lewat kontak yang tersedia.
                        </p>

                        <form method="POST" action="{{ route('pesanan.batalkan', $pesanan) }}"
                            class="mt-4 space-y-3 border-t border-slate-100 pt-4"
                            data-konfirmasi="Batalkan pesanan **{{ $pesanan->snap_nama }}** yang sudah diterima petani? Pembatalan ini akan **dicatat di riwayat Anda**."
                            data-konfirmasi-judul="Batalkan pesanan" data-konfirmasi-tombol="Ya, batalkan"
                            data-konfirmasi-bahaya>
                            @csrf
                            <x-field label="Alasan pembatalan" name="alasan" type="textarea" rows="2" required
                                placeholder="Jelaskan alasan pembatalan" />
                            <button type="submit"
                                class="w-full rounded-xl border border-red-200 px-4 py-2.5 text-sm font-semibold text-red-700 transition hover:bg-red-50">
                                Batalkan Pesanan
                            </button>
                        </form>
                    @elseif ($pesanan->status === 'dikirim_atau_siap')
                        <p class="mt-2 text-xs text-slate-600">
                            Konfirmasi selesai jika barang sudah Anda terima dengan baik.
                        </p>

                        <form method="POST" action="{{ route('pesanan.selesai', $pesanan) }}" class="mt-4"
                            data-konfirmasi="Konfirmasi pesanan **{{ $pesanan->snap_nama }}** sudah diterima dan **selesai**?"
                            data-konfirmasi-judul="Konfirmasi selesai" data-konfirmasi-tombol="Ya, selesai">
                            @csrf
                            <button type="submit"
                                class="w-full rounded-xl bg-green-800 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-green-900">
                                Konfirmasi Selesai
                            </button>
                        </form>
                    @elseif ($pesanan->status === 'selesai')
                        <p class="mt-2 text-xs text-slate-600">
                            Pesanan telah selesai. Fitur ulasan untuk petani akan aktif di tahap berikutnya.
                        </p>
                    @else
                        <p class="mt-2 text-xs text-slate-500">
                            Pesanan telah ditutup. Tidak ada tindakan lanjutan.
                        </p>
                    @endif
                @endif
            </section>
        </div>
    </div>
@endsection
