@extends('layouts.dashboard')

@section('title', 'Moderasi Ulasan')
@section('judul', 'Moderasi Ulasan')
@section('subjudul', 'Sembunyikan ulasan bermasalah dari tampilan publik dan perhitungan rating tanpa menghapus arsip.')
@section('isi_penuh', '1')

@section('content')
    @php
        $tabStatus = [
            'semua' => ['Semua', $hitung['semua']],
            'tampil' => ['Tampil', $hitung['tampil']],
            'disembunyikan' => ['Disembunyikan', $hitung['disembunyikan']],
        ];
    @endphp

    <div class="flex min-h-0 flex-1 flex-col">
        {{-- Tab status (tetap di atas) --}}
        <nav class="flex shrink-0 gap-6 overflow-x-auto overflow-y-hidden text-sm shadow-[inset_0_-1px_0_#e2e8f0]">
            @foreach ($tabStatus as $kunci => [$label, $jumlah])
                @php
                    $tujuan = route(
                        'admin.ulasan.index',
                        array_filter([
                            'status' => $kunci === 'semua' ? null : $kunci,
                            'rating' => $rating,
                            'q' => $cari !== '' ? $cari : null,
                        ]),
                    );
                @endphp
                <a href="{{ $tujuan }}"
                    class="shrink-0 border-b-2 pb-3 transition duration-200 {{ $status === $kunci ? 'border-green-800 font-semibold text-slate-900' : 'border-transparent font-medium text-slate-500 hover:text-slate-900' }}">
                    {{ $label }}
                    <span class="ml-1 font-normal tabular-nums text-slate-400">{{ $jumlah }}</span>
                </a>
            @endforeach
        </nav>

        {{-- Toolbar filter (tetap di atas) --}}
        <form method="GET" action="{{ route('admin.ulasan.index') }}"
            class="mt-4 flex shrink-0 flex-col gap-3 sm:flex-row sm:items-center">
            @if ($status !== 'semua')
                <input type="hidden" name="status" value="{{ $status }}">
            @endif

            <input type="search" name="q" value="{{ $cari }}"
                placeholder="Cari isi komentar, pembeli, atau petani..." aria-label="Cari ulasan"
                class="w-full flex-1 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">

            <select name="rating" aria-label="Filter rating" onchange="this.form.submit()"
                class="rounded-xl border border-slate-200 bg-white py-2 pl-3.5 pr-8 text-sm text-slate-700 focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">
                <option value="">Semua rating</option>
                @for ($b = 5; $b >= 1; $b--)
                    <option value="{{ $b }}" @selected((int) $rating === $b)>{{ $b }} Bintang</option>
                @endfor
            </select>

            <div class="flex items-center gap-2">
                <button type="submit"
                    class="rounded-xl bg-green-800 px-4 py-2 text-sm font-semibold text-white transition duration-200 hover:bg-green-900">
                    Cari
                </button>
                @if ($cari !== '' || $rating || $status !== 'semua')
                    <a href="{{ route('admin.ulasan.index') }}"
                        class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-600 transition duration-200 hover:bg-slate-50">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        {{-- Hanya daftar ulasan ini yang bisa di-scroll --}}
        @if ($daftarUlasan->isEmpty())
            <div class="mt-4">
                <x-kartu>
                    <div class="p-10 text-center">
                        <p class="font-bold text-slate-900">Tidak ada ulasan yang cocok</p>
                        <p class="mt-1 text-sm text-slate-600">Belum ada ulasan pada filter atau pencarian ini.</p>
                        <a href="{{ route('admin.ulasan.index') }}"
                            class="mt-4 inline-block rounded-xl bg-green-800 px-5 py-2.5 text-sm font-semibold text-white transition duration-200 hover:bg-green-900">
                            Reset Filter
                        </a>
                    </div>
                </x-kartu>
            </div>
        @else
            <div class="mt-4 flex min-h-0 flex-1 flex-col">
                <div class="min-h-0 flex-1 overflow-y-auto pr-1">
                    <div class="space-y-3 pb-2">
                        @foreach ($daftarUlasan as $u)
                            <x-kartu>
                                <div class="space-y-3 p-4 sm:p-5">
                                    {{-- Baris atas: bintang, pihak, status --}}
                                    <div class="flex flex-wrap items-start justify-between gap-3">
                                        <div class="min-w-0 space-y-1">
                                            <div class="flex items-center gap-2">
                                                <div class="flex items-center gap-0.5"
                                                    aria-label="Rating {{ $u['rating'] }} dari 5">
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        <svg class="h-4 w-4 {{ $i <= $u['rating'] ? 'text-amber-400' : 'text-slate-200' }}"
                                                            viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                            <path
                                                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292Z" />
                                                        </svg>
                                                    @endfor
                                                </div>
                                                <span
                                                    class="text-xs font-bold tabular-nums text-slate-900">{{ $u['rating'] }}/5</span>
                                                <span class="text-xs text-slate-400">&middot;</span>
                                                <span
                                                    class="text-xs tabular-nums text-slate-500">{{ $u['waktu'] }}</span>
                                            </div>

                                            <p class="text-xs text-slate-600">
                                                <strong
                                                    class="font-semibold text-slate-900">{{ $u['pembeli_nama'] }}</strong>
                                                &rarr;
                                                <strong
                                                    class="font-semibold text-slate-900">{{ $u['petani_nama'] }}</strong>
                                                <span class="mx-1 text-slate-300">&middot;</span>
                                                <span>{{ $u['nama_produk'] }}</span>
                                            </p>
                                        </div>

                                        @if ($u['disembunyikan'])
                                            <span
                                                class="inline-flex shrink-0 items-center gap-1.5 text-xs font-semibold text-red-600">
                                                <span class="h-2 w-2 rounded-full bg-red-500"></span>
                                                Disembunyikan
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex shrink-0 items-center gap-1.5 text-xs font-semibold text-green-700">
                                                <span class="h-2 w-2 rounded-full bg-green-600"></span>
                                                Tampil
                                            </span>
                                        @endif
                                    </div>

                                    {{-- Isi komentar --}}
                                    @if ($u['komentar'])
                                        <p class="whitespace-pre-line text-sm leading-relaxed text-slate-800">
                                            {{ $u['komentar'] }}</p>
                                    @else
                                        <p class="text-sm italic text-slate-400">Tanpa komentar tertulis.</p>
                                    @endif

                                    @if ($u['disembunyikan'] && $u['alasan_moderasi'])
                                        <div class="rounded-xl bg-slate-50 px-3.5 py-2 text-xs text-slate-600">
                                            <strong class="font-semibold text-slate-700">Alasan disembunyikan:</strong>
                                            {{ $u['alasan_moderasi'] }}
                                        </div>
                                    @endif

                                    {{-- Baris bawah: tautan manajemen akun & aksi moderasi --}}
                                    <div
                                        class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-3">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <a href="{{ route('admin.akun.index', ['q' => $u['pembeli_email']]) }}"
                                                class="rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs font-semibold text-green-800 transition duration-200 hover:bg-green-50">
                                                Akun pembeli
                                            </a>
                                            <a href="{{ route('admin.akun.index', ['q' => $u['petani_email']]) }}"
                                                class="rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs font-semibold text-slate-700 transition duration-200 hover:bg-slate-50">
                                                Akun petani
                                            </a>
                                        </div>

                                        @if ($u['disembunyikan'])
                                            <form method="POST" action="{{ route('admin.ulasan.tampilkan', $u['id']) }}"
                                                data-konfirmasi="Tampilkan kembali ulasan dari **{{ $u['pembeli_nama'] }}**? Ulasan akan kembali dihitung dalam rating."
                                                data-konfirmasi-judul="Tampilkan ulasan"
                                                data-konfirmasi-tombol="Ya, tampilkan">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                    class="rounded-lg border border-green-800 px-3 py-1.5 text-xs font-semibold text-green-800 transition duration-200 hover:bg-green-50">
                                                    Tampilkan kembali
                                                </button>
                                            </form>
                                        @else
                                            <button type="button" data-modal-sembunyikan
                                                data-aksi="{{ route('admin.ulasan.sembunyikan', $u['id']) }}"
                                                data-pembeli="{{ $u['pembeli_nama'] }}"
                                                data-produk="{{ $u['nama_produk'] }}"
                                                class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 transition duration-200 hover:border-red-200 hover:bg-red-50 hover:text-red-600">
                                                Sembunyikan
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </x-kartu>
                        @endforeach
                    </div>
                </div>

                {{-- Footer rentang & pagination (tetap di bawah) --}}
                <div
                    class="mt-3 flex shrink-0 flex-col items-center justify-between gap-2 text-xs text-slate-500 sm:flex-row">
                    <p class="tabular-nums">
                        Menampilkan
                        {{ number_format($daftarUlasan->firstItem() ?? 0, 0, ',', '.') }}&ndash;{{ number_format($daftarUlasan->lastItem() ?? 0, 0, ',', '.') }}
                        dari {{ number_format($daftarUlasan->total(), 0, ',', '.') }} ulasan
                    </p>
                    @if ($daftarUlasan->hasPages())
                        <div>{{ $daftarUlasan->links() }}</div>
                    @endif
                </div>
            </div>
        @endif
    </div>

    {{-- Modal Sembunyikan Ulasan --}}
    <dialog id="modal-sembunyikan-ulasan"
        class="w-full max-w-md rounded-2xl border border-slate-200 p-0 shadow-xl backdrop:bg-slate-900/40">
        <form method="POST" id="form-sembunyikan-ulasan" class="space-y-4 p-6">
            @csrf
            @method('PATCH')

            <div>
                <h2 class="text-lg font-bold text-slate-900">Sembunyikan Ulasan</h2>
                <p class="mt-1 text-sm text-slate-600">
                    Ulasan dari <strong id="modal-ulasan-pembeli" class="font-semibold text-slate-900"></strong>
                    untuk <span id="modal-ulasan-produk"></span>
                </p>
            </div>

            <div class="rounded-xl bg-slate-50 px-3.5 py-2.5 text-xs text-slate-600">
                Ulasan akan disembunyikan dari halaman produk, profil petani, dan dikecualikan dari perhitungan rata-rata
                rating. Arsip ulasan tetap tersimpan di sistem.
            </div>

            <div>
                <label for="alasan-sembunyikan" class="block text-sm font-semibold text-slate-700">Alasan moderasi</label>
                <textarea id="alasan-sembunyikan" name="alasan_moderasi" rows="3" required minlength="5" maxlength="255"
                    placeholder="Contoh: Mengandung kata kasar atau spam tidak relevan."
                    class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800"></textarea>

                <div class="mt-2 flex flex-wrap gap-1.5">
                    @foreach (['Bahasa tidak pantas', 'Spam atau tidak relevan', 'Terindikasi ulasan palsu'] as $saran)
                        <button type="button" data-saran-ulasan="{{ $saran }}"
                            class="rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-xs text-slate-600 transition hover:border-green-800 hover:text-green-800">
                            {{ $saran }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-1">
                <button type="button" data-tutup-modal
                    class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                    Batal
                </button>
                <button type="submit"
                    class="rounded-xl bg-red-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-red-700">
                    Sembunyikan
                </button>
            </div>
        </form>
    </dialog>
@endsection

@push('scripts')
    <script>
        (() => {
            const modal = document.getElementById('modal-sembunyikan-ulasan');
            const form = document.getElementById('form-sembunyikan-ulasan');
            const pembeliEl = document.getElementById('modal-ulasan-pembeli');
            const produkEl = document.getElementById('modal-ulasan-produk');
            const alasanEl = document.getElementById('alasan-sembunyikan');
            if (!modal || !form) return;

            document.querySelectorAll('[data-modal-sembunyikan]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    form.action = btn.dataset.aksi;
                    pembeliEl.textContent = btn.dataset.pembeli;
                    produkEl.textContent = btn.dataset.produk;
                    alasanEl.value = '';
                    modal.showModal();
                    alasanEl.focus();
                });
            });

            modal.querySelectorAll('[data-saran-ulasan]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    alasanEl.value = btn.dataset.saranUlasan;
                    alasanEl.focus();
                });
            });

            modal.querySelectorAll('[data-tutup-modal]').forEach((btn) => {
                btn.addEventListener('click', () => modal.close());
            });
        })();
    </script>
@endpush
