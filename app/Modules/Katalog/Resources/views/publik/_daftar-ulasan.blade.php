@forelse ($ulasan as $u)
    <div class="py-4 first:pt-0 last:pb-0">
        <div class="flex items-start justify-between gap-3">
            <div class="flex items-center gap-2.5">
                @if ($u['foto_pembeli'])
                    <img src="{{ $u['foto_pembeli'] }}" alt="{{ $u['nama_pembeli'] }}"
                        class="h-8 w-8 shrink-0 rounded-full object-cover ring-1 ring-slate-200">
                @else
                    <span
                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-green-50 text-xs font-bold text-green-800">
                        {{ \Illuminate\Support\Str::of($u['nama_pembeli'])->substr(0, 1)->upper() }}
                    </span>
                @endif
                <div>
                    <p class="text-sm font-semibold text-slate-900">{{ $u['nama_pembeli'] }}</p>
                    <p class="text-xs text-slate-500">
                        @if (!empty($u['nama_produk']))
                            {{ $u['nama_produk'] }} &middot;
                        @endif
                        {{ $u['waktu'] }}
                    </p>
                </div>
            </div>

            <div class="flex shrink-0 items-center gap-0.5" aria-label="Rating {{ $u['rating'] }} dari 5">
                @for ($i = 1; $i <= 5; $i++)
                    <svg class="h-4 w-4 {{ $i <= $u['rating'] ? 'text-amber-400' : 'text-slate-200' }}"
                        viewBox="0 0 20 20" fill="currentColor">
                        <path
                            d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292Z" />
                    </svg>
                @endfor
            </div>
        </div>

        @if ($u['komentar'])
            <p class="mt-2 whitespace-pre-line text-sm text-slate-700">{{ $u['komentar'] }}</p>
        @else
            <p class="mt-2 text-xs italic text-slate-400">Tanpa komentar tertulis.</p>
        @endif
    </div>
@empty
    <p class="py-4 text-sm text-slate-500">Belum ada ulasan untuk filter ini.</p>
@endforelse
