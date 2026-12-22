@php
    $menuPublik = collect([
        ['label' => 'Etalase', 'route' => 'etalase', 'aktif' => 'etalase'],
        ['label' => 'Pojok Surplus', 'route' => 'pojok-surplus', 'aktif' => 'pojok-surplus'],
        ['label' => 'Distributor', 'route' => 'distributor.index', 'aktif' => 'distributor.*'],
    ])->filter(fn($m) => \Illuminate\Support\Facades\Route::has($m['route']));

    $pengguna = auth()->user();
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
            class="mx-auto flex max-w-screen-2xl flex-wrap items-center gap-x-4 gap-y-2 px-4 py-3 md:h-16 md:flex-nowrap md:py-0">
            <a href="{{ url('/') }}"
                class="mr-auto text-lg font-bold text-green-800 md:mr-2">{{ config('app.name') }}</a>

            <nav class="hidden items-center gap-6 text-sm font-semibold md:flex md:flex-1 md:justify-center">
                @foreach ($menuPublik as $m)
                    <a href="{{ route($m['route']) }}"
                        class="transition duration-200 {{ request()->routeIs($m['aktif']) ? 'text-green-800' : 'text-slate-600 hover:text-green-800' }}">
                        {{ $m['label'] }}
                    </a>
                @endforeach
            </nav>

            {{-- Kolom cari: baris sendiri di HP, di tengah-kanan pada layar lebar --}}
            <form method="GET" action="{{ route('etalase') }}" role="search"
                class="order-last w-full md:order-none md:w-64">
                <label for="cari-header" class="sr-only">Cari produk atau toko</label>
                <div class="relative">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m21 21-4.35-4.35M17 11a6 6 0 1 1-12 0 6 6 0 0 1 12 0Z" />
                    </svg>
                    <input id="cari-header" type="search" name="q" maxlength="100"
                        value="{{ request()->routeIs('etalase', 'pojok-surplus') ? request('q') : '' }}"
                        placeholder="Cari produk atau toko"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2 pl-9 pr-3 text-sm placeholder:text-slate-400 focus:border-green-800 focus:bg-white focus:outline-none focus:ring-1 focus:ring-green-800">
                </div>
            </form>

            <div class="flex items-center gap-2">
                @if ($pengguna)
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
                    <div class="hidden items-center gap-2 md:flex">
                        <a href="{{ route('login') }}"
                            class="rounded-xl px-4 py-2 text-sm font-semibold text-green-800 transition duration-200 hover:bg-green-50">Masuk</a>
                        <a href="{{ route('register') }}"
                            class="rounded-xl bg-green-800 px-4 py-2 text-sm font-semibold text-white transition duration-200 hover:bg-green-900">Daftar</a>
                    </div>
                @endif

                <button id="menu-tombol" type="button" aria-label="Buka menu"
                    class="rounded-xl border border-slate-200 p-2 text-slate-700 md:hidden">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>

        <div id="menu-mobile" class="hidden border-t border-slate-200 bg-white px-4 py-3 md:hidden">
            @foreach ($menuPublik as $m)
                <a href="{{ route($m['route']) }}"
                    class="block py-2 text-sm font-semibold text-slate-700">{{ $m['label'] }}</a>
            @endforeach
            @if ($pengguna)
                <a href="{{ route('profile.edit') }}" class="block py-2 text-sm font-semibold text-green-800">Profil
                    saya</a>
            @else
                <a href="{{ route('login') }}" class="block py-2 text-sm font-semibold text-green-800">Masuk</a>
                <a href="{{ route('register') }}" class="block py-2 text-sm font-semibold text-green-800">Daftar</a>
            @endif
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
