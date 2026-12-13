@php
    $user = auth()->user();

    // Daftar menu. 'peran' membatasi siapa yang melihat menu itu (kosong = semua peran).
    $semuaMenu = [
        ['label' => 'Dashboard', 'route' => 'dashboard', 'aktif' => 'dashboard'],
        [
            'label' => 'Produk Saya',
            'route' => 'petani.produk.index',
            'aktif' => 'petani.produk.*',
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
        ['label' => 'Profil', 'route' => 'profile.edit', 'aktif' => 'profile.*'],
    ];

    $menu = collect($semuaMenu)
        ->filter(fn($m) => empty($m['peran']) || in_array($user->peran, $m['peran'], true))
        ->map(fn($m) => $m + ['ada' => \Illuminate\Support\Facades\Route::has($m['route'])]);
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>

<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    <div class="flex min-h-screen">

        <aside id="sidebar"
            class="fixed inset-y-0 left-0 z-40 hidden w-64 flex-col border-r border-slate-200 bg-white md:static md:flex">
            <div class="flex h-16 items-center border-b border-slate-200 px-5">
                <a href="{{ url('/') }}" class="text-lg font-bold text-green-800">{{ config('app.name') }}</a>
            </div>

            <nav class="flex-1 space-y-1 p-3">
                @foreach ($menu as $item)
                    @if ($item['ada'])
                        <a href="{{ route($item['route']) }}"
                            class="block rounded-xl px-4 py-2.5 text-sm font-medium transition duration-200
                              {{ request()->routeIs($item['aktif']) ? 'bg-green-50 text-green-800' : 'text-slate-600 hover:bg-slate-100' }}">
                            {{ $item['label'] }}
                        </a>
                    @else
                        <span
                            class="flex items-center justify-between rounded-xl px-4 py-2.5 text-sm font-medium text-slate-400">
                            {{ $item['label'] }}
                            <span class="rounded-md bg-slate-100 px-2 py-0.5 text-xs">Segera</span>
                        </span>
                    @endif
                @endforeach
            </nav>

            <div class="border-t border-slate-200 p-3">
                <p class="truncate px-4 text-sm font-semibold">{{ $user->name }}</p>
                <p class="px-4 pb-2 text-xs capitalize text-slate-500">{{ $user->peran }}</p>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full rounded-xl px-4 py-2 text-left text-sm font-medium text-slate-600 transition duration-200 hover:bg-slate-100">
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="flex h-16 items-center gap-3 border-b border-slate-200 bg-white px-4 md:px-8">
                <button id="sidebar-tombol" type="button" aria-label="Buka menu"
                    class="rounded-xl border border-slate-200 p-2 text-slate-700 md:hidden">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <h1 class="text-lg font-bold">@yield('judul', 'Dashboard')</h1>
            </header>

            <main class="flex-1 p-4 md:p-8 @hasSection('aksi_bawah')
pb-24 md:pb-8
@endif">
                @if (session('status'))
                    <div data-gulir
                        class="mb-4 scroll-mt-24 rounded-xl bg-green-50 px-4 py-3 text-sm font-medium text-green-800">
                        {{ session('status') }}</div>
                @endif

                <x-ringkasan-error />

                @yield('content')
            </main>
        </div>
    </div>

    @hasSection('aksi_bawah')
        <div class="fixed inset-x-0 bottom-0 z-30 border-t border-slate-200 bg-white p-3 md:hidden">
            @yield('aksi_bawah')
        </div>
    @endif

    <script>
        document.getElementById('sidebar-tombol')?.addEventListener('click', () => {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('hidden');
            sidebar.classList.toggle('flex');
        });
    </script>
    @stack('scripts')
</body>

</html>
