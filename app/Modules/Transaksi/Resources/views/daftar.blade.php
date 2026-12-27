@extends('layouts.dashboard')

@section('title', $judul)
@section('judul', $judul)
@section('subjudul', $subjudul)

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
            'diajukan' => 'bg-amber-100 text-amber-800',
            'diterima' => 'bg-blue-100 text-blue-800',
            'dikirim_atau_siap' => 'bg-indigo-100 text-indigo-800',
            'menunggu_konfirmasi' => 'bg-purple-100 text-purple-800',
            'selesai' => 'bg-green-100 text-green-800',
            default => 'bg-slate-100 text-slate-600',
        };
    @endphp

    {{-- Tab status --}}
    <div class="mb-5 border-b border-slate-200">
        <nav class="-mb-px flex flex-wrap gap-x-6 gap-y-2 text-sm">
            @foreach ($tabs as $kunci => [$label, $jumlah])
                <a href="{{ route($routeDaftar, $kunci === 'semua' ? [] : ['status' => $kunci]) }}"
                    class="border-b-2 pb-3 font-semibold transition duration-200 {{ $tabAktif === $kunci ? 'border-green-800 text-slate-900' : 'border-transparent text-slate-500 hover:text-slate-900' }}">
                    {{ $label }} <span class="font-normal text-slate-400">{{ $jumlah }}</span>
                </a>
            @endforeach
        </nav>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
        <div class="divide-y divide-slate-100">
            @forelse ($pesanan as $p)
                @php
                    $lawan = $mode === 'petani' ? $p->pembeli : $p->petani;
                    $belumDiulas =
                        $mode === 'pembeli' && $p->status === 'selesai' && !in_array($p->id, $sudahDiulas ?? [], true);
                @endphp

                <a href="{{ route('pesanan.show', $p) . ($belumDiulas ? '#ulasan' : '') }}"
                    class="flex flex-col gap-4 p-4 transition duration-150 hover:bg-slate-50 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex min-w-0 items-center gap-4">
                        @if ($p->snapFotoUrl())
                            <img src="{{ $p->snapFotoUrl() }}" alt="{{ $p->snap_nama }}"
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
                                    class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $badgeStatus($p->status) }}">
                                    {{ $p->labelStatus() }}
                                </span>
                                @if ($belumDiulas)
                                    <span
                                        class="rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-semibold text-amber-700 ring-1 ring-amber-200">
                                        Belum diulas
                                    </span>
                                @endif
                                <span class="text-xs text-slate-400">{{ $p->kode }}</span>
                                <span class="text-xs text-slate-400">&middot;
                                    {{ $p->created_at->translatedFormat('j M Y, H.i') }}</span>
                            </div>

                            <h2 class="truncate font-bold text-slate-900">{{ $p->snap_nama }}</h2>

                            <p class="text-sm text-slate-600">
                                {{ number_format($p->jumlah, 0, ',', '.') }} {{ $p->snap_satuan }}
                                &times; Rp {{ number_format($p->snap_harga, 0, ',', '.') }}
                                &middot;
                                {{ $mode === 'petani' ? 'Pembeli' : 'Penjual' }}:
                                <span class="font-medium text-slate-800">{{ $lawan?->namaPublik() ?? '-' }}</span>
                            </p>
                        </div>
                    </div>

                    <div class="flex shrink-0 items-center justify-between gap-4 sm:flex-col sm:items-end sm:gap-1">
                        <p class="text-base font-bold text-slate-900">
                            Rp {{ number_format($p->total_harga, 0, ',', '.') }}
                        </p>
                        <span class="text-xs font-semibold text-green-800">
                            {{ $belumDiulas ? 'Beri ulasan' : 'Lihat detail' }} &rarr;
                        </span>
                    </div>
                </a>
            @empty
                <div class="p-10 text-center">
                    <p class="font-bold text-slate-900">Belum ada pesanan</p>
                    <p class="mt-1 text-sm text-slate-600">
                        @if ($mode === 'petani')
                            Pesanan dari pembeli akan muncul di halaman ini.
                        @else
                            Jelajahi Pasar Tani atau Diskon Panen untuk mulai memesan hasil panen langsung dari petani.
                        @endif
                    </p>
                    @if ($mode === 'pembeli')
                        <a href="{{ route('etalase') }}"
                            class="mt-4 inline-block rounded-xl bg-green-800 px-5 py-2.5 text-sm font-semibold text-white transition duration-200 hover:bg-green-900">
                            Buka Pasar Tani
                        </a>
                    @endif
                </div>
            @endforelse
        </div>

        @if ($pesanan->hasPages())
            <div class="border-t border-slate-100 p-4">{{ $pesanan->links() }}</div>
        @endif
    </div>
@endsection
