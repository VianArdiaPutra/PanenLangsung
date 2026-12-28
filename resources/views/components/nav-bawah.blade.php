@php
    $pengguna = auth()->user();

    $ruteTransaksi = match (true) {
        !$pengguna => route('login'),
        $pengguna->adalah('admin') && \Illuminate\Support\Facades\Route::has('admin.dashboard') => route(
            'admin.dashboard',
        ),
        \Illuminate\Support\Facades\Route::has('pembeli.pesanan.index') => route('pembeli.pesanan.index'),
        default => route('profile.edit'),
    };

    $aktifPasar = request()->routeIs('etalase');
    $aktifDiskon = request()->routeIs('pojok-surplus');
    $aktifMitra = request()->routeIs('distributor.*');
    $aktifTransaksi = request()->routeIs('pembeli.pesanan.*', 'petani.pesanan.*', 'pesanan.*');
@endphp

<nav aria-label="Navigasi bawah"
    {{ $attributes->merge(['class' => 'fixed inset-x-0 bottom-0 z-30 grid grid-cols-4 border-t border-slate-200 bg-white/95 backdrop-blur']) }}>
    <a href="{{ route('etalase') }}"
        class="flex flex-col items-center justify-center gap-0.5 py-2 text-[11px] transition {{ $aktifPasar ? 'font-semibold text-green-800' : 'font-medium text-slate-500' }}">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72" />
        </svg>
        <span>Pasar</span>
    </a>

    <a href="{{ route('pojok-surplus') }}"
        class="flex flex-col items-center justify-center gap-0.5 py-2 text-[11px] transition {{ $aktifDiskon ? 'font-semibold text-green-800' : 'font-medium text-slate-500' }}">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />
        </svg>
        <span>Diskon</span>
    </a>

    <a href="{{ route('distributor.index') }}"
        class="flex flex-col items-center justify-center gap-0.5 py-2 text-[11px] transition {{ $aktifMitra ? 'font-semibold text-green-800' : 'font-medium text-slate-500' }}">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
        </svg>
        <span>Mitra</span>
    </a>

    <a href="{{ $ruteTransaksi }}"
        class="flex flex-col items-center justify-center gap-0.5 py-2 text-[11px] transition {{ $aktifTransaksi ? 'font-semibold text-green-800' : 'font-medium text-slate-500' }}">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z" />
        </svg>
        <span>Transaksi</span>
    </a>
</nav>
