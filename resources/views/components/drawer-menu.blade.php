@props([
    'id' => 'menu-mobile',
    'menuAktif' => '',
])

@php
    $pengguna = auth()->user();
@endphp

<div id="{{ $id }}" role="dialog" aria-modal="true" aria-label="Menu navigasi"
    {{ $attributes->merge(['class' => 'fixed inset-0 z-40 hidden']) }}>
    <div class="absolute inset-0 bg-slate-900/40" data-menu-tutup></div>

    <aside class="relative flex h-full w-72 max-w-[85vw] flex-col bg-white shadow-xl">
        <div class="flex shrink-0 items-center gap-3 border-b border-slate-200 px-4 py-4">
            @if ($pengguna)
                <a href="{{ route('profile.edit') }}"
                    class="block h-10 w-10 shrink-0 overflow-hidden rounded-full bg-green-50">
                    @if ($pengguna->fotoProfilUrl())
                        <img src="{{ $pengguna->fotoProfilUrl() }}" alt="Foto profil" class="h-full w-full object-cover">
                    @else
                        <span class="flex h-full w-full items-center justify-center text-sm font-bold text-green-800">
                            {{ \Illuminate\Support\Str::of($pengguna->name)->substr(0, 1)->upper() }}
                        </span>
                    @endif
                </a>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-bold text-slate-900">{{ $pengguna->name }}</p>
                    <p class="truncate text-xs text-slate-500">{{ $pengguna->email }}</p>
                    <p class="mt-0.5 text-[11px] font-medium capitalize text-slate-400">{{ $pengguna->peran }}</p>
                </div>
            @else
                <div class="min-w-0 flex-1">
                    <p class="text-base font-bold text-green-800">{{ config('app.name') }}</p>
                    <p class="text-xs text-slate-500">Hasil tani langsung dari petani</p>
                </div>
            @endif

            <button type="button" data-menu-tutup aria-label="Tutup menu"
                class="rounded-xl p-1.5 text-slate-500 transition hover:bg-slate-100 hover:text-slate-900">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <x-isi-nav-akun :menu-aktif="$menuAktif" />

        <div class="shrink-0 border-t border-slate-200 p-3">
            @if ($pengguna)
                <form method="POST" action="{{ route('logout') }}"
                    data-konfirmasi="Anda akan keluar dari akun **{{ $pengguna->email }}**."
                    data-konfirmasi-judul="Yakin ingin keluar?" data-konfirmasi-tombol="Ya, keluar"
                    data-konfirmasi-bahaya>
                    @csrf
                    <button type="submit"
                        class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left text-sm font-semibold text-red-600 transition-colors duration-200 hover:text-red-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500/30">
                        <svg class="h-6 w-6 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                            <polyline points="16 17 21 12 16 7" />
                            <line x1="21" x2="9" y1="12" y2="12" />
                        </svg>
                        <span>Keluar</span>
                    </button>
                </form>
            @else
                <div class="flex gap-2">
                    <a href="{{ route('login') }}"
                        class="flex-1 rounded-xl border border-green-800 py-2.5 text-center text-sm font-semibold text-green-800 transition hover:bg-green-50">Masuk</a>
                    <a href="{{ route('register') }}"
                        class="flex-1 rounded-xl bg-green-800 py-2.5 text-center text-sm font-semibold text-white transition hover:bg-green-900">Daftar</a>
                </div>
            @endif
        </div>
    </aside>
</div>

@once
    @push('scripts')
        <script>
            (() => {
                let kunciAsli = false;

                const setTerbuka = (drawer, tombol, buka) => {
                    const sedangTertutup = drawer.classList.contains('hidden');
                    if (buka && sedangTertutup) {
                        kunciAsli = document.body.classList.contains('overflow-hidden');
                        document.body.classList.add('overflow-hidden');
                    } else if (!buka && !sedangTertutup && !kunciAsli) {
                        document.body.classList.remove('overflow-hidden');
                    }

                    drawer.classList.toggle('hidden', !buka);
                    tombol?.setAttribute('aria-expanded', buka ? 'true' : 'false');
                };

                document.addEventListener('click', (e) => {
                    const tombolBuka = e.target.closest('[data-drawer-buka]');
                    if (tombolBuka) {
                        const drawer = document.getElementById(tombolBuka.dataset.drawerBuka);
                        if (!drawer) return;
                        setTerbuka(drawer, tombolBuka, drawer.classList.contains('hidden'));
                        return;
                    }

                    const tombolTutup = e.target.closest('[data-menu-tutup]');
                    if (tombolTutup) {
                        const drawer = tombolTutup.closest('[role="dialog"]');
                        if (!drawer) return;
                        const pemicu = document.querySelector(`[data-drawer-buka="${drawer.id}"]`);
                        setTerbuka(drawer, pemicu, false);
                    }
                });

                document.addEventListener('keydown', (e) => {
                    if (e.key !== 'Escape') return;
                    document.querySelectorAll('[role="dialog"]:not(.hidden)').forEach((drawer) => {
                        if (!drawer.querySelector('[data-menu-tutup]')) return;
                        const pemicu = document.querySelector(`[data-drawer-buka="${drawer.id}"]`);
                        setTerbuka(drawer, pemicu, false);
                    });
                });
            })
            ();
        </script>
    @endpush
@endonce
