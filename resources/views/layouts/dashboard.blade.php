@php
    $user = auth()->user();
    $notifikasiPesanan = $notifikasiPesanan ?? ['jumlah' => 0, 'daftar' => [], 'kelompok' => []];
    $isiPenuh = \Illuminate\Support\Facades\View::hasSection('isi_penuh');
    $adaAksiBawah = \Illuminate\Support\Facades\View::hasSection('aksi_bawah');
    $menuAktifOverride = trim((string) \Illuminate\Support\Facades\View::yieldContent('menu_aktif'));
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Akun') | {{ config('app.name') }}</title>

    <link rel="icon" type="image/webp" href="{{ asset('favicon.webp') }}?v=1">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>

<body class="{{ $isiPenuh ? 'h-dvh overflow-hidden' : 'min-h-dvh' }} bg-slate-50 text-slate-900 antialiased">
    <div class="flex {{ $isiPenuh ? 'h-dvh' : 'min-h-dvh' }}">

        {{-- Sidebar tetap khusus desktop (memakai isi menu yang sama dengan drawer mobile) --}}
        <aside
            class="hidden w-64 shrink-0 flex-col border-r border-slate-200 bg-white {{ $isiPenuh ? 'md:static md:flex' : 'md:sticky md:top-0 md:flex md:h-dvh' }}">
            <div class="flex h-16 shrink-0 items-center border-b border-slate-200 px-5">
                <a href="{{ url('/') }}" class="text-lg font-bold text-green-800">{{ config('app.name') }}</a>
            </div>

            <x-isi-nav-akun :menu-aktif="$menuAktifOverride" />

            <div class="shrink-0 border-t border-slate-200 p-3">
                <div class="mb-2 flex items-center gap-2.5 px-3">
                    <span class="block h-9 w-9 shrink-0 overflow-hidden rounded-full bg-green-50">
                        @if ($user->fotoProfilUrl())
                            <img src="{{ $user->fotoProfilUrl() }}" alt="Foto profil"
                                class="h-full w-full object-cover">
                        @else
                            <span
                                class="flex h-full w-full items-center justify-center text-xs font-bold text-green-800">
                                {{ \Illuminate\Support\Str::of($user->name)->substr(0, 1)->upper() }}
                            </span>
                        @endif
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold text-slate-900">{{ $user->name }}</p>
                        <p class="truncate text-xs text-slate-500">{{ $user->email }}</p>
                        <p class="mt-0.5 text-[11px] font-medium capitalize text-slate-400">{{ $user->peran }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}"
                    data-konfirmasi="Anda akan keluar dari akun **{{ $user->email }}**."
                    data-konfirmasi-judul="Yakin ingin keluar?" data-konfirmasi-tombol="Ya, keluar"
                    data-konfirmasi-bahaya>
                    @csrf
                    <button type="submit"
                        class="flex w-full items-center gap-3 rounded-xl px-3 py-2 text-left text-sm font-semibold text-red-600 transition-colors duration-200 hover:text-red-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500/30">
                        <svg class="h-6 w-6 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                            <polyline points="16 17 21 12 16 7" />
                            <line x1="21" x2="9" y1="12" y2="12" />
                        </svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            {{-- Bar atas khusus HP --}}
            <header class="flex h-14 shrink-0 items-center gap-3 border-b border-slate-200 bg-white px-4 md:hidden">
                <button id="sidebar-tombol" type="button" aria-label="Buka menu" aria-expanded="false"
                    aria-controls="menu-mobile" data-drawer-buka="menu-mobile"
                    class="rounded-xl border border-slate-200 p-2 text-slate-700">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <a href="{{ url('/') }}" class="font-bold text-green-800">{{ config('app.name') }}</a>
                <div class="ml-auto">
                    <x-lonceng-notifikasi :notifikasi="$notifikasiPesanan" />
                </div>
            </header>

            <main
                class="flex min-h-0 flex-1 flex-col p-4 pb-20 md:px-10 md:py-8 {{ $isiPenuh ? 'overflow-y-auto md:pb-8' : '' }} {{ $adaAksiBawah ? 'pb-24 md:pb-8' : '' }}">
                <div class="mb-5 flex shrink-0 items-start justify-between gap-4">
                    <div>
                        <h1 class="text-2xl font-bold">@yield('judul', 'Akun')</h1>
                        @hasSection('subjudul')
                            <p class="mt-1 text-sm text-slate-600">@yield('subjudul')</p>
                        @endif
                    </div>

                    <div class="hidden shrink-0 md:block">
                        <x-lonceng-notifikasi :notifikasi="$notifikasiPesanan" />
                    </div>
                </div>

                @if (session('status'))
                    <div data-gulir
                        class="mb-4 scroll-mt-24 rounded-xl bg-green-50 px-4 py-3 text-sm font-medium text-green-800">
                        {{ session('status') }}</div>
                @endif

                <x-ringkasan-error />

                {{-- Halaman dengan @section('isi_penuh') mengisi sisa tinggi layar, lalu mengatur gulirnya sendiri --}}
                @hasSection('isi_penuh')
                    <div class="flex min-h-[24rem] flex-1 flex-col">
                        @yield('content')
                    </div>
                @else
                    @yield('content')
                @endif
            </main>
        </div>
    </div>

    {{-- Drawer mobile yang sama persis dengan halaman publik --}}
    <x-drawer-menu class="md:hidden" :menu-aktif="$menuAktifOverride" />

    @if ($adaAksiBawah)
        <div class="fixed inset-x-0 bottom-0 z-30 border-t border-slate-200 bg-white p-3 md:hidden">
            @yield('aksi_bawah')
        </div>
    @else
        <x-nav-bawah class="md:hidden" />
    @endif

    @stack('scripts')
</body>

</html>
