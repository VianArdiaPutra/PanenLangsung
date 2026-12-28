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
