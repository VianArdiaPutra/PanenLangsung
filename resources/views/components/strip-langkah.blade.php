{{-- Pemakaian: <x-strip-langkah :langkah="[['Teks tebal', 'sisa kalimat'], ...]" />  (disembunyikan di HP) --}}
@props(['langkah' => []])

<div class="hidden border-b border-slate-200 bg-slate-100/70 md:block">
    <ol
        class="mx-auto grid max-w-screen-2xl gap-x-8 gap-y-2 px-4 py-3 text-xs leading-relaxed text-slate-600 md:grid-cols-3">
        @foreach ($langkah as $i => [$tebal, $sisa])
            <li class="flex items-start gap-2.5">
                <span
                    class="mt-px flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-green-50 text-[11px] font-bold text-green-800 ring-1 ring-green-800/20">{{ $i + 1 }}</span>
                <span><strong class="font-semibold text-slate-900">{{ $tebal }}</strong>
                    {{ $sisa }}</span>
            </li>
        @endforeach
    </ol>
</div>
