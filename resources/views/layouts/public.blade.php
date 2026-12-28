@php
    $menuPublik = collect([
        ['label' => 'Pasar', 'route' => 'etalase', 'aktif' => 'etalase'],
        ['label' => 'Diskon', 'route' => 'pojok-surplus', 'aktif' => 'pojok-surplus'],
        ['label' => 'Mitra', 'route' => 'distributor.index', 'aktif' => 'distributor.*'],
    ])->filter(fn($m) => \Illuminate\Support\Facades\Route::has($m['route']));

    $menuKategori = $menuKategori ?? [];
    $pengguna = auth()->user();
    $notifikasiPesanan = $notifikasiPesanan ?? ['jumlah' => 0, 'daftar' => [], 'kelompok' => []];

    // Kolom cari menyesuaikan halaman yang sedang dibuka.
    $cari = match (true) {
        request()->routeIs('pojok-surplus') => [
            'aksi' => route('pojok-surplus'),
            'info' => 'Cari produk diskon atau nama toko...',
        ],
        request()->routeIs('distributor.*') => [
            'aksi' => route('distributor.index'),
            'info' => 'Cari nama usaha, komoditas, atau kota...',
        ],
        default => [
            'aksi' => route('etalase'),
            'info' => 'Cari sayur, beras, buah, atau nama toko...',
        ],
    };
    $nilaiCari = request()->routeIs('etalase', 'pojok-surplus', 'distributor.index') ? request('q') : '';
    $adaAksiBawah = trim($__env->yieldContent('aksi_bawah')) !== '';

    $menuDrawerAktivitas = $pengguna
        ? collect([
            [
                'label' => 'Daftar Produk',
                'route' => 'petani.produk.index',
                'aktif' => ['petani.produk.index', 'petani.produk.edit'],
                'peran' => ['petani'],
            ],
            [
                'label' => 'Tambah Produk',
                'route' => 'petani.produk.create',
                'aktif' => 'petani.produk.create',
                'peran' => ['petani'],
            ],
            [
                'label' => 'Pesanan Masuk',
                'route' => 'petani.pesanan.index',
                'aktif' => 'petani.pesanan.*',
                'peran' => ['petani'],
            ],
            [
                'label' => 'Belanjaan Saya',
                'route' => 'pembeli.pesanan.index',
                'aktif' => 'pembeli.pesanan.*',
                'peran' => ['petani'],
            ],
            [
                'label' => 'Pesanan Saya',
                'route' => 'pembeli.pesanan.index',
                'aktif' => 'pembeli.pesanan.*',
                'peran' => ['konsumen', 'distributor'],
            ],
            [
                'label' => 'Buka Lapak',
                'route' => 'akun.buka-lapak.create',
                'aktif' => 'akun.buka-lapak.*',
                'peran' => ['konsumen'],
            ],
            [
                'label' => 'Dashboard Admin',
                'route' => 'admin.dashboard',
                'aktif' => 'admin.dashboard',
                'peran' => ['admin'],
            ],
            [
                'label' => 'Manajemen Akun',
                'route' => 'admin.akun.index',
                'aktif' => 'admin.akun.*',
                'peran' => ['admin'],
            ],
            [
                'label' => 'Moderasi Produk',
                'route' => 'admin.produk.index',
                'aktif' => 'admin.produk.*',
                'peran' => ['admin'],
            ],
            [
                'label' => 'Moderasi Ulasan',
                'route' => 'admin.ulasan.index',
                'aktif' => 'admin.ulasan.*',
                'peran' => ['admin'],
            ],
        ])->filter(
            fn($m) => in_array($pengguna->peran, $m['peran'], true) &&
                \Illuminate\Support\Facades\Route::has($m['route']),
        )
        : collect();

    $urlBeranda = \Illuminate\Support\Facades\Route::has('beranda') ? route('beranda') : url('/');
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name'))</title>

    <link rel="icon" type="image/webp" href="{{ asset('favicon.webp') }}?v=1">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>

