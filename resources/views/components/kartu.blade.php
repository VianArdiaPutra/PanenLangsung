{{-- Pemakaian: <x-kartu class="..."> isi </x-kartu> --}}
<div {{ $attributes->merge(['class' => 'rounded-2xl border border-slate-200 bg-white p-3 transition duration-200']) }}>
    <div class="overflow-hidden rounded-xl">
        {{ $slot }}
    </div>
</div>
