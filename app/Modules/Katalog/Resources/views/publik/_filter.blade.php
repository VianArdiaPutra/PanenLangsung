{{--
    Panel filter Pasar Tani dan Diskon Panen.
    Variabel: $aksi, $f (filter aktif), $kategori, $provinsi, $opsiUrut, $denganPanen,
    $denganTipe (opsional: tampilkan Tipe Produk), $kategoriTab (opsional: kategori dipilih lewat tab, bukan dropdown)
--}}
<aside data-filter-panel class="hidden lg:block">
    <form method="GET" action="{{ $aksi }}" class="space-y-4 rounded-2xl border border-slate-200 bg-white p-4"
        data-wilayah data-url="{{ url('/api/wilayah/kabupaten') }}">
        @if ($f['alasan'])
            <input type="hidden" name="alasan" value="{{ $f['alasan'] }}">
        @endif

        @if (!empty($kategoriTab) && $f['kategori'])
            <input type="hidden" name="kategori" value="{{ $f['kategori'] }}">
        @endif

        <x-field label="Cari" name="q" :value="$f['q']" placeholder="Nama produk atau toko" />

        @if (empty($kategoriTab))
            <x-field label="Kategori" name="kategori" :value="$f['kategori']" kosong="Semua kategori" :pilihan="$kategori" />
        @endif

        @if (!empty($denganTipe))
            <x-field label="Tipe Produk" name="tipe" :value="$f['tipe']" kosong="Semua tipe" :pilihan="['reguler' => 'Reguler', 'surplus' => 'Diskon Panen']" />
        @endif

        <x-field label="Provinsi" name="provinsi" :value="$f['provinsi']" data-wilayah-provinsi kosong="Semua provinsi"
            :pilihan="$provinsi" />
        <x-field label="Kabupaten/Kota" name="kabupaten" data-wilayah-kabupaten data-kosong="Semua kabupaten/kota"
            data-terpilih="{{ $f['kabupaten'] }}" :pilihan="[]" kosong="Pilih provinsi dulu" />

        @if ($denganPanen)
            <x-field label="Dipanen sejak" name="panen_mulai" type="text" data-tanggal data-max="today"
                autocomplete="off" :value="$f['panen_mulai']" />
        @endif

        <x-field label="Urutkan" name="urut" :value="$f['urut']" :pilihan="$opsiUrut" />

        <div class="flex items-center gap-3">
            <button type="submit"
                class="flex-1 rounded-xl bg-green-800 px-4 py-2.5 text-sm font-semibold text-white transition duration-200 hover:bg-green-900">
                Terapkan
            </button>
            <a href="{{ $aksi }}" class="text-sm font-semibold text-slate-600 hover:underline">Reset</a>
        </div>
    </form>
</aside>
