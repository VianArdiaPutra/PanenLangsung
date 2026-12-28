@props(['menuAktif' => ''])

@php
    $pengguna = auth()->user();
    $menuAktifOverride = trim((string) $menuAktif);

    $cekAktif = function (string $route, string|array $pola) use ($menuAktifOverride): bool {
        if ($menuAktifOverride !== '') {
            return $menuAktifOverride === $route;
        }

        return request()->routeIs($pola);
    };

    $kelasItem = fn(bool $aktif): string => $aktif
        ? 'font-semibold text-green-800'
        : 'font-medium text-slate-600 hover:text-slate-900';

    $kelasIkon = fn(bool $aktif): string => $aktif
        ? 'text-green-800'
        : 'text-slate-400 transition-colors duration-200 group-hover:text-slate-600';

    // Set ikon Lucide (viewBox 24x24, dirender 1:1 di h-6 w-6, stroke-width 2)
    $ikonPath = fn(string $nama): string => match ($nama) {
        'beranda'
            => '<path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8" /><path d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />',
        'profil' => '<path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" /><circle cx="12" cy="7" r="4" />',
        'produk'
            => '<path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" /><path d="m3.3 7 8.7 5 8.7-5" /><path d="M12 22V12" />',
        'pesanan'
            => '<rect width="8" height="4" x="8" y="2" rx="1" ry="1" /><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" /><path d="M12 11h4" /><path d="M12 16h4" /><path d="M8 11h.01" /><path d="M8 16h.01" />',
        'belanja'
            => '<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" /><path d="M3 6h18" /><path d="M16 10a4 4 0 0 1-8 0" />',
        'lapak'
            => '<path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7" /><path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8" /><path d="M15 22v-4a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v4" /><path d="M2 7h20" /><path d="M22 7v3a2 2 0 0 1-2 2 a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0 A2.7 2.7 0 0 1 16 12 a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0 A2.7 2.7 0 0 1 12 12 a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0 A2.7 2.7 0 0 1 8 12 a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0 A2.7 2.7 0 0 1 4 12 a2 2 0 0 1-2-2V7" />',
        'dashboard'
            => '<rect width="7" height="7" x="3" y="3" rx="1" /><rect width="7" height="7" x="14" y="3" rx="1" /><rect width="7" height="7" x="14" y="14" rx="1" /><rect width="7" height="7" x="3" y="14" rx="1" />',
        'akun'
            => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" /><circle cx="9" cy="7" r="4" /><path d="M22 21v-2a4 4 0 0 0-3-3.87" /><path d="M16 3.13a4 4 0 0 1 0 7.75" />',
        'moderasi_produk'
            => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z" /><path d="m9 12 2 2 4-4" />',
        'moderasi_ulasan'
            => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" /><path d="M13 8H7" /><path d="M17 12H7" />',
        'panduan'
            => '<path d="M12 7v14" /><path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z" />',
        'syarat'
            => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z" /><path d="M14 2v4a2 2 0 0 0 2 2h4" /><path d="M10 9H8" /><path d="M16 13H8" /><path d="M16 17H8" />',
        default => '',
    };

    $urlBeranda = \Illuminate\Support\Facades\Route::has('beranda') ? route('beranda') : url('/');
    $berandaAktif = $cekAktif('beranda', 'beranda');
    $profilAktif = $cekAktif('profile.edit', 'profile.*');
    $panduanAktif = $cekAktif('panduan', 'panduan');
    $syaratAktif = $cekAktif('syarat-ketentuan', 'syarat-ketentuan');

    $daftarAktivitas = $pengguna
        ? [
            [
                'label' => 'Produk Saya',
                'ikon' => 'produk',
                'peran' => ['petani'],
                'anak' => [
                    [
                        'label' => 'Daftar Produk',
                        'route' => 'petani.produk.index',
                        'aktif' => ['petani.produk.index', 'petani.produk.edit'],
                    ],
                    [
                        'label' => 'Tambah Produk',
                        'route' => 'petani.produk.create',
                        'aktif' => 'petani.produk.create',
                    ],
                ],
            ],
            [
                'label' => 'Pesanan Saya',
                'ikon' => 'pesanan',
                'route' => 'petani.pesanan.index',
                'aktif' => 'petani.pesanan.*',
                'peran' => ['petani'],
            ],
            [
                'label' => 'Belanjaan Saya',
                'ikon' => 'belanja',
                'route' => 'pembeli.pesanan.index',
                'aktif' => 'pembeli.pesanan.*',
                'peran' => ['petani'],
            ],
            [
                'label' => 'Pesanan Saya',
                'ikon' => 'pesanan',
                'route' => 'pembeli.pesanan.index',
                'aktif' => 'pembeli.pesanan.*',
                'peran' => ['konsumen', 'distributor'],
            ],
            [
                'label' => 'Buka Lapak',
                'ikon' => 'lapak',
                'route' => 'akun.buka-lapak.create',
                'aktif' => 'akun.buka-lapak.*',
                'peran' => ['konsumen'],
            ],
            [
                'label' => 'Dashboard Admin',
                'ikon' => 'dashboard',
                'route' => 'admin.dashboard',
                'aktif' => 'admin.dashboard',
                'peran' => ['admin'],
            ],
            [
                'label' => 'Manajemen Akun',
                'ikon' => 'akun',
                'route' => 'admin.akun.index',
                'aktif' => 'admin.akun.*',
                'peran' => ['admin'],
            ],
            [
                'label' => 'Moderasi Produk',
                'ikon' => 'moderasi_produk',
                'route' => 'admin.produk.index',
                'aktif' => 'admin.produk.*',
                'peran' => ['admin'],
            ],
            [
                'label' => 'Moderasi Ulasan',
                'ikon' => 'moderasi_ulasan',
                'route' => 'admin.ulasan.index',
                'aktif' => 'admin.ulasan.*',
                'peran' => ['admin'],
            ],
        ]
        : [];

    $menuAktivitas = $pengguna
        ? collect($daftarAktivitas)
            ->filter(fn($m) => in_array($pengguna->peran, $m['peran'], true))
            ->map(function ($m) use ($cekAktif) {
                if (!empty($m['anak'])) {
                    $anak = collect($m['anak'])
                        ->map(
                            fn($sub) => $sub + [
                                'ada' => \Illuminate\Support\Facades\Route::has($sub['route']),
                                'aktif_sekarang' => $cekAktif($sub['route'], $sub['aktif']),
                            ],
                        )
                        ->all();

                    $m['anak'] = $anak;
                    $m['terbuka'] = collect($anak)->contains('aktif_sekarang', true);

                    return $m;
                }

                $m['ada'] = \Illuminate\Support\Facades\Route::has($m['route']);
                $m['aktif_sekarang'] = $cekAktif($m['route'], $m['aktif']);

                return $m;
            })
        : collect();

    $labelGrup = $pengguna?->peran === 'admin' ? 'Admin' : 'Aktivitas';
