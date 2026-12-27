@php
    $menuPublik = collect([
        ['label' => 'Pasar Tani', 'route' => 'etalase', 'aktif' => 'etalase'],
        ['label' => 'Diskon Panen', 'route' => 'pojok-surplus', 'aktif' => 'pojok-surplus'],
        ['label' => 'Mitra Grosir', 'route' => 'distributor.index', 'aktif' => 'distributor.*'],
    ])->filter(fn($m) => \Illuminate\Support\Facades\Route::has($m['route']));

    $menuKategori = $menuKategori ?? [];
    $pengguna = auth()->user();
    $notifikasiPesanan = $notifikasiPesanan ?? ['jumlah' => 0, 'daftar' => []];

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
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name'))</title>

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
            class="mx-auto flex max-w-screen-2xl flex-wrap items-center gap-x-6 gap-y-2 px-4 py-3 lg:h-16 lg:flex-nowrap lg:py-0">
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

                {{-- Dropdown kategori: terbuka saat disentuh kursor atau difokus (keyboard) --}}
                @if ($menuKategori)
                    <div class="group relative">
                        <button type="button"
                            class="inline-flex items-center gap-1.5 transition duration-200 group-hover:text-green-800 group-focus-within:text-green-800 {{ request()->routeIs('etalase') && request('kategori') ? 'text-green-800' : 'text-slate-600' }}">
                            Kategori
                            <span class="relative flex h-3.5 w-3.5 shrink-0 items-center justify-center">
                                <span class="block h-px w-2.5 bg-current"></span>
                                <span
                                    class="absolute block h-2.5 w-px bg-current transition-all duration-200 ease-out group-hover:scale-y-0 group-hover:opacity-0 group-focus-within:scale-y-0 group-focus-within:opacity-0"></span>
                            </span>
                        </button>
                        <div
                            class="invisible absolute left-0 top-full z-40 pt-2 opacity-0 transition duration-200 group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100">
                            <div class="w-56 rounded-xl border border-slate-200 bg-white p-1.5 shadow-lg">
                                @foreach ($menuKategori as $id => $nama)
                                    <a href="{{ route('etalase', ['kategori' => $id]) }}"
                                        class="block rounded-lg px-3 py-2 text-sm font-medium text-slate-700 transition duration-200 hover:bg-green-50 hover:text-green-800">{{ $nama }}</a>
                                @endforeach
                            </div>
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

                    <a href="{{ route('profile.edit') }}" aria-label="Profil saya" title="Profil saya"
                        class="block h-10 w-10 shrink-0 overflow-hidden rounded-full ring-2 ring-transparent transition duration-200 hover:ring-green-800">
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
                    <div class="hidden items-center gap-2 sm:flex">
                        <a href="{{ route('login') }}"
                            class="rounded-xl px-4 py-2 text-sm font-semibold text-green-800 transition duration-200 hover:bg-green-50">Masuk</a>
                        <a href="{{ route('register') }}"
                            class="rounded-xl bg-green-800 px-4 py-2 text-sm font-semibold text-white transition duration-200 hover:bg-green-900">Daftar</a>
                    </div>
                @endif

                <button id="menu-tombol" type="button" aria-label="Buka menu"
                    class="rounded-xl border border-slate-200 p-2 text-slate-700 lg:hidden">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>

        <div id="menu-mobile" class="hidden border-t border-slate-200 bg-white px-4 py-3 lg:hidden">
            @foreach ($menuPublik as $m)
                <a href="{{ route($m['route']) }}"
                    class="block border-l-2 py-2 pl-2.5 text-sm font-semibold {{ request()->routeIs($m['aktif']) ? 'border-green-800 text-green-800' : 'border-transparent text-slate-700' }}">{{ $m['label'] }}</a>
            @endforeach

            @if ($menuKategori)
                <p
                    class="mt-2 border-t border-slate-100 pt-3 text-xs font-semibold uppercase tracking-wide text-slate-400">
                    Kategori</p>
                @foreach ($menuKategori as $id => $nama)
                    <a href="{{ route('etalase', ['kategori' => $id]) }}"
                        class="block py-1.5 pl-2 text-sm text-slate-600">{{ $nama }}</a>
                @endforeach
            @endif

            <div class="mt-2 border-t border-slate-100 pt-2">
                @if ($pengguna)
                    <a href="{{ route('profile.edit') }}"
                        class="block py-2 text-sm font-semibold text-green-800">Profil saya</a>
                @else
                    <div class="sm:hidden">
                        <a href="{{ route('login') }}"
                            class="block py-2 text-sm font-semibold text-green-800">Masuk</a>
                        <a href="{{ route('register') }}"
                            class="block py-2 text-sm font-semibold text-green-800">Daftar</a>
                    </div>
                @endif
            </div>
        </div>
    </header>

    @hasSection('breadcrumb')
        <div class="mx-auto max-w-screen-2xl px-4 pt-6">
            @yield('breadcrumb')
        </div>
    @endif

    <main class="@hasSection('aksi_bawah')
pb-24 md:pb-0
@endif">
        @yield('content')
    </main>

    <footer class="mt-16 border-t border-slate-200 bg-white">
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
                <a href="{{ route('syarat-ketentuan') }}" class="transition duration-200 hover:text-green-800">Syarat
                    &amp; Ketentuan</a>
            </nav>
        </div>
    </footer>

    {{-- Bar aksi menempel di bawah layar, hanya muncul di mobile --}}
    @hasSection('aksi_bawah')
        <div class="fixed inset-x-0 bottom-0 z-30 border-t border-slate-200 bg-white p-3 md:hidden">
            @yield('aksi_bawah')
        </div>
    @endif

    <script>
        document.getElementById('menu-tombol')?.addEventListener('click', () => {
            document.getElementById('menu-mobile').classList.toggle('hidden');
        });
    </script>
    @stack('scripts')
</body>

</html>
