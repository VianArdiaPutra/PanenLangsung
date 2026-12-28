@props(['name', 'label' => '', 'value' => '', 'opsi' => [], 'rataKanan' => false])

@php
    $valueStr = (string) $value;
    $labelAktif = $opsi[$valueStr] ?? (reset($opsi) ?: '');
@endphp

<div class="relative" data-pilih-wrap>
    <input type="hidden" name="{{ $name }}" value="{{ $valueStr }}" data-pilih-input>

    <button type="button" data-pilih-tombol aria-expanded="false" aria-haspopup="listbox"
        @if ($label) aria-label="{{ $label }}" @endif
        class="inline-flex items-center justify-between gap-2 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm text-slate-700 transition duration-200 hover:border-slate-300 focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800">
        <span class="whitespace-nowrap">{{ $labelAktif }}</span>
        <svg class="h-4 w-4 shrink-0 text-slate-400 transition-transform duration-200" data-pilih-panah fill="none"
            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
        </svg>
    </button>

    <div data-pilih-panel role="listbox"
        class="absolute {{ $rataKanan ? 'right-0' : 'left-0' }} top-full z-20 mt-1.5 hidden w-max min-w-full max-w-60 overflow-hidden rounded-xl border border-slate-200 bg-white p-1 shadow-lg">
        @foreach ($opsi as $nilai => $teks)
            @php $terpilih = (string) $nilai === $valueStr; @endphp
            <button type="button" role="option" aria-selected="{{ $terpilih ? 'true' : 'false' }}"
                data-pilih-opsi="{{ $nilai }}"
                class="flex w-full items-center justify-between gap-3 rounded-lg px-3 py-2 text-left text-sm transition {{ $terpilih ? 'bg-green-50 font-semibold text-green-800' : 'text-slate-700 hover:bg-slate-50' }}">
                <span>{{ $teks }}</span>
                @if ($terpilih)
                    <svg class="h-4 w-4 shrink-0 text-green-800" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                @endif
            </button>
        @endforeach
    </div>
</div>

@once
    @push('scripts')
        <script>
            (() => {
                const tutupSemua = (kecuali = null) => {
                    document.querySelectorAll('[data-pilih-wrap]').forEach((wrap) => {
                        if (wrap === kecuali) return;
                        wrap.querySelector('[data-pilih-panel]')?.classList.add('hidden');
                        wrap.querySelector('[data-pilih-tombol]')?.setAttribute('aria-expanded', 'false');
                        wrap.querySelector('[data-pilih-panah]')?.classList.remove('rotate-180');
                    });
                };

                document.addEventListener('click', (e) => {
                    const opsi = e.target.closest('[data-pilih-opsi]');
                    if (opsi) {
                        const wrap = opsi.closest('[data-pilih-wrap]');
                        const input = wrap?.querySelector('[data-pilih-input]');
                        const form = wrap?.closest('form');
                        if (input && form) {
                            input.value = opsi.dataset.pilihOpsi;
                            tutupSemua();
                            form.submit();
                        }
                        return;
                    }

                    const tombol = e.target.closest('[data-pilih-tombol]');
                    if (tombol) {
                        const wrap = tombol.closest('[data-pilih-wrap]');
                        const panel = wrap?.querySelector('[data-pilih-panel]');
                        const panah = wrap?.querySelector('[data-pilih-panah]');
                        if (!panel) return;

                        const akanBuka = panel.classList.contains('hidden');
                        tutupSemua(wrap);
                        panel.classList.toggle('hidden', !akanBuka);
                        tombol.setAttribute('aria-expanded', akanBuka ? 'true' : 'false');
                        panah?.classList.toggle('rotate-180', akanBuka);
                        return;
                    }

                    if (!e.target.closest('[data-pilih-wrap]')) {
                        tutupSemua();
                    }
                });

                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape') tutupSemua();
                });
            })
            ();
        </script>
    @endpush
@endonce
