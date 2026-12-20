@php
    $menuPublik = collect([
        ['label' => 'Etalase', 'route' => 'etalase', 'aktif' => 'etalase'],
        ['label' => 'Pojok Surplus', 'route' => 'pojok-surplus', 'aktif' => 'pojok-surplus'],
        ['label' => 'Distributor', 'route' => 'distributor.index', 'aktif' => 'distributor.*'],
    ])->filter(fn($m) => \Illuminate\Support\Facades\Route::has($m['route']));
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

    <header class="sticky top-0 z-30 border-b border-slate-200 bg-white">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4">
            <a href="{{ url('/') }}" class="text-lg font-bold text-green-800">{{ config('app.name') }}</a>

            <nav class="hidden flex-1 items-center justify-center gap-8 text-sm font-semibold md:flex">
                @foreach ($menuPublik as $m)
                    <a href="{{ route($m['route']) }}"
                        class="transition duration-200 {{ request()->routeIs($m['aktif']) ? 'text-green-800' : 'text-slate-600 hover:text-green-800' }}">
                        {{ $m['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="hidden items-center gap-2 md:flex">
                @auth
                    <a href="{{ route('dashboard') }}"
                        class="rounded-xl bg-green-800 px-4 py-2 text-sm font-semibold text-white transition duration-200 hover:bg-green-900">Dashboard</a>
                @else
                    <a href="{{ route('login') }}"
                        class="rounded-xl px-4 py-2 text-sm font-semibold text-green-800 transition duration-200 hover:bg-green-50">Masuk</a>
                    <a href="{{ route('register') }}"
                        class="rounded-xl bg-green-800 px-4 py-2 text-sm font-semibold text-white transition duration-200 hover:bg-green-900">Daftar</a>
                @endauth
            </div>

            <button id="menu-tombol" type="button" aria-label="Buka menu"
                class="rounded-xl border border-slate-200 p-2 text-slate-700 md:hidden">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        <div id="menu-mobile" class="hidden border-t border-slate-200 bg-white px-4 py-3 md:hidden">
            @foreach ($menuPublik as $m)
                <a href="{{ route($m['route']) }}"
                    class="block py-2 text-sm font-semibold text-slate-700">{{ $m['label'] }}</a>
            @endforeach
            @auth
                <a href="{{ route('dashboard') }}" class="block py-2 text-sm font-semibold text-green-800">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="block py-2 text-sm font-semibold text-green-800">Masuk</a>
                <a href="{{ route('register') }}" class="block py-2 text-sm font-semibold text-green-800">Daftar</a>
            @endauth
        </div>
    </header>

    @hasSection('breadcrumb')
        <div class="mx-auto max-w-6xl px-4 pt-6">
            @yield('breadcrumb')
        </div>
    @endif

    <main class="@hasSection('aksi_bawah')
pb-24 md:pb-0
@endif">
        @yield('content')
    </main>

    <footer class="mt-16 bg-green-900 text-green-50">
        <div
            class="mx-auto flex max-w-6xl flex-col gap-6 px-4 py-8 text-sm md:flex-row md:items-start md:justify-between">
            <div>
                <p class="font-semibold">{{ config('app.name') }}</p>
                <p class="mt-1 text-green-100">Perdagangan hasil pertanian langsung untuk Pulau Jawa.</p>
            </div>
            <nav class="flex flex-wrap gap-x-6 gap-y-2 text-green-100">
                @foreach ($menuPublik as $m)
                    <a href="{{ route($m['route']) }}"
                        class="transition duration-200 hover:text-white">{{ $m['label'] }}</a>
                @endforeach
                <a href="{{ route('syarat-ketentuan') }}" class="transition duration-200 hover:text-white">Syarat &amp;
                    Ketentuan</a>
            </nav>
        </div>
        <div class="border-t border-green-800">
            <p class="mx-auto max-w-6xl px-4 py-4 text-xs text-green-200">&copy; {{ date('Y') }}
                {{ config('app.name') }}</p>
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
