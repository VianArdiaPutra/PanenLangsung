{{-- Pemakaian: <x-tab-garis :items="[['label' => 'Semua', 'url' => '...', 'aktif' => true]]" /> --}}
@props(['items' => []])

<nav class="mt-4 flex gap-6 overflow-x-auto border-b border-slate-200">
    @foreach ($items as $t)
        <a href="{{ $t['url'] }}" @if ($t['aktif']) aria-current="page" @endif
            class="-mb-px shrink-0 border-b-2 pb-2.5 text-sm transition duration-200 {{ $t['aktif'] ? 'border-green-800 font-semibold text-slate-900' : 'border-transparent font-medium text-slate-500 hover:text-slate-800' }}">
            {{ $t['label'] }}
        </a>
    @endforeach
</nav>
