{{-- Ringkasan error validasi di atas halaman. Pemakaian: <x-ringkasan-error /> --}}
@php
    $daftarError = collect($errors->getBags())->flatMap(fn($bag) => $bag->all())->unique()->values();
@endphp

@if ($daftarError->isNotEmpty())
    <div role="alert" data-gulir
        {{ $attributes->merge(['class' => 'mb-4 scroll-mt-24 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700']) }}>
        @if ($daftarError->count() === 1)
            <p class="font-medium">{{ $daftarError->first() }}</p>
        @else
            <p class="font-semibold">Periksa kembali isian Anda:</p>
            <ul class="mt-1 list-inside list-disc">
                @foreach ($daftarError as $pesan)
                    <li>{{ $pesan }}</li>
                @endforeach
            </ul>
        @endif
    </div>
@endif
