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
            [
                'diantar_penjual' => 'Diantar penjual',
                'ambil_sendiri' => 'Ambil sendiri (dijemput pembeli)',
                'keduanya' => 'Ambil sendiri atau diantar penjual',
            ][$produk->metode] ?? $produk->metode;

        $terjual = (int) ($reputasiProduk['terjual'] ?? 0);
        $labelTerjual = $terjual >= 1000 ? floor($terjual / 1000) . ' rb+' : number_format($terjual, 0, ',', '.');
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

                <div class="mt-1.5 flex flex-wrap items-center gap-x-2 gap-y-1 text-sm text-slate-600">
                    <span>Terjual <strong class="font-semibold text-slate-900">{{ $labelTerjual }}</strong></span>
                    @if ($reputasiProduk['rata_rating'] !== null)
                        <span class="text-slate-300">&middot;</span>
                        <a href="#ulasan-produk"
                            class="inline-flex items-center gap-1 font-semibold text-slate-900 hover:underline">
                            <svg class="h-4 w-4 text-amber-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path
                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292Z" />
                            </svg>
                            {{ number_format($reputasiProduk['rata_rating'], 1, ',', '.') }}
                            <span class="font-normal text-slate-500">({{ $reputasiProduk['jumlah_ulasan'] }} rating)</span>
                        </a>
                    @endif
                </div>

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
                        <dt class="text-xs text-slate-500">Tanggal panen</dt>
                        <dd class="font-semibold">{{ $produk->tanggal_panen?->translatedFormat('j F Y') ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Pengiriman</dt>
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
                    <div class="min-w-0 flex-1">
                        <p class="text-xs text-slate-500">Dijual oleh</p>
                        <p class="truncate text-sm font-semibold">{{ $petani->namaPublik() }}@if ($wilayah)
                                &middot; {{ $wilayah }}
                            @endif
                        </p>
                        @if ($rating = $ratingPetani[$petani->id] ?? null)
                            <p class="mt-0.5 inline-flex items-center gap-1 text-xs font-semibold text-slate-700">
                                <svg class="h-3.5 w-3.5 text-amber-400" viewBox="0 0 20 20" fill="currentColor"
                                    aria-hidden="true">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292Z" />
                                </svg>
                                {{ number_format($rating['rata_rating'], 1, ',', '.') }}
                                <span class="font-normal text-slate-500">({{ $rating['jumlah_ulasan'] }} ulasan)</span>
                            </p>
                        @endif
                    </div>
                </a>
            </div>

            {{-- Kotak pesanan: kolom kanan, menempel saat digulir di desktop --}}
            <div
                class="md:col-span-2 lg:col-span-1 lg:col-start-3 lg:row-start-1 lg:row-span-2 lg:sticky lg:top-24 lg:self-start">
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
                        <form method="POST" action="{{ route('pesanan.store') }}" data-form-pesanan novalidate
                            data-harga="{{ $produk->harga }}" data-nama="{{ $produk->nama }}"
                            data-satuan="{{ $produk->satuan }}"
                            data-konfirmasi="Kirim pesanan **1 {{ $produk->satuan }} {{ $produk->nama }}** ke petani?"
                            data-konfirmasi-judul="Kirim pesanan" data-konfirmasi-tombol="Kirim Pesanan"
                            class="space-y-4">
                            @csrf
                            <input type="hidden" name="produk_id" value="{{ $produk->id }}">

                            <div>
                                <label for="jumlah-pesanan" class="block text-sm font-semibold text-slate-700">
                                    Jumlah ({{ $produk->satuan }})<span class="ml-0.5 text-red-600"
                                        aria-hidden="true">*</span>
                                </label>
                                <div class="mt-1 flex items-center gap-3">
                                    <input id="jumlah-pesanan" type="number" name="jumlah" min="1"
                                        max="{{ $produk->stok_tersedia }}" step="1" inputmode="numeric"
                                        value="{{ old('jumlah', 1) }}" data-jumlah required
                                        class="w-1/2 rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">
                                    <p class="text-sm text-slate-600">
                                        Stok: <strong
                                            class="font-bold text-slate-900">{{ number_format($produk->stok_tersedia, 0, ',', '.') }}
                                            {{ $produk->satuan }}</strong>
                                    </p>
                                </div>
                                <p class="mt-1 hidden text-xs text-red-600" data-error-jumlah role="alert"></p>
                                @error('jumlah')
                                    <p class="mt-1 text-xs text-red-600" data-server-error="jumlah">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="metode-pesanan" class="block text-sm font-semibold text-slate-700">
                                    Metode pengiriman
                                    @if ($produk->metode === 'keduanya')
                                        <span class="ml-0.5 text-red-600" aria-hidden="true">*</span>
                                    @endif
                                </label>
                                @if ($produk->metode === 'keduanya')
                                    <select id="metode-pesanan" name="metode" required
                                        class="mt-1 w-full rounded-xl border border-slate-300 bg-white py-2 pl-3 pr-8 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">
                                        <option value="" disabled @selected(!old('metode'))>Pilih metode
                                            pengiriman</option>
                                        <option value="ambil_sendiri" @selected(old('metode') === 'ambil_sendiri')>
                                            Ambil sendiri (dijemput pembeli)
                                        </option>
                                        <option value="diantar_penjual" @selected(old('metode') === 'diantar_penjual')>
                                            Diantar penjual
                                        </option>
                                    </select>
                                @else
                                    <input type="hidden" name="metode" value="{{ $produk->metode }}">
                                    <p
                                        class="mt-1 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm font-medium text-slate-700">
                                        {{ $labelMetode }}
                                    </p>
                                @endif
                                <p class="mt-1 hidden text-xs text-red-600" data-error-metode role="alert"></p>
                                @error('metode')
                                    <p class="mt-1 text-xs text-red-600" data-server-error="metode">{{ $message }}</p>
                                @enderror
                            </div>

                            <x-field label="Catatan untuk petani (opsional)" name="catatan_pembeli" type="textarea"
                                rows="2" placeholder="Contoh: minta yang masih segar / jadwal ambil" />

                            <div class="flex items-center justify-between border-y border-slate-200 py-3">
                                <span class="text-sm text-slate-600">Estimasi total</span>
                                <span class="text-lg font-bold text-slate-900" data-total>Rp
                                    {{ number_format($produk->harga, 0, ',', '.') }}</span>
                            </div>

                            <p class="text-xs text-slate-500">
                                Metode pengiriman: {{ $labelMetode }}. Pembayaran dan pengiriman disepakati langsung
                                dengan
                                petani.
                                Kuota pesanan aktif Anda maksimal {{ auth()->user()->kuotaPesananAktif() }}.
                            </p>

                            <button type="submit" data-pesan-tombol
                                class="w-full rounded-xl bg-green-800 px-5 py-3 text-sm font-semibold text-white transition duration-200 hover:bg-green-900 disabled:bg-slate-300">
                                Buat Pesanan
                            </button>
                        </form>

                        <script>
                            (() => {
                                const form = document.querySelector('[data-form-pesanan]');
                                if (!form) return;

                                const jumlahInput = form.querySelector('#jumlah-pesanan');
                                const metodeInput = form.querySelector('select[name="metode"]');
                                const errorJumlah = form.querySelector('[data-error-jumlah]');
                                const errorMetode = form.querySelector('[data-error-metode]');
                                const satuan = form.dataset.satuan || '';

                                const setStatusInput = (el, salah) => {
                                    if (!el) return;
                                    el.classList.toggle('border-slate-300', !salah);
                                    el.classList.toggle('focus:border-green-800', !salah);
                                    el.classList.toggle('focus:ring-green-800', !salah);
                                    el.classList.toggle('border-red-500', salah);
                                    el.classList.toggle('focus:border-red-500', salah);
                                    el.classList.toggle('focus:ring-red-500', salah);
                                    el.setAttribute('aria-invalid', salah ? 'true' : 'false');
                                };

                                const tampilkanError = (input, el, nama, pesan) => {
                                    const serverEl = form.querySelector(`[data-server-error="${nama}"]`);
                                    if (serverEl) serverEl.classList.add('hidden');
                                    el.textContent = pesan;
                                    el.classList.remove('hidden');
                                    setStatusInput(input, true);
                                };

                                const bersihkanError = (input, el, nama) => {
                                    const serverEl = form.querySelector(`[data-server-error="${nama}"]`);
                                    if (serverEl) serverEl.classList.add('hidden');
                                    el.textContent = '';
                                    el.classList.add('hidden');
                                    setStatusInput(input, false);
                                };

                                if (jumlahInput && errorJumlah) {
                                    jumlahInput.addEventListener('input', () => bersihkanError(jumlahInput, errorJumlah, 'jumlah'));
                                }

                                if (metodeInput && errorMetode) {
                                    metodeInput.addEventListener('change', () => bersihkanError(metodeInput, errorMetode, 'metode'));
                                }

                                window.addEventListener('submit', (e) => {
                                    if (e.target !== form) return;

                                    let pertamaSalah = null;

                                    if (jumlahInput && errorJumlah) {
                                        const rawJumlah = jumlahInput.value.trim();
                                        const angkaJumlah = Number(rawJumlah);
                                        const maxStok = Number(jumlahInput.max || Infinity);

                                        if (jumlahInput.validity?.badInput) {
                                            tampilkanError(jumlahInput, errorJumlah, 'jumlah',
                                                '*Masukkan jumlah berupa angka bulat yang valid.');
                                            pertamaSalah ??= jumlahInput;
                                        } else if (rawJumlah === '') {
                                            tampilkanError(jumlahInput, errorJumlah, 'jumlah', '*Kolom jumlah wajib diisi.');
                                            pertamaSalah ??= jumlahInput;
                                        } else if (!Number.isInteger(angkaJumlah) || angkaJumlah < 1) {
                                            tampilkanError(jumlahInput, errorJumlah, 'jumlah', `*Jumlah minimal 1 ${satuan}.`
                                                .trim());
                                            pertamaSalah ??= jumlahInput;
                                        } else if (angkaJumlah > maxStok) {
                                            tampilkanError(jumlahInput, errorJumlah, 'jumlah',
                                                `*Jumlah melebihi stok tersedia (${maxStok} ${satuan}).`.trim());
                                            pertamaSalah ??= jumlahInput;
                                        } else {
                                            bersihkanError(jumlahInput, errorJumlah, 'jumlah');
                                        }
                                    }

                                    if (metodeInput && errorMetode) {
                                        if (metodeInput.value === '') {
                                            tampilkanError(metodeInput, errorMetode, 'metode',
                                                '*Kolom metode pengiriman wajib diisi.');
                                            pertamaSalah ??= metodeInput;
                                        } else {
                                            bersihkanError(metodeInput, errorMetode, 'metode');
                                        }
                                    }

                                    if (pertamaSalah) {
                                        e.preventDefault();
                                        e.stopImmediatePropagation();
                                        pertamaSalah.focus();
                                    }
                                }, true);
                            })();
                        </script>
                    @endif
                </div>
            </div>

            {{-- Ulasan pembeli produk --}}
            <section id="ulasan-produk"
                class="mt-4 scroll-mt-24 md:col-span-2 lg:col-span-2 lg:col-start-1 lg:row-start-2" data-ulasan-produk
                data-url="{{ route('produk.ulasan', $produk) }}">
                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <h2 class="text-lg font-bold text-slate-900">Ulasan Pembeli</h2>

                    @if ($reputasiProduk['jumlah_ulasan'] === 0)
                        <p class="mt-4 text-sm text-slate-500">Belum ada ulasan untuk produk ini.</p>
                    @else
                        {{-- Kotak ringkasan rating & filter --}}
                        <div
                            class="mt-4 flex flex-col items-center gap-5 rounded-xl border border-green-100 bg-green-50/50 p-5 sm:flex-row sm:items-center">
                            {{-- Kiri: skor & 5 bintang rata tengah --}}
                            <div class="shrink-0 text-center sm:w-36">
                                <p class="text-green-800">
                                    <span
                                        class="text-3xl font-bold">{{ number_format($reputasiProduk['rata_rating'], 1, ',', '.') }}</span>
                                    <span class="text-sm font-medium">dari 5</span>
                                </p>
                                <div class="mt-1.5 flex items-center justify-center gap-0.5"
                                    aria-label="Rating {{ number_format($reputasiProduk['rata_rating'], 1, ',', '.') }} dari 5">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <svg class="h-5 w-5 {{ $i <= round($reputasiProduk['rata_rating']) ? 'text-amber-400' : 'text-slate-200' }}"
                                            viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path
                                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292Z" />
                                        </svg>
                                    @endfor
                                </div>
                            </div>

                            {{-- Kanan: 6 tombol filter sejajar 1 baris --}}
                            <div class="flex flex-1 flex-wrap items-center gap-2">
                                <button type="button" data-filter-pill=""
                                    class="rounded-md border border-green-800 bg-white px-4 py-1.5 text-center text-xs font-semibold text-green-800 transition">
                                    Semua
                                </button>
                                @for ($b = 5; $b >= 1; $b--)
                                    <button type="button" data-filter-pill="{{ $b }}"
                                        class="inline-flex items-center justify-center gap-1 rounded-md border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 transition hover:border-green-700 hover:text-green-800">
                                        <span>{{ $b }}</span>
                                        <svg class="h-3.5 w-3.5 text-amber-400" viewBox="0 0 20 20" fill="currentColor"
                                            aria-hidden="true">
                                            <path
                                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292Z" />
                                        </svg>
                                        <span class="text-slate-400">({{ $reputasiProduk['distribusi'][$b] ?? 0 }})</span>
                                    </button>
                                @endfor
                            </div>
                        </div>

                        {{-- Daftar ulasan --}}
                        <div data-ulasan-daftar class="mt-6 divide-y divide-slate-100">
                            @include('katalog::publik._daftar-ulasan', ['ulasan' => $ulasanAwal['items']])
                        </div>

                        <div class="mt-5 text-center {{ $ulasanAwal['ada_lagi'] ? '' : 'hidden' }}" data-ulasan-muat-wrap>
                            <button type="button" data-ulasan-muat
                                data-halaman="{{ $ulasanAwal['halaman_berikutnya'] ?? 2 }}"
                                class="rounded-xl border border-slate-200 bg-white px-5 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">
                                Muat lebih banyak
                            </button>
                        </div>
                    @endif
                </div>
            </section>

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
                        <x-kartu-produk :produk="$p" :dengan-stok="true" :rating="$ratingProduk[$p->id] ?? null" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    <script>
        (() => {
            const box = document.querySelector('[data-ulasan-produk]');
            if (!box) return;

            const urlDasar = box.dataset.url;
            const daftar = box.querySelector('[data-ulasan-daftar]');
            const muatWrap = box.querySelector('[data-ulasan-muat-wrap]');
            const muatBtn = box.querySelector('[data-ulasan-muat]');
            const pills = box.querySelectorAll('[data-filter-pill]');
            const bars = box.querySelectorAll('[data-filter-bintang]');
            if (!daftar) return;

            let ratingAktif = '';
            let sedangMuat = false;

            const setAktifUI = () => {
                pills.forEach((btn) => {
                    const aktif = btn.dataset.filterPill === ratingAktif;
                    btn.classList.toggle('border-green-800', aktif);
                    btn.classList.toggle('font-semibold', aktif);
                    btn.classList.toggle('text-green-800', aktif);
                    btn.classList.toggle('border-slate-200', !aktif);
                    btn.classList.toggle('font-medium', !aktif);
                    btn.classList.toggle('text-slate-700', !aktif);
                });
            };

            const muat = async (halaman, gabung) => {
                if (sedangMuat) return;
                sedangMuat = true;
                if (muatBtn) muatBtn.disabled = true;

                try {
                    const params = new URLSearchParams({
                        page: String(halaman),
                        per_page: '3'
                    });
                    if (ratingAktif) params.set('rating', ratingAktif);

                    const res = await fetch(`${urlDasar}?${params.toString()}`, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        },
                    });
                    if (!res.ok) return;

                    const data = await res.json();
                    if (gabung) {
                        daftar.insertAdjacentHTML('beforeend', data.html);
                    } else {
                        daftar.innerHTML = data.html;
                    }

                    if (muatWrap && muatBtn) {
                        muatWrap.classList.toggle('hidden', !data.ada_lagi);
                        if (data.halaman_berikutnya) {
                            muatBtn.dataset.halaman = String(data.halaman_berikutnya);
                        }
                    }
                } finally {
                    sedangMuat = false;
                    if (muatBtn) muatBtn.disabled = false;
                }
            };

            pills.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const target = btn.dataset.filterPill;
                    if (target === ratingAktif) return;
                    ratingAktif = target;
                    setAktifUI();
                    muat(1, false);
                });
            });

            bars.forEach((bar) => {
                bar.addEventListener('click', () => {
                    const target = bar.dataset.filterBintang;
                    ratingAktif = ratingAktif === target ? '' : target;
                    setAktifUI();
                    muat(1, false);
                });
            });

            if (muatBtn) {
                muatBtn.addEventListener('click', () => {
                    const halaman = Number(muatBtn.dataset.halaman || 2);
                    muat(halaman, true);
                });
            }
        })();
    </script>
@endsection
