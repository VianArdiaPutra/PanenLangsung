@extends('layouts.dashboard')

@section('title', 'Profil')
@section('judul', 'Profil')

@section('content')
    <div class="max-w-3xl space-y-4">

        <x-kartu>
            <div class="flex flex-wrap items-center justify-between gap-3 p-5">
                <div class="flex items-center gap-4">
                    @if ($user->fotoProfilUrl())
                        <img src="{{ $user->fotoProfilUrl() }}" alt="Foto profil"
                            class="h-16 w-16 rounded-full bg-slate-100 object-cover">
                    @else
                        <div
                            class="flex h-16 w-16 items-center justify-center rounded-full bg-green-50 text-2xl font-bold text-green-800">
                            {{ \Illuminate\Support\Str::of($user->namaPublik())->substr(0, 1)->upper() }}
                        </div>
                    @endif

                    <div>
                        <p class="text-lg font-bold">{{ $user->namaPublik() }}</p>
                        <p class="text-sm text-slate-500"><span class="capitalize">{{ $user->peran }}</span> &middot;
                            {{ $user->email }}</p>
                    </div>
                </div>

                @unless ($user->adalah('admin'))
                    @php
                        $kelengkapan = $user->kelengkapanProfil();
                        $kelasBar = match ($kelengkapan['warna']) {
                            'hijau' => 'bg-green-600',
                            'kuning' => 'bg-amber-500',
                            default => 'bg-red-500',
                        };
                        $kelasTeks = match ($kelengkapan['warna']) {
                            'hijau' => 'text-green-700',
                            'kuning' => 'text-amber-700',
                            default => 'text-red-600',
                        };
                    @endphp
                    <div class="w-36 shrink-0 text-right"
                        @if (!empty($kelengkapan['belum'])) title="Belum diisi: {{ implode(', ', $kelengkapan['belum']) }}" @endif>
                        <div class="h-2 w-full overflow-hidden rounded-full bg-slate-200">
                            <div class="h-full rounded-full transition-all duration-300 {{ $kelasBar }}"
                                style="width: {{ $kelengkapan['persen'] }}%;"></div>
                        </div>
                        <p class="mt-1.5 text-xs font-bold tabular-nums {{ $kelasTeks }}">
                            {{ $kelengkapan['persen'] }}%
                        </p>
                    </div>
                @endunless
            </div>
        </x-kartu>

        <x-kartu>
            <div class="flex flex-col gap-6 p-5 sm:flex-row sm:items-start">
                @if ($user->fotoProfilUrl())
                    <img src="{{ $user->fotoProfilUrl() }}" alt="Foto profil"
                        class="h-32 w-32 shrink-0 rounded-full bg-slate-100 object-cover sm:h-40 sm:w-40">
                @else
                    <div
                        class="flex h-32 w-32 shrink-0 items-center justify-center rounded-full bg-green-50 text-5xl font-bold text-green-800 sm:h-40 sm:w-40">
                        {{ \Illuminate\Support\Str::of($user->namaPublik())->substr(0, 1)->upper() }}
                    </div>
                @endif

                <div class="min-w-0 flex-1 space-y-3">
                    <h2 class="font-bold">Foto Profil</h2>

                    <form method="POST" action="{{ route('profile.foto.update') }}" enctype="multipart/form-data"
                        class="space-y-3" data-konfirmasi="Ganti **foto profil** dengan foto yang dipilih?"
                        data-konfirmasi-judul="Ganti foto profil">
                        @csrf
                        <x-field label="Pilih Foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp"
                            data-maks-kb="{{ config('platform.avatar.maks_kb') }}" required :bantuan="'JPG, PNG, atau WebP, maksimal ' .
                                (int) (config('platform.avatar.maks_kb') / 1024) .
                                ' MB.'" />
                        <button type="submit"
                            class="rounded-xl bg-green-800 px-5 py-2.5 text-sm font-semibold text-white transition duration-200 hover:bg-green-900">
                            Simpan Foto
                        </button>
                    </form>

                    @if ($user->foto_profil)
                        <form method="POST" action="{{ route('profile.foto.destroy') }}"
                            data-konfirmasi="**Foto profil** akan dihapus." data-konfirmasi-judul="Hapus foto profil"
                            data-konfirmasi-tombol="Ya, hapus" data-konfirmasi-bahaya>
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm font-semibold text-red-600 hover:underline">Hapus
                                foto</button>
                        </form>
                    @endif
                </div>
            </div>
        </x-kartu>

        <x-kartu>
            <form method="POST" action="{{ route('profile.update') }}" class="space-y-6 p-5" data-wilayah
                data-url="{{ url('/api/wilayah/kabupaten') }}">
                @csrf
                @method('PUT')

                <section class="space-y-4">
                    <h2 class="font-bold">Data Akun</h2>
                    <x-field label="Nama Lengkap" name="name" :value="$user->name" required />
                    <div>
                        <label class="block text-sm font-semibold text-slate-700">Email</label>
                        <input type="email" value="{{ $user->email }}" disabled
                            class="mt-1 block w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-500">
                        <p class="mt-2 text-sm">
                            <a href="{{ route('profile.email.edit') }}"
                                class="font-semibold text-green-800 hover:underline">Ganti Email</a>
                            <span class="mx-2 text-slate-300">|</span>
                            <a href="{{ route('profile.password.edit') }}"
                                class="font-semibold text-green-800 hover:underline">Ganti Kata Sandi</a>
                        </p>
                    </div>
                </section>

                @unless ($user->adalah('admin'))
                    <section class="space-y-4">
                        <h2 class="font-bold">Kontak dan Wilayah</h2>
                        <div class="rounded-xl bg-green-50 px-4 py-3 text-xs text-green-800">
                            Nomor HP, alamat lengkap, dan tautan Google Maps disembunyikan dari publik dan hanya terbuka pada
                            pesanan berstatus <strong>diterima</strong> atau <strong>dikirim atau siap</strong>.
                        </div>

                        <x-field label="Nomor HP" name="telepon" type="tel" :value="$user->telepon" required
                            bantuan="Boleh ditulis 0812..., otomatis disimpan sebagai 62812..." />

                        <div class="grid gap-4 sm:grid-cols-2">
                            <x-field label="Provinsi" name="provinsi_id" :value="$provinsiId" required data-wilayah-provinsi
                                kosong="Pilih provinsi" :pilihan="$provinsi" />
                            <x-field label="Kabupaten/Kota" name="kabupaten_kota_id" required data-wilayah-kabupaten
                                data-terpilih="{{ old('kabupaten_kota_id', $user->kabupaten_kota_id) }}" :pilihan="[]"
                                kosong="Pilih provinsi dulu" />
                        </div>

                        <x-field label="Alamat Lengkap" name="alamat_lengkap" type="textarea" :value="$user->alamat_lengkap"
                            :required="$user->adalah('petani')" :bantuan="$user->adalah('petani')
                                ? '*Wajib untuk petani, dipakai untuk pengiriman pesanan.'
                                : null" :bantuan-merah="$user->adalah('petani')" />

                        <x-field label="Tautan Google Maps (opsional)" name="tautan_maps" type="url" :value="$user->tautan_maps"
                            placeholder="https://maps.app.goo.gl/..." bantuan="Salin tautan lokasi dari Google Maps." />
                    </section>
                @endunless

                @if ($user->adalah('petani'))
                    <section class="space-y-4">
                        <h2 class="font-bold">Lapak Petani</h2>
                        <x-field label="Nama Toko / Kebun" name="nama_toko" :value="$user->nama_toko" required />
                        <x-field label="Bio Singkat" name="bio" type="textarea" :value="$user->bio"
                            bantuan="Komoditas atau cerita kebun Anda. Tampil di profil publik." />
                    </section>
                @endif

                @if ($user->adalah('distributor'))
                    <section class="space-y-4">
                        <h2 class="font-bold">Profil Usaha Distributor</h2>
                        <x-field label="Nama Usaha" name="nama_usaha" :value="$user->nama_usaha" required />
                        <x-field label="Bio Usaha" name="bio" type="textarea" :value="$user->bio" />
                        <x-field label="Kapasitas Pembelian Minimal (kg)" name="kapasitas_min_kg" type="number"
                            min="1" :value="$user->kapasitas_min_kg" />

                        <fieldset>
                            <legend class="block text-sm font-semibold text-slate-700">Kategori yang Dicari</legend>
                            <div class="mt-2 grid gap-2 sm:grid-cols-2">
                                @foreach ($kategori as $slug => $nama)
                                    <label class="flex items-center gap-2 text-sm text-slate-700">
                                        <input type="checkbox" name="kategori_dicari[]" value="{{ $slug }}"
                                            @checked(in_array($slug, old('kategori_dicari', $user->kategori_dicari ?? []), true))
                                            class="rounded border-slate-300 text-green-800 focus:ring-green-800">
                                        {{ $nama }}
                                    </label>
                                @endforeach
                            </div>
                            @error('kategori_dicari.*')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </fieldset>

                        <x-field label="Syarat Pasokan" name="syarat_pasokan" type="textarea" :value="$user->syarat_pasokan"
                            bantuan="Contoh: kualitas minimal, frekuensi pengiriman, atau sistem pembayaran." />
                    </section>
                @endif

                <button type="submit"
                    class="rounded-xl bg-green-800 px-6 py-3 text-sm font-semibold text-white transition duration-200 hover:bg-green-900">
                    Simpan Perubahan
                </button>
            </form>
        </x-kartu>
    </div>
@endsection