<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">

    {{-- Header menempel di atas saat digulir; kolom cari ikut menempel --}}
    <header class="sticky top-0 z-30 border-b border-slate-200 bg-white">
        <div
            class="mx-auto flex max-w-screen-2xl flex-wrap items-center gap-x-3 gap-y-2 px-4 py-3 lg:h-16 lg:flex-nowrap lg:gap-x-6 lg:py-0">
            {{-- Tombol hamburger di kiri atas khusus mobile (seragam dengan dashboard) --}}
            <button id="menu-tombol" type="button" aria-label="Buka menu" aria-expanded="false"
                aria-controls="menu-mobile" data-drawer-buka="menu-mobile"
                class="rounded-xl border border-slate-200 p-2 text-slate-700 lg:hidden">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>

            <a href="{{ url('/') }}"
                class="mr-auto text-lg font-bold text-green-800 lg:mr-0">{{ config('app.name') }}</a>

            <nav class="hidden items-center gap-6 text-sm font-semibold lg:flex">
                @foreach ($menuPublik as $m)
                    @php $sedangAktif = request()->routeIs($m['aktif']); @endphp
                    <a href="{{ route($m['route']) }}"
                        class="border-b-2 py-1 transition duration-200 {{ $sedangAktif ? 'border-green-800 text-green-800' : 'border-transparent text-slate-600 hover:text-green-800' }}">
                        {{ $m['label'] }}
                    </a>
                @endforeach

                {{-- Dropdown kategori: terbuka saat diklik, tanpa ikon +/- --}}
                @if ($menuKategori)
                    <div class="relative" data-kategori-wrap>
                        <button type="button" data-kategori-tombol aria-expanded="false"
                            class="border-b-2 border-transparent py-1 transition duration-200 hover:text-green-800 {{ request()->routeIs('etalase') && request('kategori') ? 'text-green-800' : 'text-slate-600' }}">
                            Kategori
                        </button>
                        <div data-kategori-panel
                            class="absolute left-0 top-full z-40 mt-2 hidden w-56 rounded-xl border border-slate-200 bg-white p-1.5 shadow-lg">
                            @foreach ($menuKategori as $id => $nama)
                                <a href="{{ route('etalase', ['kategori' => $id]) }}"
                                    class="block rounded-lg px-3 py-2 text-sm font-medium text-slate-700 transition duration-200 hover:bg-green-50 hover:text-green-800 {{ (string) request('kategori') === (string) $id ? 'bg-green-50 text-green-800' : '' }}">
                                    {{ $nama }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </nav>

            {{-- Kolom cari: baris sendiri di layar kecil, memenuhi sisa ruang di layar lebar --}}
            <form method="GET" action="{{ $cari['aksi'] }}" role="search"
                class="order-last w-full lg:order-none lg:w-auto lg:flex-1">
                <label for="cari-header" class="sr-only">Cari</label>
                <div class="relative">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m21 21-4.35-4.35M17 11a6 6 0 1 1-12 0 6 6 0 0 1 12 0Z" />
                    </svg>
                    <input id="cari-header" type="search" name="q" maxlength="100" value="{{ $nilaiCari }}"
                        placeholder="{{ $cari['info'] }}"
                        class="w-full rounded-xl border border-transparent bg-slate-100 py-2 pl-9 pr-3 text-sm placeholder:text-slate-400 focus:border-green-800 focus:bg-white focus:outline-none focus:ring-1 focus:ring-green-800">
                </div>
            </form>

            <div class="flex items-center gap-2">
                @if ($pengguna)
                    <x-lonceng-notifikasi :notifikasi="$notifikasiPesanan" />

                    {{-- Avatar kanan atas hanya tampil di desktop; di mobile pindah ke drawer kiri --}}
                    <a href="{{ route('profile.edit') }}" aria-label="Profil saya" title="Profil saya"
                        class="hidden h-10 w-10 shrink-0 overflow-hidden rounded-full ring-2 ring-transparent transition duration-200 hover:ring-green-800 lg:block">
                        @if ($pengguna->fotoProfilUrl())
                            <img src="{{ $pengguna->fotoProfilUrl() }}" alt="Foto profil"
                                class="h-full w-full object-cover">
                        @else
                            <span
                                class="flex h-full w-full items-center justify-center bg-green-50 text-sm font-bold text-green-800">
                                {{ \Illuminate\Support\Str::of($pengguna->name)->substr(0, 1)->upper() }}
                            </span>
                        @endif
                    </a>
                @else
                    <div class="flex items-center gap-2">
                        <a href="{{ route('login') }}"
                            class="rounded-xl bg-green-800 px-3.5 py-2 text-sm font-semibold text-white transition duration-200 hover:bg-green-900 sm:bg-transparent sm:px-4 sm:text-green-800 sm:hover:bg-green-50">Masuk</a>
                        <a href="{{ route('register') }}"
                            class="hidden rounded-xl bg-green-800 px-4 py-2 text-sm font-semibold text-white transition duration-200 hover:bg-green-900 sm:inline-block">Daftar</a>
                    </div>
                @endif
            </div>
        </div>
    </header>

    {{-- Drawer navigasi geser kiri khusus mobile (tanpa daftar Kategori) --}}
    <x-drawer-menu class="lg:hidden" />

    @hasSection('breadcrumb')
        <div class="mx-auto max-w-screen-2xl px-4 pt-6">
            @yield('breadcrumb')
        </div>
    @endif

    <main class="{{ $adaAksiBawah ? 'pb-24 md:pb-0' : '' }}">
        @yield('content')
    </main>

    <footer class="mt-16 border-t border-slate-200 bg-white {{ $adaAksiBawah ? '' : 'pb-16 lg:pb-0' }}">
        <div
            class="mx-auto flex max-w-screen-2xl flex-col gap-6 px-4 py-8 text-sm md:flex-row md:items-start md:justify-between">
            <div>
                <p class="font-bold text-green-800">{{ config('app.name') }}</p>
                <p class="mt-1 text-slate-500">Perdagangan hasil pertanian langsung untuk Pulau Jawa.</p>
            </div>
            <nav class="flex flex-wrap gap-x-6 gap-y-2 text-slate-600">
                @foreach ($menuPublik as $m)
                    <a href="{{ route($m['route']) }}"
                        class="transition duration-200 hover:text-green-800">{{ $m['label'] }}</a>
                @endforeach
                <a href="{{ route('panduan') }}" class="transition duration-200 hover:text-green-800">Panduan</a>
                <a href="{{ route('syarat-ketentuan') }}" class="transition duration-200 hover:text-green-800">Syarat
                    &amp; Ketentuan</a>
            </nav>
        </div>
    </footer>

    {{-- Bar aksi menempel di bawah layar (khusus halaman dengan tombol beli), hanya muncul di mobile --}}
    @if ($adaAksiBawah)
        <div class="fixed inset-x-0 bottom-0 z-30 border-t border-slate-200 bg-white p-3 md:hidden">
            @yield('aksi_bawah')
        </div>
    @else
        <x-nav-bawah class="lg:hidden" />
    @endif

    <script>
        // Dropdown Kategori di desktop dibuka lewat klik (bukan hover)
        (() => {
            const wrap = document.querySelector('[data-kategori-wrap]');
            if (!wrap) return;
            const tombol = wrap.querySelector('[data-kategori-tombol]');
            const panel = wrap.querySelector('[data-kategori-panel]');

            const tutup = () => {
                panel.classList.add('hidden');
                tombol.setAttribute('aria-expanded', 'false');
            };

            tombol.addEventListener('click', () => {
                const akanBuka = panel.classList.contains('hidden');
                panel.classList.toggle('hidden', !akanBuka);
                tombol.setAttribute('aria-expanded', akanBuka ? 'true' : 'false');
            });

            document.addEventListener('click', (e) => {
                if (!wrap.contains(e.target)) tutup();
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') tutup();
            });
        })();
    </script>
    @stack('scripts')
</body>

</html>