@endphp

<nav class="flex-1 overflow-y-auto px-3 py-3 text-sm">
    <div class="space-y-0.5">
        <a href="{{ $urlBeranda }}"
            class="group flex items-center gap-3 rounded-xl px-3 py-2.5 transition-colors duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-green-700/30 {{ $kelasItem($berandaAktif) }}">
            <svg class="h-6 w-6 shrink-0 {{ $kelasIkon($berandaAktif) }}" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                {!! $ikonPath('beranda') !!}
            </svg>
            <span>Beranda</span>
        </a>
        @if ($pengguna && \Illuminate\Support\Facades\Route::has('profile.edit'))
            <a href="{{ route('profile.edit') }}"
                class="group flex items-center gap-3 rounded-xl px-3 py-2.5 transition-colors duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-green-700/30 {{ $kelasItem($profilAktif) }}">
                <svg class="h-6 w-6 shrink-0 {{ $kelasIkon($profilAktif) }}" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    aria-hidden="true">
                    {!! $ikonPath('profil') !!}
                </svg>
                <span>Profil Saya</span>
            </a>
        @endif
    </div>

    @if ($menuAktivitas->isNotEmpty())
        <div class="mt-3 space-y-0.5 border-t border-slate-100 pt-3">
            <p class="px-3 pb-1.5 text-xs font-semibold uppercase tracking-wide text-slate-400">
                {{ $labelGrup }}
            </p>
            @foreach ($menuAktivitas as $item)
                @if (!empty($item['anak']))
                    <div data-dropdown-item data-terbuka="{{ $item['terbuka'] ? 'true' : 'false' }}">
                        <button type="button" data-dropdown-tombol
                            aria-expanded="{{ $item['terbuka'] ? 'true' : 'false' }}"
                            class="group flex w-full items-center justify-between rounded-xl px-3 py-2.5 text-left transition-colors duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-green-700/30 {{ $item['terbuka'] ? 'font-semibold text-green-800' : 'font-medium text-slate-600 hover:text-slate-900' }}">
                            <span class="flex items-center gap-3">
                                <svg class="h-6 w-6 shrink-0 {{ $kelasIkon($item['terbuka']) }}" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    {!! $ikonPath($item['ikon']) !!}
                                </svg>
                                <span>{{ $item['label'] }}</span>
                            </span>
                            <svg data-dropdown-panah
                                style="transform:rotate({{ $item['terbuka'] ? '90deg' : '0deg' }});transition:transform 200ms ease;"
                                class="h-4 w-4 shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true">
                                <path d="m9 18 6-6-6-6" />
                            </svg>
                        </button>

                        <div data-dropdown-isi @if (!$item['terbuka']) inert @endif
                            style="display:grid;grid-template-rows:{{ $item['terbuka'] ? '1fr' : '0fr' }};opacity:{{ $item['terbuka'] ? '1' : '0' }};transition:grid-template-rows 220ms cubic-bezier(0.4,0,0.2,1),opacity 180ms ease;">
                            <div class="overflow-hidden">
                                <div class="ml-6 mt-0.5 space-y-0.5 border-l border-slate-200 pb-1 pl-2.5">
                                    @foreach ($item['anak'] as $sub)
                                        @if ($sub['ada'])
                                            <a href="{{ route($sub['route']) }}"
                                                class="block rounded-lg px-3 py-2 transition-colors duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-green-700/30 {{ $kelasItem($sub['aktif_sekarang']) }}">
                                                {{ $sub['label'] }}
                                            </a>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                @elseif ($item['ada'])
                    <a href="{{ route($item['route']) }}"
                        class="group flex items-center gap-3 rounded-xl px-3 py-2.5 transition-colors duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-green-700/30 {{ $kelasItem($item['aktif_sekarang']) }}">
                        <svg class="h-6 w-6 shrink-0 {{ $kelasIkon($item['aktif_sekarang']) }}" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            {!! $ikonPath($item['ikon']) !!}
                        </svg>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @else
                    <span class="flex items-center justify-between px-3 py-2.5 font-medium text-slate-400">
                        <span class="flex items-center gap-3">
                            <svg class="h-6 w-6 shrink-0 text-slate-300" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true">
                                {!! $ikonPath($item['ikon']) !!}
                            </svg>
                            <span>{{ $item['label'] }}</span>
                        </span>
                        <span class="rounded-md bg-slate-100 px-2 py-0.5 text-xs">Segera</span>
                    </span>
                @endif
            @endforeach
        </div>
    @endif

    @if (\Illuminate\Support\Facades\Route::has('panduan') || \Illuminate\Support\Facades\Route::has('syarat-ketentuan'))
        <div class="mt-3 space-y-0.5 border-t border-slate-100 pt-3">
            @if (\Illuminate\Support\Facades\Route::has('panduan'))
                <a href="{{ route('panduan') }}"
                    class="group flex items-center gap-3 rounded-xl px-3 py-2.5 transition-colors duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-green-700/30 {{ $kelasItem($panduanAktif) }}">
                    <svg class="h-6 w-6 shrink-0 {{ $kelasIkon($panduanAktif) }}" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        {!! $ikonPath('panduan') !!}
                    </svg>
                    <span>Panduan</span>
                </a>
            @endif

            @if (\Illuminate\Support\Facades\Route::has('syarat-ketentuan'))
                <a href="{{ route('syarat-ketentuan') }}"
                    class="group flex items-center gap-3 rounded-xl px-3 py-2.5 transition-colors duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-green-700/30 {{ $kelasItem($syaratAktif) }}">
                    <svg class="h-6 w-6 shrink-0 {{ $kelasIkon($syaratAktif) }}" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        {!! $ikonPath('syarat') !!}
                    </svg>
                    <span>Syarat &amp; Ketentuan</span>
                </a>
            @endif
        </div>
    @endif
</nav>

@once
    @push('scripts')
        <script>
            document.addEventListener('click', (e) => {
                const tombol = e.target.closest('[data-dropdown-tombol]');
                if (!tombol) return;

                const item = tombol.closest('[data-dropdown-item]');
                const isi = item?.querySelector('[data-dropdown-isi]');
                const panah = tombol.querySelector('[data-dropdown-panah]');
                if (!item || !isi) return;

                const akanBuka = item.dataset.terbuka !== 'true';
                item.dataset.terbuka = akanBuka ? 'true' : 'false';
                tombol.setAttribute('aria-expanded', akanBuka ? 'true' : 'false');

                isi.style.gridTemplateRows = akanBuka ? '1fr' : '0fr';
                isi.style.opacity = akanBuka ? '1' : '0';
                isi.toggleAttribute('inert', !akanBuka);

                if (panah) {
                    panah.style.transform = akanBuka ? 'rotate(90deg)' : 'rotate(0deg)';
                }
            });
        </script>
    @endpush
@endonce
