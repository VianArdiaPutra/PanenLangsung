{{--
    Pemakaian:
    <x-field label="Nama" name="name" required />
    <x-field label="Peran" name="peran" :pilihan="['a' => 'A']" kosong="Pilih..." />
    <x-field label="Bio" name="bio" type="textarea" :value="$user->bio" />
    Opsional: bag="updatePassword" untuk form yang memakai error bag khusus,
    bantuan-merah="true" untuk menampilkan teks bantuan berwarna merah.
--}}
@props([
    'label',
    'name',
    'type' => 'text',
    'value' => null,
    'bantuan' => null,
    'bantuanMerah' => false,
    'pilihan' => null,
    'kosong' => null,
    'bag' => 'default',
    'required' => false,
])

@php
    $kelas =
        'mt-1 block w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm transition duration-200 focus:border-green-800 focus:outline-none focus:ring-1 focus:ring-green-800';
    $nilai = $type === 'password' ? '' : old($name, $value);
@endphp

<div>
    <label for="{{ $name }}" class="block text-sm font-semibold text-slate-700">
        {{ $label }}@if ($required)
            <span class="ml-0.5 text-red-600" aria-hidden="true">*</span>
        @endif
    </label>

    @if (is_array($pilihan))
        <select id="{{ $name }}" name="{{ $name }}" @required($required)
            {{ $attributes->merge(['class' => $kelas]) }}>
            @if ($kosong !== null)
                <option value="">{{ $kosong }}</option>
            @endif
            @foreach ($pilihan as $kunci => $teks)
                <option value="{{ $kunci }}" @selected((string) $nilai === (string) $kunci)>{{ $teks }}</option>
            @endforeach
        </select>
    @elseif ($type === 'textarea')
        <textarea id="{{ $name }}" name="{{ $name }}" rows="3" data-autogrow @required($required)
            {{ $attributes->merge(['class' => $kelas . ' resize-none overflow-hidden']) }}>{{ $nilai }}</textarea>
    @elseif ($type === 'password')
        <div class="relative mt-1">
            <input id="{{ $name }}" name="{{ $name }}" type="password" value="{{ $nilai }}"
                @required($required) {{ $attributes->merge(['class' => str_replace('mt-1 ', '', $kelas) . ' pr-11']) }}>
            <button type="button" data-toggle-sandi aria-label="Tampilkan kata sandi"
                aria-controls="{{ $name }}" aria-pressed="false"
                class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-500 transition hover:text-slate-700 focus:text-green-800 focus:outline-none">
                <svg data-ikon-tampil class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                </svg>
                <svg data-ikon-sembunyi class="hidden h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18" />
                </svg>
            </button>
        </div>
    @else
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
            value="{{ $nilai }}" @required($required) {{ $attributes->merge(['class' => $kelas]) }}>
    @endif

    @if ($bantuan)
        <p class="mt-1 text-xs {{ $bantuanMerah ? 'text-red-600' : 'text-slate-500' }}">{{ $bantuan }}</p>
    @endif

    @error($name, $bag)
        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
    @enderror
</div>
