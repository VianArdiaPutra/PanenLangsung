@props(['notifikasi' => ['jumlah' => 0, 'daftar' => [], 'kelompok' => []]])

@php
    $pengguna = auth()->user();

    $gayaJenis = fn(string $jenis) => match ($jenis) {
        'pesanan_masuk' => ['bg' => 'bg-amber-100 text-amber-700', 'ikon' => 'masuk'],
        'pesanan_diterima' => ['bg' => 'bg-blue-100 text-blue-700', 'ikon' => 'diterima'],
        'pesanan_dikirim', 'pesanan_siap_diambil', 'perkiraan_diperpanjang' => [
            'bg' => 'bg-indigo-100 text-indigo-700',
            'ikon' => 'kirim',
        ],
        'menunggu_konfirmasi' => ['bg' => 'bg-purple-100 text-purple-700', 'ikon' => 'konfirmasi'],
        'pesanan_selesai' => ['bg' => 'bg-green-100 text-green-700', 'ikon' => 'selesai'],
        default => ['bg' => 'bg-red-100 text-red-700', 'ikon' => 'batal'],
    };

    $formatTebal = fn(string $teks) => preg_replace(
        '/\*\*(.+?)\*\*/',
        '<strong class="font-semibold text-slate-800">$1</strong>',
        e($teks),
    );

    $kelompokNotif = $notifikasi['kelompok'] ?? [];
@endphp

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
            {{-- Header tetap di atas --}}
            <div class="flex items-center justify-between gap-2 border-b border-slate-100 bg-white px-4 py-3">
                <div class="flex items-center gap-2">
                    <p class="text-sm font-bold text-slate-900">Notifikasi</p>
                    @if ($notifikasi['jumlah'] > 0)
                        <span class="rounded-full bg-red-50 px-2 py-0.5 text-[11px] font-semibold text-red-700">
                            {{ $notifikasi['jumlah'] }} baru
                        </span>
                    @endif
                </div>

                @if ($notifikasi['jumlah'] > 0 && \Illuminate\Support\Facades\Route::has('notifikasi.baca-semua'))
                    <form method="POST" action="{{ route('notifikasi.baca-semua') }}">
                        @csrf
                        <button type="submit"
                            class="text-xs font-semibold text-green-800 transition hover:text-green-900 hover:underline">
                            Tandai semua dibaca
                        </button>
                    </form>
                @endif
            </div>

            {{-- Hanya daftar notifikasi & pembatas waktu yang bisa di-scroll --}}
            <div class="max-h-[26rem] overflow-y-auto bg-slate-50/70 p-3">
                @if (empty($kelompokNotif))
                    <div class="rounded-xl border border-slate-200/80 bg-white px-4 py-8 text-center">
                        <p class="text-sm font-medium text-slate-700">Belum ada notifikasi</p>
                        <p class="mt-1 text-xs text-slate-500">Riwayat pembaruan pesanan akan tersimpan di sini.</p>
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach ($kelompokNotif as $labelKelompok => $daftar)
                            <section>
                                <h3 class="mb-1.5 px-1 text-[11px] font-bold uppercase tracking-wide text-slate-500">
                                    {{ $labelKelompok }}
                                </h3>

                                <div
                                    class="divide-y divide-slate-100 overflow-hidden rounded-xl border border-slate-200/80 bg-white">
                                    @foreach ($daftar as $n)
                                        @php($gaya = $gayaJenis($n['jenis']))
                                        <a href="{{ $n['url'] }}"
                                            class="flex items-start gap-3 px-3.5 py-3 transition hover:bg-slate-50 {{ $n['dibaca'] ? 'bg-white' : 'bg-green-50/60' }}">
                                            <span
                                                class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full {{ $gaya['bg'] }}">
                                                @if ($gaya['ikon'] === 'masuk')
                                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                                        stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z" />
                                                    </svg>
                                                @elseif ($gaya['ikon'] === 'diterima')
                                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                                        stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="m4.5 12.75 6 6 9-13.5" />
                                                    </svg>
                                                @elseif ($gaya['ikon'] === 'kirim')
                                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                                        stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                                                    </svg>
                                                @elseif ($gaya['ikon'] === 'konfirmasi')
                                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                                        stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                                    </svg>
                                                @elseif ($gaya['ikon'] === 'selesai')
                                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                                        stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                                    </svg>
                                                @else
                                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                                        stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M6 18 18 6M6 6l12 12" />
                                                    </svg>
                                                @endif
                                            </span>

                                            <div class="min-w-0 flex-1">
                                                <div class="flex items-start justify-between gap-2">
                                                    <p
                                                        class="text-sm {{ $n['dibaca'] ? 'font-medium text-slate-700' : 'font-bold text-slate-900' }}">
                                                        {{ $n['judul'] }}
                                                    </p>
                                                    @if (!$n['dibaca'])
                                                        <span
                                                            class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-green-700"></span>
                                                    @endif
                                                </div>
                                                <p class="mt-0.5 text-xs text-slate-600">{!! $formatTebal($n['keterangan']) !!}</p>
                                                <p class="mt-1 text-[11px] text-slate-400">{{ $n['waktu'] }}</p>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            </section>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Footer tetap di bawah --}}
            <div
                class="flex items-center justify-between border-t border-slate-100 bg-white px-4 py-2.5 text-xs font-semibold">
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
