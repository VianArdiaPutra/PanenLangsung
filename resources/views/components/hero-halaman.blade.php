{{--
    Hero halaman daftar. Pemakaian:
    <x-hero-halaman judul="..." deskripsi="..." gambar="hero-pasar" alt="...">  ...tombol...  </x-hero-halaman>
    Foto dicari di public/images/{gambar}.webp (atau .jpg / .png); bila belum ada, tampil placeholder.
--}}
@props(['judul', 'deskripsi', 'gambar', 'alt' => ''])

@php
    $ekstensi = collect(['webp', 'jpg', 'png'])->first(fn($e) => file_exists(public_path("images/$gambar.$e")));
@endphp

<section class="border-b border-slate-200 bg-white">
    <div class="mx-auto grid max-w-screen-2xl items-center gap-8 px-4 py-8 md:grid-cols-2 md:py-10">
        <div>
            <h1 class="max-w-xl text-2xl font-bold md:text-3xl">{{ $judul }}</h1>
            <p class="mt-3 max-w-xl text-slate-600">{{ $deskripsi }}</p>
            <div class="mt-6 flex flex-wrap items-center gap-3">
                {{ $slot }}
            </div>
        </div>

        <div class="overflow-hidden rounded-2xl bg-green-50">
            @if ($ekstensi)
                <img src="{{ asset("images/$gambar.$ekstensi") }}" alt="{{ $alt }}"
                    class="aspect-[2/1] w-full object-cover">
            @else
                <div class="flex aspect-[2/1] w-full items-center justify-center">
                    <svg class="h-16 w-16 text-green-800/40" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="1.2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 21V11m0 0c0-4 3-7 8-7 0 5-3 7-8 7Zm0 3c0-3-2.5-5-6-5 0 3.5 2.5 5 6 5Z" />
                    </svg>
                </div>
            @endif
        </div>
    </div>
</section>
