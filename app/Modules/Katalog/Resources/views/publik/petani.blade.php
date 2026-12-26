@extends('layouts.public')

@section('title', $petani->namaPublik())

@section('breadcrumb')
    <x-breadcrumb :items="[['label' => $petani->namaPublik()]]" />
@endsection

@section('content')
    <div class="mx-auto max-w-screen-2xl space-y-6 px-4 pb-10 pt-4">
        {{-- Identitas lapak: tanpa HP, alamat, atau tautan Maps --}}
        <x-kartu>
            <div class="flex flex-col gap-5 p-5 sm:flex-row sm:items-center">
                @if ($petani->fotoProfilUrl())
                    <img src="{{ $petani->fotoProfilUrl() }}" alt="Foto {{ $petani->namaPublik() }}"
                        class="h-28 w-28 shrink-0 rounded-full bg-slate-100 object-cover">
                @else
                    <div
                        class="flex h-28 w-28 shrink-0 items-center justify-center rounded-full bg-green-50 text-4xl font-bold text-green-800">
                        {{ \Illuminate\Support\Str::of($petani->namaPublik())->substr(0, 1)->upper() }}
                    </div>
                @endif

                <div class="min-w-0 flex-1 space-y-2">
                    <h1 class="text-2xl font-bold">{{ $petani->namaPublik() }}</h1>
                    @if ($petani->kabupatenKota)
                        <p class="text-sm text-slate-500">{{ $petani->kabupatenKota->wilayahLengkap() }}</p>
                    @endif
                    @if ($petani->bio)
                        <p class="whitespace-pre-line text-slate-700">{{ $petani->bio }}</p>
                    @endif
                </div>
            </div>
        </x-kartu>

        {{-- Reputasi & ulasan pembeli --}}
        <x-kartu>
            <div class="p-5 sm:p-6" data-ulasan-petani data-url="{{ route('petani.ulasan', $petani) }}">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-lg font-bold text-slate-900">Reputasi &amp; Ulasan</h2>
                    <div class="flex items-center gap-4 text-xs text-slate-500">
                        <span>Pesanan selesai:
                            <strong
                                class="font-semibold text-slate-900">{{ number_format($reputasi['pesanan_selesai'], 0, ',', '.') }}</strong>
                        </span>
                        <span>&middot;</span>
                        <span>Total ulasan:
                            <strong
                                class="font-semibold text-slate-900">{{ number_format($reputasi['jumlah_ulasan'], 0, ',', '.') }}</strong>
                        </span>
                    </div>
                </div>

                @if ($reputasi['jumlah_ulasan'] === 0)
                    <p class="mt-4 text-sm text-slate-500">Belum ada ulasan dari pembeli.</p>
                @else
                    @php
                        $puas = ($reputasi['distribusi'][5] ?? 0) + ($reputasi['distribusi'][4] ?? 0);
                        $persenPuas =
                            $reputasi['jumlah_ulasan'] > 0 ? round(($puas / $reputasi['jumlah_ulasan']) * 100) : 0;
                    @endphp

                    {{-- Ringkasan skor & grafik bar distribusi bintang dalam 1 baris --}}
                    <div
                        class="mt-4 flex flex-col gap-5 rounded-xl border border-slate-200 bg-slate-50 p-4 sm:flex-row sm:items-center">
                        {{-- Kiri: skor besar + 5 bintang --}}
                        <div class="shrink-0 text-center sm:border-r sm:border-slate-200 sm:pr-6"
                            style="min-width: 11.5rem;">
                            <p class="inline-flex items-baseline justify-center gap-1 text-green-800">
                                <span
                                    class="text-4xl font-bold">{{ number_format($reputasi['rata_rating'], 1, ',', '.') }}</span>
                                <span class="text-sm font-medium text-slate-500">/ 5,0</span>
                            </p>
                            <div class="mt-1 flex items-center justify-center gap-0.5"
                                aria-label="Rating {{ number_format($reputasi['rata_rating'], 1, ',', '.') }} dari 5">
                                @for ($i = 1; $i <= 5; $i++)
                                    <svg class="h-5 w-5 {{ $i <= round($reputasi['rata_rating']) ? 'text-amber-400' : 'text-slate-200' }}"
                                        viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path
                                            d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292Z" />
                                    </svg>
                                @endfor
                            </div>
                            <p class="mt-1 text-xs font-semibold text-slate-700">{{ $persenPuas }}% pembeli merasa puas
                            </p>
                        </div>

                        {{-- Kanan: grafik bar distribusi 5..1 (bisa diklik untuk filter) --}}
                        <div class="w-full flex-1 space-y-1" style="max-width: 26rem;">
                            @for ($b = 5; $b >= 1; $b--)
                                @php
                                    $jml = $reputasi['distribusi'][$b] ?? 0;
                                    $persen =
                                        $reputasi['jumlah_ulasan'] > 0
                                            ? round(($jml / $reputasi['jumlah_ulasan']) * 100)
                                            : 0;
                                @endphp
                                <button type="button" data-filter-bintang="{{ $b }}"
                                    class="flex w-full items-center gap-2.5 rounded-lg px-2 py-1 text-xs transition hover:bg-white">
                                    <span
                                        class="inline-flex w-8 shrink-0 items-center gap-0.5 font-semibold text-slate-700">
                                        <svg class="h-3.5 w-3.5 text-amber-400" viewBox="0 0 20 20" fill="currentColor"
                                            aria-hidden="true">
                                            <path
                                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292Z" />
                                        </svg>
                                        {{ $b }}
                                    </span>
                                    <span class="block flex-1 overflow-hidden rounded-full"
                                        style="height: 8px; background-color: #e2e8f0;">
                                        <span class="block rounded-full"
                                            style="width: {{ $persen }}%; height: 100%; background-color: #166534;"></span>
                                    </span>
                                    <span
                                        class="w-10 shrink-0 text-right font-medium text-slate-600">({{ $jml }})</span>
                                </button>
                            @endfor
                        </div>
                    </div>

                    {{-- Filter horizontal: Semua & Bintang 5..1 --}}
                    <div class="mt-5 flex flex-wrap items-center gap-2 border-b border-slate-100 pb-4">
                        <button type="button" data-filter-pill=""
                            class="rounded-md border border-green-800 bg-white px-4 py-1.5 text-xs font-semibold text-green-800 transition">
                            Semua ({{ $reputasi['jumlah_ulasan'] }})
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
                                <span class="text-slate-400">({{ $reputasi['distribusi'][$b] ?? 0 }})</span>
                            </button>
                        @endfor
                    </div>

                    {{-- Daftar ulasan --}}
                    <div data-ulasan-daftar class="mt-4 divide-y divide-slate-100">
                        @include('katalog::publik._daftar-ulasan', ['ulasan' => $ulasanAwal['items']])
                    </div>

                    <div class="mt-5 text-center {{ $ulasanAwal['ada_lagi'] ? '' : 'hidden' }}" data-ulasan-muat-wrap>
                        <button type="button" data-ulasan-muat data-halaman="{{ $ulasanAwal['halaman_berikutnya'] ?? 2 }}"
                            class="rounded-xl border border-slate-200 bg-white px-5 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">
                            Muat lebih banyak
                        </button>
                    </div>
                @endif
            </div>
        </x-kartu>

        <section>
            <h2 class="text-xl font-bold">Produk dari lapak ini</h2>

            @if ($produk->isEmpty())
                <x-kartu class="mt-4">
                    <p class="p-8 text-center text-sm text-slate-600">Belum ada produk yang tayang dari lapak ini.</p>
                </x-kartu>
            @else
                <div class="mt-4 grid grid-cols-2 gap-4 md:grid-cols-4">
                    @foreach ($produk as $p)
                        <x-kartu-produk :produk="$p" :rating="$ratingProduk[$p->id] ?? null" />
                    @endforeach
                </div>

                <div class="mt-6">{{ $produk->links() }}</div>
            @endif
        </section>
    </div>

    <script>
        (() => {
            const box = document.querySelector('[data-ulasan-petani]');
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
                bars.forEach((bar) => {
                    const aktif = bar.dataset.filterBintang === ratingAktif;
                    bar.classList.toggle('bg-white', aktif);
                    bar.classList.toggle('ring-1', aktif);
                    bar.classList.toggle('ring-green-700/30', aktif);
                });
            };

            const muat = async (halaman, gabung) => {
                if (sedangMuat) return;
                sedangMuat = true;
                if (muatBtn) muatBtn.disabled = true;

                try {
                    const params = new URLSearchParams({
                        page: String(halaman),
                        per_page: '5'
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
