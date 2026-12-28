@extends('layouts.dashboard')

@section('title', $judul)
@section('judul', $judul)
@section('subjudul', $subjudul)
@section('isi_penuh', '1')

@section('content')
    @php
        $tabs = [
            'semua' => ['Semua', $hitung['semua']],
            'diajukan' => ['Menunggu', $hitung['diajukan']],
            'diterima' => ['Diterima', $hitung['diterima']],
            'dikirim_atau_siap' => ['Dikirim / Siap', $hitung['dikirim_atau_siap']],
            'menunggu_konfirmasi' => ['Konfirmasi Selesai', $hitung['menunggu_konfirmasi']],
            'selesai' => ['Selesai', $hitung['selesai']],
            'batal' => ['Ditolak / Batal', $hitung['batal']],
        ];

        $badgeStatus = fn(string $status) => match ($status) {
            'diajukan' => 'text-amber-500',
            'diterima' => 'text-blue-600',
            'dikirim_atau_siap' => 'text-sky-600',
            'menunggu_konfirmasi' => 'text-purple-600',
            'selesai' => 'text-green-600',
            'ditolak', 'dibatalkan' => 'text-red-600',
            default => 'text-slate-500',
        };

        $filterAktif = $cari !== '' || $metode !== '' || $waktu !== '';
    @endphp

    <div class="flex min-h-0 flex-1 flex-col">
        {{-- Tab status (tetap di atas) --}}
        <nav
            class="flex shrink-0 gap-6 overflow-x-auto overflow-y-hidden text-sm shadow-[inset_0_-1px_0_#e2e8f0] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
            @foreach ($tabs as $kunci => [$label, $jumlah])
                @php
                    $tujuan = route(
                        $routeDaftar,
                        array_filter([
                            'status' => $kunci === 'semua' ? null : $kunci,
                            'q' => $cari !== '' ? $cari : null,
                            'metode' => $metode !== '' ? $metode : null,
                            'waktu' => $waktu !== '' ? $waktu : null,
                        ]),
                    );
                @endphp
                <a href="{{ $tujuan }}"
                    class="shrink-0 border-b-2 pb-3 transition duration-200 {{ $tabAktif === $kunci ? 'border-green-800 font-semibold text-slate-900' : 'border-transparent font-medium text-slate-500 hover:text-slate-900' }}">
                    {{ $label }}
                    <span class="ml-1 font-normal tabular-nums text-slate-400">{{ $jumlah }}</span>
                </a>
            @endforeach
        </nav>

        {{-- Toolbar pencarian & filter (tetap di atas) --}}
        <form method="GET" action="{{ route($routeDaftar) }}"
            class="mt-4 flex shrink-0 flex-col gap-3 lg:flex-row lg:items-center">
            @if ($tabAktif !== 'semua')
                <input type="hidden" name="status" value="{{ $tabAktif }}">
            @endif

            <input type="search" name="q" value="{{ $cari }}"
                placeholder="Cari kode pesanan, nama produk, atau {{ $mode === 'petani' ? 'pembeli' : 'penjual' }}..."
                aria-label="Cari pesanan"
                class="w-full flex-1 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">

            <div class="flex flex-wrap items-center gap-2">
                <x-filter-pilih name="metode" label="Filter metode pengiriman" :value="$metode" :opsi="[
                    '' => 'Semua metode',
                    'ambil_sendiri' => 'Ambil sendiri',
                    'diantar_penjual' => 'Diantar penjual',
                ]" />

                <x-filter-pilih name="waktu" label="Filter rentang waktu" :value="$waktu" rata-kanan
                    :opsi="[
                        '' => 'Semua waktu',
                        'hari_ini' => 'Hari ini',
                        '7_hari' => '7 hari terakhir',
                        '30_hari' => '30 hari terakhir',
                        'tahun_ini' => 'Tahun ini',
                    ]" />

                <button type="submit"
                    class="rounded-xl bg-green-800 px-4 py-2 text-sm font-semibold text-white transition duration-200 hover:bg-green-900">
                    Cari
                </button>

                @if ($filterAktif || $tabAktif !== 'semua')
                    <a href="{{ route($routeDaftar) }}"
                        class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-600 transition duration-200 hover:bg-slate-50">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        {{-- Hanya daftar pesanan & pembatas waktu ini yang bisa di-scroll --}}
        <div class="mt-4 min-h-0 flex-1 overflow-y-auto pr-1">
            @if (empty($kelompokPesanan))
                <div class="rounded-2xl border border-slate-200 bg-white p-10 text-center">
                    <p class="font-bold text-slate-900">
                        {{ $filterAktif ? 'Tidak ada pesanan yang cocok' : 'Belum ada pesanan' }}
                    </p>
                    <p class="mt-1 text-sm text-slate-600">
                        @if ($filterAktif)
                            Coba ubah kata kunci pencarian atau filter yang dipilih.
                        @elseif ($mode === 'petani')
                            Pesanan dari pembeli akan muncul di halaman ini.
                        @else
                            Jelajahi Pasar Tani atau Diskon Panen untuk mulai memesan hasil panen langsung dari petani.
                        @endif
                    </p>
                    @if ($filterAktif)
                        <a href="{{ route($routeDaftar) }}"
                            class="mt-4 inline-block rounded-xl bg-green-800 px-5 py-2.5 text-sm font-semibold text-white transition duration-200 hover:bg-green-900">
                            Reset Filter
                        </a>
                    @elseif ($mode === 'pembeli')
                        <a href="{{ route('etalase') }}"
                            class="mt-4 inline-block rounded-xl bg-green-800 px-5 py-2.5 text-sm font-semibold text-white transition duration-200 hover:bg-green-900">
                            Buka Pasar Tani
                        </a>
                    @endif
                </div>
            @else
                <div class="space-y-5 pb-4" data-daftar-isi>
                    @foreach ($kelompokPesanan as $labelWaktu => $daftar)
                        <section>
                            <h2 class="mb-2 px-1 text-xs font-bold uppercase tracking-wide text-slate-500">
                                {{ $labelWaktu }}
                            </h2>

                            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
                                <div class="divide-y divide-slate-100">
                                    @foreach ($daftar as $p)
                                        @php
                                            $lawan = $mode === 'petani' ? $p->pembeli : $p->petani;
                                            $belumDiulas =
                                                $mode === 'pembeli' &&
                                                $p->status === 'selesai' &&
                                                !in_array($p->id, $sudahDiulas ?? [], true);
                                        @endphp

                                        <a href="{{ route('pesanan.show', $p) . ($belumDiulas ? '#ulasan' : '') }}"
                                            class="flex flex-col gap-4 p-4 transition duration-150 hover:bg-slate-50 sm:flex-row sm:items-center sm:justify-between">
                                            <div class="flex min-w-0 items-center gap-4">
                                                @if ($p->snapFotoUrl())
                                                    <img src="{{ $p->snapFotoUrl() }}" alt="{{ $p->snap_nama }}"
                                                        loading="lazy"
                                                        class="h-16 w-16 shrink-0 rounded-xl bg-slate-100 object-cover">
                                                @else
                                                    <div
                                                        class="flex h-16 w-16 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-lg font-bold text-slate-500">
                                                        {{ \Illuminate\Support\Str::of($p->snap_nama)->substr(0, 1)->upper() }}
                                                    </div>
                                                @endif

                                                <div class="min-w-0 space-y-1">
                                                    <div class="flex flex-wrap items-center gap-2">
                                                        <span
                                                            class="inline-flex items-center gap-1.5 text-xs font-semibold {{ $badgeStatus($p->status) }}">
                                                            <span class="h-2 w-2 shrink-0 rounded-full bg-current"
                                                                aria-hidden="true"></span>
                                                            {{ $p->labelStatus() }}
                                                        </span>
                                                        @if ($belumDiulas)
                                                            <span
                                                                class="rounded-full bg-amber-50 px-2 py-0.5 text-[11px] font-semibold text-amber-700 ring-1 ring-amber-200">
                                                                Belum diulas
                                                            </span>
                                                        @endif
                                                        <span class="text-slate-300">&middot;</span>
                                                        <span class="text-xs text-slate-400">{{ $p->kode }}</span>
                                                        <span class="text-xs text-slate-400">&middot;
                                                            {{ $p->created_at->translatedFormat('j M Y, H.i') }}</span>
                                                    </div>

                                                    <h3 class="truncate font-bold text-slate-900">{{ $p->snap_nama }}</h3>

                                                    <p class="text-sm text-slate-600">
                                                        {{ number_format($p->jumlah, 0, ',', '.') }} {{ $p->snap_satuan }}
                                                        &times; Rp {{ number_format($p->snap_harga, 0, ',', '.') }}
                                                        &middot;
                                                        {{ $mode === 'petani' ? 'Pembeli' : 'Penjual' }}:
                                                        <span
                                                            class="font-medium text-slate-800">{{ $lawan?->namaPublik() ?? '-' }}</span>
                                                    </p>
                                                </div>
                                            </div>

                                            <div
                                                class="flex shrink-0 items-center justify-between gap-4 sm:flex-col sm:items-end sm:gap-1">
                                                <p class="text-base font-bold text-slate-900">
                                                    Rp {{ number_format($p->total_harga, 0, ',', '.') }}
                                                </p>
                                                <span class="text-xs font-semibold text-green-800">
                                                    {{ $belumDiulas ? 'Beri ulasan' : 'Lihat detail' }} &rarr;
                                                </span>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </section>
                    @endforeach

                    {{-- Footer jumlah & tombol Muat lebih banyak --}}
                    <div class="flex flex-col items-center gap-2 pt-1">
                        @if ($adaLagi)
                            <a href="{{ request()->fullUrlWithQuery(['batas' => $batas + 30]) }}" data-muat-lagi
                                class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition duration-200 hover:border-green-800 hover:text-green-800">
                                Muat lebih banyak
                            </a>
                        @endif
                        <p class="text-xs tabular-nums text-slate-400">
                            Menampilkan {{ number_format($jumlahTampil, 0, ',', '.') }} dari
                            {{ number_format($totalTab, 0, ',', '.') }} pesanan
                        </p>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (() => {
            document.addEventListener('click', async (e) => {
                const tombol = e.target.closest('[data-muat-lagi]');
                if (!tombol) return;

                e.preventDefault();
                const wadah = document.querySelector('[data-daftar-isi]');
                if (!wadah) return;

                const teksAsli = tombol.textContent;
                tombol.textContent = 'Memuat...';
                tombol.classList.add('pointer-events-none', 'opacity-60');

                try {
                    const res = await fetch(tombol.href, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                    });
                    if (!res.ok) throw new Error('Gagal memuat');

                    const doc = new DOMParser().parseFromString(await res.text(), 'text/html');
                    const isiBaru = doc.querySelector('[data-daftar-isi]');
                    if (isiBaru) {
                        wadah.innerHTML = isiBaru.innerHTML;
                    } else {
                        window.location.href = tombol.href;
                    }
                } catch {
                    tombol.textContent = teksAsli;
                    tombol.classList.remove('pointer-events-none', 'opacity-60');
                    window.location.href = tombol.href;
                }
            });
        })();
    </script>
@endpush
