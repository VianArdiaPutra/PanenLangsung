@extends('layouts.dashboard')

@section('title', $produk->exists ? 'Ubah Produk' : 'Tambah Produk')
@section('judul', $produk->exists ? 'Ubah Produk' : 'Tambah Produk')

@section('content')
    @php
        $edit = $produk->exists;
        $adaOld = session()->hasOldInput();
        $surplus = $adaOld ? (bool) old('is_surplus') : (bool) $produk->is_surplus;
        $aktif = $adaOld ? (bool) old('aktif') : (bool) $produk->aktif;

        $daftarSatuan = array_combine(config('platform.satuan'), config('platform.satuan'));
        $daftarAlasan = collect(config('platform.surplus.alasan'))
            ->mapWithKeys(fn($k) => [$k => ucfirst(str_replace('_', ' ', $k))])
            ->all();
        $daftarMetode = [
            'diantar_penjual' => 'Diantar penjual',
            'ambil_sendiri' => 'Ambil sendiri (dijemput pembeli)',
            'keduanya' => 'Ambil sendiri atau diantar penjual',
        ];
    @endphp

    <div class="max-w-3xl space-y-3">
        <a href="{{ route('petani.produk.index') }}"
            class="inline-block text-sm font-semibold text-green-800 hover:underline">&larr; Kembali ke Produk Saya</a>

        @if ($edit && $produk->lewatBatasSegar())
            <div class="rounded-xl bg-yellow-100 px-4 py-3 text-sm text-slate-900">
                Batas segar produk ini sudah lewat, sehingga tidak tampil di Pasar Tani. Perbarui batas segar atau hilangkan
                centang Diskon Panen.
            </div>
        @endif

        <x-kartu>
            <form method="POST" enctype="multipart/form-data" class="space-y-5 p-5" data-form-produk
                data-konfirmasi="Simpan **data produk** ini?" data-konfirmasi-judul="Simpan produk"
                data-min-diskon="{{ config('platform.surplus.diskon_minimal_persen') }}"
                action="{{ $edit ? route('petani.produk.update', $produk) : route('petani.produk.store') }}">
                @csrf
                @if ($edit)
                    @method('PUT')
                    <input type="hidden" name="stok_awal" value="{{ $produk->stok_tersedia }}">
                @endif

                <x-field label="Nama Produk" name="nama" :value="$produk->nama" required />

                <div class="grid gap-4 sm:grid-cols-2">
                    <x-field label="Kategori" name="kategori_produk_id" :value="$produk->kategori_produk_id" required kosong="Pilih kategori"
                        :pilihan="$kategori" />

                    @if ($satuanTerkunci)
                        <div>
                            <x-field label="Satuan" name="satuan" :value="$produk->satuan" disabled :pilihan="$daftarSatuan"
                                bantuan="Dikunci selama produk masih terikat pesanan aktif." />
                            <input type="hidden" name="satuan" value="{{ $produk->satuan }}">
                        </div>
                    @else
                        <x-field label="Satuan" name="satuan" :value="$produk->satuan" required kosong="Pilih satuan"
                            :pilihan="$daftarSatuan" />
                    @endif
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <x-field label="Stok Tersedia" name="stok_tersedia" type="number" min="0" step="1"
                        inputmode="numeric" :value="$produk->stok_tersedia ?? 0" required />
                    <x-field label="Tanggal Panen" name="tanggal_panen" type="text" data-tanggal data-max="today"
                        autocomplete="off" :value="$produk->tanggal_panen?->format('Y-m-d')" required />
                </div>

                <label class="flex items-start gap-3 rounded-xl bg-yellow-100 px-4 py-3">
                    <input type="checkbox" name="is_surplus" value="1" data-surplus-sakelar
                        @checked($surplus)
                        class="mt-1 rounded border-slate-300 text-green-800 focus:ring-green-800">
                    <span>
                        <span class="block text-sm font-semibold">Centang jika produk ini cepat rusak, tidak lolos grade,
                            atau kelebihan panen</span>
                        <span class="block text-xs text-slate-700">Produk akan dijual di Diskon Panen dengan diskon minimal
                            {{ config('platform.surplus.diskon_minimal_persen') }}% dari harga normal.</span>
                    </span>
                </label>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div data-surplus-bagian class="{{ $surplus ? '' : 'hidden' }}">
                        <x-field label="Harga Normal (sebelum diskon, Rp)" name="harga_normal" type="number" min="100"
                            step="1" inputmode="numeric" :value="$produk->harga_normal" data-wajib />
                    </div>
                    <x-field label="Harga Jual (Rp)" name="harga" type="number" min="100" step="1"
                        inputmode="numeric" :value="$produk->harga" required />
                </div>
                <p data-diskon-info class="text-xs text-slate-500"></p>

                <div data-surplus-bagian class="grid gap-4 sm:grid-cols-2 {{ $surplus ? '' : 'hidden' }}">
                    <x-field label="Alasan Surplus" name="alasan_surplus" :value="$produk->alasan_surplus" data-wajib
                        kosong="Pilih alasan" :pilihan="$daftarAlasan" />
                    <x-field label="Batas Segar" name="batas_segar" type="text" data-tanggal-waktu data-min="today"
                        data-wajib autocomplete="off" :value="$produk->batas_segar?->format('Y-m-d H:i')"
                        bantuan="Setelah lewat, produk otomatis hilang dari Pasar Tani." />
                </div>

                <x-field label="Metode Pengiriman" name="metode" :value="$produk->metode" required kosong="Pilih metode"
                    :pilihan="$daftarMetode" />

                <x-field label="Deskripsi (opsional)" name="deskripsi" type="textarea" :value="$produk->deskripsi" />

                <div class="space-y-2">
                    @if ($edit && $produk->fotoUrl())
                        <img src="{{ $produk->fotoUrl() }}" alt="{{ $produk->nama }}"
                            class="h-32 rounded-xl bg-slate-100 object-cover">
                    @endif
                    <x-field label="Foto Produk" name="foto" type="file" accept="image/jpeg,image/png,image/webp"
                        data-maks-kb="{{ config('platform.produk.foto_maks_kb') }}" :required="!$edit"
                        :bantuan="$edit
                            ? 'Kosongkan jika tidak ingin mengganti foto.'
                            : 'JPG, PNG, atau WebP, maksimal ' .
                                (int) (config('platform.produk.foto_maks_kb') / 1024) .
                                ' MB.'" />
                </div>

                <label class="flex items-start gap-3 rounded-xl border border-slate-200 px-4 py-3">
                    <input type="checkbox" name="aktif" value="1" @checked($aktif)
                        class="mt-1 rounded border-slate-300 text-green-800 focus:ring-green-800">
                    <span>
                        <span class="block text-sm font-semibold">Centang untuk menayangkan produk di Pasar Tani</span>
                        <span class="block text-xs text-slate-500">Hilangkan centang jika ingin berhenti menerima pesanan
                            baru. Pesanan yang sudah masuk tetap bisa diproses.</span>
                    </span>
                </label>

                <div class="flex gap-3">
                    <button type="submit"
                        class="rounded-xl bg-green-800 px-6 py-3 text-sm font-semibold text-white transition duration-200 hover:bg-green-900">
                        Simpan Produk
                    </button>
                    <a href="{{ route('petani.produk.index') }}"
                        class="rounded-xl border border-slate-200 px-6 py-3 text-sm font-semibold text-slate-700 transition duration-200 hover:bg-slate-50">
                        Batal
                    </a>
                </div>
            </form>
        </x-kartu>
    </div>
@endsection
