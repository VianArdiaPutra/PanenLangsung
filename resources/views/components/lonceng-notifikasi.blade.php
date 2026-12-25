@props(['notifikasi' => ['jumlah' => 0, 'daftar' => []]])

@php($pengguna = auth()->user())

@if ($pengguna && $pengguna->bisaMemesan())
    <div class="relative" data-notif-wrap>
        <button type="button" data-notif-tombol aria-label="Notifikasi" aria-expanded="false"
            class="relative flex h-10 w-10 items-center justify-center rounded-full text-slate-600 transition duration-200 hover:bg-slate-100 hover:text-slate-900">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
            </svg>
            @if ($notifikasi['jumlah'] > 0)
                <span
                    class="absolute right-1 top-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-red-600 px-1 text-[10px] font-bold leading-none text-white">
                    {{ $notifikasi['jumlah'] > 9 ? '9+' : $notifikasi['jumlah'] }}
                </span>
            @endif
        </button>

        <div data-notif-panel
            class="absolute right-0 top-full z-50 mt-2 hidden w-80 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-lg sm:w-96">
            <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
                <p class="text-sm font-bold text-slate-900">Notifikasi</p>
                @if ($notifikasi['jumlah'] > 0)
                    <span class="rounded-full bg-red-50 px-2 py-0.5 text-xs font-semibold text-red-700">
                        {{ $notifikasi['jumlah'] }} perlu perhatian
                    </span>
                @endif
            </div>

            <div class="max-h-80 divide-y divide-slate-100 overflow-y-auto">
                @forelse ($notifikasi['daftar'] as $n)
                    <a href="{{ $n['url'] }}" class="flex items-start gap-3 px-4 py-3 transition hover:bg-slate-50">
                        <span
                            class="mt-1.5 h-2 w-2 shrink-0 rounded-full {{ $n['penting'] ? 'bg-red-600' : 'bg-slate-300' }}"></span>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold text-slate-900">{{ $n['judul'] }}</p>
                            <p class="mt-0.5 text-xs text-slate-600">{{ $n['keterangan'] }}</p>
                            <p class="mt-1 text-[11px] text-slate-400">{{ $n['waktu'] }}</p>
                        </div>
                    </a>
                @empty
                    <div class="px-4 py-8 text-center">
                        <p class="text-sm font-medium text-slate-700">Belum ada notifikasi</p>
                        <p class="mt-1 text-xs text-slate-500">Pembaruan status pesanan akan muncul di sini.</p>
                    </div>
                @endforelse
            </div>

            <div
                class="flex items-center justify-between border-t border-slate-100 bg-slate-50 px-4 py-2.5 text-xs font-semibold">
                @if ($pengguna->adalah('petani') && \Illuminate\Support\Facades\Route::has('petani.pesanan.index'))
                    <a href="{{ route('petani.pesanan.index') }}" class="text-green-800 hover:underline">Pesanan
                        Masuk</a>
                @endif
                @if (\Illuminate\Support\Facades\Route::has('pembeli.pesanan.index'))
                    <a href="{{ route('pembeli.pesanan.index') }}" class="ml-auto text-green-800 hover:underline">
                        {{ $pengguna->adalah('petani') ? 'Belanjaan Saya' : 'Pesanan Saya' }}
                    </a>
                @endif
            </div>
        </div>
    </div>

    @once
        @push('scripts')
            <script>
                document.addEventListener('click', (e) => {
                    const tombol = e.target.closest('[data-notif-tombol]');
                    if (tombol) {
                        const wrap = tombol.closest('[data-notif-wrap]');
                        const panel = wrap.querySelector('[data-notif-panel]');
                        const akanBuka = panel.classList.contains('hidden');

                        document.querySelectorAll('[data-notif-panel]').forEach((p) => p.classList.add('hidden'));
                        document.querySelectorAll('[data-notif-tombol]').forEach((b) => b.setAttribute('aria-expanded',
                            'false'));

                        if (akanBuka) {
                            panel.classList.remove('hidden');
                            tombol.setAttribute('aria-expanded', 'true');
                        }
                        return;
                    }

                    if (!e.target.closest('[data-notif-wrap]')) {
                        document.querySelectorAll('[data-notif-panel]').forEach((p) => p.classList.add('hidden'));
                        document.querySelectorAll('[data-notif-tombol]').forEach((b) => b.setAttribute('aria-expanded',
                            'false'));
                    }
                });
            </script>
        @endpush
    @endonce
@endif
