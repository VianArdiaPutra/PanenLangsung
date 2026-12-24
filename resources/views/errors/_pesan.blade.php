{{-- Variabel: $kode, $judul, $pesan --}}
<div class="mx-auto max-w-xl px-4 py-20 text-center">
    <p class="text-6xl font-bold text-green-800">{{ $kode }}</p>
    <h1 class="mt-4 text-2xl font-bold">{{ $judul }}</h1>
    <p class="mt-2 text-slate-600">{{ $pesan }}</p>

    <div class="mt-8 flex flex-wrap justify-center gap-3">
        <a href="{{ url('/') }}"
            class="rounded-xl bg-green-800 px-5 py-2.5 text-sm font-semibold text-white transition duration-200 hover:bg-green-900">
            Kembali ke Beranda
        </a>
        <a href="{{ route('etalase') }}"
            class="rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition duration-200 hover:bg-slate-100">
            Lihat Pasar Tani
        </a>
    </div>
</div>
