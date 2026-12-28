{{-- Pemakaian: <x-tab-garis :items="[['label' => 'Semua', 'url' => '...', 'aktif' => true]]" /> --}}
@props(['items' => []])

<nav
    class="mt-4 flex gap-6 overflow-x-auto overflow-y-hidden shadow-[inset_0_-1px_0_#e2e8f0] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
    @foreach ($items as $t)
        <a href="{{ $t['url'] }}" @if ($t['aktif']) aria-current="page" @endif
            class="shrink-0 border-b-2 pb-2.5 text-sm transition duration-200 {{ $t['aktif'] ? 'border-green-800 font-semibold text-slate-900' : 'border-transparent font-medium text-slate-500 hover:text-slate-800' }}">
            {{ $t['label'] }}
        </a>
    @endforeach
</nav>
