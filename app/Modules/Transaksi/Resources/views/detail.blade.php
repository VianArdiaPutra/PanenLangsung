@extends('layouts.dashboard')

@section('title', 'Detail Pesanan ' . $pesanan->kode)
@section('judul', 'Detail Pesanan')
@section('subjudul', $pesanan->kode . ' · Dibuat ' . $pesanan->created_at->translatedFormat('j F Y, H.i'))
@section('menu_aktif', $peranDiPesanan === 'petani' ? 'petani.pesanan.index' : 'pembeli.pesanan.index')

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
            'diajukan' => 'text-amber-500',
            'diterima' => 'text-blue-600',
            'dikirim_atau_siap' => 'text-sky-600',
            'menunggu_konfirmasi' => 'text-purple-600',
            'selesai' => 'text-green-600',
            'ditolak', 'dibatalkan' => 'text-red-600',
            default => 'text-slate-500',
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

        $namaLawanWa = $lawan?->namaPublik() ?? ($adalahPetani ? 'Pembeli' : 'Petani');
        $pesanWa = rawurlencode(
            "Halo {$namaLawanWa}, saya ingin berkoordinasi terkait pesanan {$pesanan->kode} ({$pesanan->snap_nama}, {$pesanan->jumlah} {$pesanan->snap_satuan}).",
        );

        $tahapan = [
            ['kunci' => 'diajukan', 'label' => 'Diajukan'],
            ['kunci' => 'diterima', 'label' => 'Diterima'],
            [
                'kunci' => 'dikirim_atau_siap',
                'label' => $pesanan->snap_metode === 'ambil_sendiri' ? 'Siap Diambil' : 'Dikirim',
            ],
            ['kunci' => 'menunggu_konfirmasi', 'label' => 'Konfirmasi'],
            ['kunci' => 'selesai', 'label' => 'Selesai'],
        ];
        $indeksAktif = match ($pesanan->status) {
            'diajukan' => 0,
            'diterima' => 1,
            'dikirim_atau_siap' => 2,
            'menunggu_konfirmasi' => 3,
            'selesai' => 4,
            default => -1,
        };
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

    @if ($indeksAktif >= 0)
        <div class="mb-6 rounded-2xl border border-slate-200 bg-white px-5 py-4">
            <ol class="grid grid-cols-5 gap-1 sm:gap-2">
                @foreach ($tahapan as $i => $tahap)
                    @php
                        $selesai = $i < $indeksAktif || $pesanan->status === 'selesai';
                        $aktif = $i === $indeksAktif && $pesanan->status !== 'selesai';
                    @endphp
                    <li class="flex flex-col items-center text-center">
                        <div class="flex w-full items-center">
                            <span
                                class="h-0.5 flex-1 {{ $i === 0 ? 'bg-transparent' : ($i <= $indeksAktif ? 'bg-green-700' : 'bg-slate-200') }}"></span>
                            <span
                                class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-xs font-bold {{ $selesai ? 'bg-green-800 text-white' : ($aktif ? 'border-2 border-green-800 bg-green-50 text-green-800' : 'bg-slate-100 text-slate-400') }}">
                                @if ($selesai)
                                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd"
                                            d="M16.704 5.29a1 1 0 010 1.42l-7.25 7.25a1 1 0 01-1.414 0l-3.25-3.25a1 1 0 011.414-1.42l2.543 2.543 6.543-6.543a1 1 0 011.414 0z"
                                            clip-rule="evenodd" />
                                    </svg>
                                @else
                                    {{ $i + 1 }}
                                @endif
                            </span>
                            <span
                                class="h-0.5 flex-1 {{ $i === count($tahapan) - 1 ? 'bg-transparent' : ($i < $indeksAktif ? 'bg-green-700' : 'bg-slate-200') }}"></span>
                        </div>
                        <span
                            class="mt-1.5 text-xs {{ $i <= $indeksAktif ? 'font-semibold text-slate-900' : 'text-slate-400' }}">
                            {{ $tahap['label'] }}
                        </span>
                    </li>
                @endforeach
            </ol>
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_22rem]">
        {{-- Kolom utama --}}
        <div class="space-y-6">
            {{-- Status & ringkasan produk (snapshot saat pemesanan) --}}
            <section class="rounded-2xl border border-slate-200 bg-white p-5">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-4">
                    <div class="flex items-center gap-2.5">
                        <span class="inline-flex items-center gap-1.5 text-xs font-bold {{ $badgeStatus }}">
                            <span class="h-2 w-2 shrink-0 rounded-full bg-current" aria-hidden="true"></span>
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
                    @if ($pesanan->petani_selesai_at)
                        <div>
                            <dt class="text-xs text-slate-500">Ditandai selesai petani</dt>
                            <dd class="font-semibold text-slate-900">
                                {{ $pesanan->petani_selesai_at->translatedFormat('j M Y, H.i') }}
                            </dd>
                        </div>
                    @endif
                    @if ($pesanan->status === 'menunggu_konfirmasi' && $pesanan->batasKonfirmasiSelesai())
                        <div>
                            <dt class="text-xs text-slate-500">Otomatis selesai pada (3&times;24 jam)</dt>
                            <dd class="font-semibold text-purple-800">
                                {{ $pesanan->batasKonfirmasiSelesai()->translatedFormat('j M Y, H.i') }}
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
                            <span><strong class="font-semibold text-slate-900">{{ $riwayatPembeli['batal'] }}</strong>
                                kali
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
                                        <a href="https://wa.me/{{ $lawan->telepon }}?text={{ $pesanWa }}"
                                            target="_blank" rel="noopener noreferrer"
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
            {{-- Ulasan pesanan (muncul ketika status sudah selesai) --}}
            @if ($pesanan->status === 'selesai')
                <section id="ulasan" class="scroll-mt-6 rounded-2xl border border-slate-200 bg-white p-5">
                    <h3 class="text-sm font-bold text-slate-900">Ulasan Pembeli</h3>

                    @if ($ulasan)
                        <div class="mt-3 space-y-2">
                            <div class="flex items-center gap-1" aria-label="Rating {{ $ulasan['rating'] }} dari 5">
                                @for ($i = 1; $i <= 5; $i++)
                                    <svg class="h-5 w-5 {{ $i <= $ulasan['rating'] ? 'text-amber-400' : 'text-slate-200' }}"
                                        viewBox="0 0 20 20" fill="currentColor">
                                        <path
                                            d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292Z" />
                                    </svg>
                                @endfor
                                <span class="ml-1.5 text-sm font-semibold text-slate-900">{{ $ulasan['rating'] }}/5</span>
                            </div>

                            @if ($ulasan['komentar'])
                                <p class="whitespace-pre-line text-sm text-slate-700">{{ $ulasan['komentar'] }}</p>
                            @else
                                <p class="text-sm italic text-slate-500">Tanpa komentar tertulis.</p>
                            @endif

                            <p class="text-xs text-slate-400">Dikirim pada {{ $ulasan['dibuat_pada'] }}</p>
                        </div>
                    @elseif (!$adalahPetani)
                        <p class="mt-1 text-xs text-slate-500">
                            Bagikan pengalaman belanja Anda untuk membantu petani dan pembeli lain.
                        </p>

                        <form method="POST" action="{{ route('pesanan.ulasan.store', $pesanan->kode) }}"
                            class="mt-4 space-y-4">
                            @csrf

                            <div>
                                <span class="block text-xs font-semibold text-slate-700">Rating</span>
                                @php($nilaiRating = (int) old('rating', 5))
                                <div class="mt-1.5 flex items-center gap-1" data-rating-grup>
                                    @for ($i = 1; $i <= 5; $i++)
                                        <label class="cursor-pointer p-0.5">
                                            <input type="radio" name="rating" value="{{ $i }}"
                                                class="sr-only" @checked($nilaiRating === $i)>
                                            <svg data-bintang="{{ $i }}"
                                                class="h-7 w-7 transition {{ $i <= $nilaiRating ? 'text-amber-400' : 'text-slate-200 hover:text-amber-300' }}"
                                                viewBox="0 0 20 20" fill="currentColor">
                                                <path
                                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292Z" />
                                            </svg>
                                        </label>
                                    @endfor
                                </div>
                                @error('rating')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="komentar-ulasan" class="block text-xs font-semibold text-slate-700">
                                    Komentar <span class="font-normal text-slate-400">(opsional)</span>
                                </label>
                                <textarea id="komentar-ulasan" name="komentar" rows="2" maxlength="500" data-autogrow
                                    placeholder="Bagaimana kesegaran produk, ketepatan jumlah, atau pelayanan penjual?"
                                    class="mt-1.5 w-full resize-none overflow-hidden rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">{{ old('komentar') }}</textarea>
                                @error('komentar')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <button type="submit"
                                class="rounded-xl bg-green-800 px-4 py-2 text-sm font-semibold text-white transition hover:bg-green-900">
                                Kirim Ulasan
                            </button>
                        </form>
                    @else
                        <p class="mt-2 text-sm text-slate-500">Pembeli belum memberikan ulasan untuk pesanan ini.</p>
                    @endif
                </section>
            @endif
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
                            data-konfirmasi="Tandai pesanan **{{ $pesanan->snap_nama }}** sudah diserahkan? Pembeli akan diminta mengonfirmasi, atau pesanan otomatis selesai dalam **3x24 jam**."
                            data-konfirmasi-judul="Tandai pesanan selesai" data-konfirmasi-tombol="Ya, tandai selesai">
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
                    @elseif ($pesanan->status === 'menunggu_konfirmasi')
                        <div class="mt-3 rounded-xl bg-purple-50 p-3.5 text-xs text-purple-900">
                            <p class="font-semibold">Menunggu konfirmasi pembeli</p>
                            <p class="mt-1">
                                Anda sudah menandai pesanan ini selesai. Jika pembeli tidak mengonfirmasi, sistem akan
                                menyelesaikan pesanan secara otomatis pada
                                <strong>{{ $pesanan->batasKonfirmasiSelesai()?->translatedFormat('j M Y, H.i') }}</strong>.
                            </p>
                        </div>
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
                    @elseif (in_array($pesanan->status, ['dikirim_atau_siap', 'menunggu_konfirmasi'], true))
                        @if ($pesanan->status === 'menunggu_konfirmasi')
                            <div class="mt-3 rounded-xl bg-purple-50 p-3.5 text-xs text-purple-900">
                                <p class="font-semibold">Petani telah menandai pesanan selesai</p>
                                <p class="mt-1">
                                    Segera konfirmasi jika barang sudah diterima. Tanpa konfirmasi, pesanan akan otomatis
                                    selesai pada
                                    <strong>{{ $pesanan->batasKonfirmasiSelesai()?->translatedFormat('j M Y, H.i') }}</strong>.
                                </p>
                            </div>
                        @else
                            <p class="mt-2 text-xs text-slate-600">
                                Konfirmasi selesai jika barang sudah Anda terima dengan baik.
                            </p>
                        @endif

                        <form method="POST" action="{{ route('pesanan.selesai', $pesanan) }}" class="mt-4"
                            data-konfirmasi="Konfirmasi pesanan **{{ $pesanan->snap_nama }}** sudah diterima dan **selesai**? Stok akan dipotong permanen."
                            data-konfirmasi-judul="Konfirmasi selesai" data-konfirmasi-tombol="Ya, selesai">
                            @csrf
                            <button type="submit"
                                class="w-full rounded-xl bg-green-800 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-green-900">
                                Konfirmasi Selesai
                            </button>
                        </form>
                    @elseif ($pesanan->status === 'selesai')
                        @if ($ulasan)
                            <p class="mt-2 text-xs text-slate-600">
                                Pesanan telah selesai dan ulasan Anda sudah dikirim. Terima kasih!
                            </p>
                        @else
                            <p class="mt-2 text-xs text-slate-600">
                                Pesanan telah selesai. Bagikan pengalaman Anda dengan mengisi
                                <a href="#ulasan" class="font-semibold text-green-800 hover:underline">ulasan untuk
                                    petani</a>.
                            </p>
                        @endif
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
@push('scripts')
    <script>
        document.querySelectorAll('[data-rating-grup]').forEach((grup) => {
            const perbarui = (nilai) => {
                grup.querySelectorAll('[data-bintang]').forEach((svg) => {
                    const aktif = Number(svg.dataset.bintang) <= nilai;
                    svg.classList.toggle('text-amber-400', aktif);
                    svg.classList.toggle('text-slate-200', !aktif);
                });
            };

            grup.addEventListener('change', (e) => {
                if (e.target.name === 'rating') perbarui(Number(e.target.value));
            });
        });
    </script>
@endpush
