{{-- Pemakaian: <x-breadcrumb :items="[['label' => 'Etalase', 'url' => route('etalase')], ['label' => 'Nama Produk']]" /> --}}
@props(['items' => []])

<nav aria-label="Breadcrumb" class="text-sm">
    <ol class="flex flex-wrap items-center gap-2 text-slate-500">
        <li>
            <a href="{{ url('/') }}" class="font-medium text-green-800 transition duration-200 hover:underline">Beranda</a>
        </li>
        @foreach ($items as $item)
            <li class="flex items-center gap-2">
                <span aria-hidden="true">&gt;</span>
                @if (! empty($item['url']) && ! $loop->last)
                    <a href="{{ $item['url'] }}" class="font-medium text-green-800 transition duration-200 hover:underline">{{ $item['label'] }}</a>
                @else
                    <span class="font-medium text-slate-900" aria-current="page">{{ $item['label'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>