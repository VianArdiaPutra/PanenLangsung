{{-- Pemakaian: <x-breadcrumb :items="[['label' => 'Pasar Tani', 'url' => route('etalase')], ['label' => 'Nama Produk']]" /> --}}
@props(['items' => []])

<nav aria-label="Breadcrumb" class="text-sm">
    <ol class="flex flex-wrap items-center gap-2 text-slate-500">
        <li>
            <a href="{{ url('/') }}" class="text-slate-500 transition duration-200 hover:text-green-800">Beranda</a>
        </li>
        @foreach ($items as $item)
            <li class="flex items-center gap-2">
                <span aria-hidden="true">/</span>
                @if (!empty($item['url']) && !$loop->last)
                    <a href="{{ $item['url'] }}"
                        class="text-slate-500 transition duration-200 hover:text-green-800">{{ $item['label'] }}</a>
                @else
                    <span class="font-semibold text-slate-900" aria-current="page">{{ $item['label'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
