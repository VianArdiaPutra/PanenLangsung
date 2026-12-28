@extends('layouts.public')

@section('title', 'Daftar')

@section('breadcrumb')
    <x-breadcrumb :items="[['label' => 'Daftar']]" />
@endsection

@section('content')
    <div class="mx-auto max-w-xl px-4 py-8">
        <x-kartu>
            <div class="p-5 md:p-6">
                <h1 class="text-2xl font-bold">Buat Akun</h1>
                <p class="mt-1 text-sm text-slate-600">Pilih jenis akun yang sesuai dengan kebutuhan Anda.</p>
                <x-ringkasan-error class="mt-4" />

                <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4" data-wilayah
                    data-url="{{ url('/api/wilayah/kabupaten') }}">
                    @csrf

                    <x-field label="Nama Lengkap" name="name" required autofocus autocomplete="name" />
                    <x-field label="Email" name="email" type="text" inputmode="email" required autocomplete="username"
                        pattern="[^\s@]+@[^\s@]+\.[^\s@]{2,}"
                        title="Masukkan email lengkap dengan domain, contoh: nama@gmail.com" />

                    <div class="space-y-2">
                        <x-field label="Jenis Akun" name="peran" required kosong="Pilih jenis akun" :pilihan="[
                            'konsumen' => 'Individu (Pembeli / Petani)',
                            'distributor' => 'Distributor (B2B)',
                        ]" />
                        <div class="space-y-1 rounded-xl bg-green-50 p-3 text-xs text-slate-700">
                            <p><strong>Individu:</strong> belanja hasil panen segar dan Diskon Panen, atau buka lapak
                                petani kapan saja setelah masuk.</p>
                            <p><strong>Distributor (B2B):</strong> belanja pasokan volume besar (kuota 20 pesanan aktif) dan
                                tampil di halaman Mitra Grosir.</p>
                        </div>
                    </div>

                    <x-field label="Nomor HP" name="telepon" type="tel" placeholder="081234567890" required
                        bantuan="Hanya terlihat oleh pihak pesanan setelah pesanan diterima. Tidak ditampilkan ke publik." />

                    <div class="grid gap-4 sm:grid-cols-2">
                        <x-field label="Provinsi" name="provinsi_id" required data-wilayah-provinsi kosong="Pilih provinsi"
                            :pilihan="$provinsi" />
                        <x-field label="Kabupaten/Kota" name="kabupaten_kota_id" required data-wilayah-kabupaten
                            data-terpilih="{{ old('kabupaten_kota_id') }}" :pilihan="[]" kosong="Pilih provinsi dulu" />
                    </div>

                    <x-field label="Kata Sandi" name="password" type="password" required autocomplete="new-password"
                        minlength="8" pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[^a-zA-Z0-9\s]).{8,}"
                        title="Minimal 8 karakter, wajib huruf besar, huruf kecil, angka, dan simbol."
                        bantuan="Minimal 8 karakter, wajib huruf besar, huruf kecil, angka, dan simbol." />
                    <x-field label="Konfirmasi Kata Sandi" name="password_confirmation" type="password" required
                        minlength="8" autocomplete="new-password" />

                    <div>
                        <label class="flex items-start gap-2 text-sm text-slate-600">
                            <input type="checkbox" name="setuju" value="1" required @checked(old('setuju'))
                                class="mt-0.5 rounded border-slate-300 text-green-800 focus:ring-green-800">
                            <span>
                                Saya menyetujui
                                <a href="{{ route('syarat-ketentuan') }}" target="_blank"
                                    class="font-semibold text-green-800 hover:underline">Syarat &amp; Ketentuan</a>.
                            </span>
                        </label>
                        @error('setuju')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                        class="w-full rounded-xl bg-green-800 px-4 py-3 text-sm font-semibold text-white transition duration-200 hover:bg-green-900">
                        Daftar
                    </button>
                </form>

                <p class="mt-6 text-center text-sm text-slate-600">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-semibold text-green-800 hover:underline">Masuk</a>
                </p>
            </div>
        </x-kartu>
    </div>
@endsection
