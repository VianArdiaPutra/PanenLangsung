@extends('layouts.dashboard')

@section('title', 'Buka Lapak Petani')
@section('judul', 'Buka Lapak Petani')

@section('content')
    <x-kartu class="max-w-2xl">
        <div class="p-5 md:p-6">
            <h2 class="text-xl font-bold">Jual hasil panen Anda</h2>
            <p class="mt-1 text-sm text-slate-600">
                Setelah lapak dibuka, akun Anda berubah menjadi Petani. Anda tetap bisa berbelanja seperti biasa.
            </p>

            <div class="mt-4 rounded-xl bg-green-50 px-4 py-3 text-sm text-green-800">
                Wilayah lapak mengikuti Kabupaten/Kota di profil Anda:
                <strong>{{ $user->kabupatenKota?->wilayahLengkap() ?? '-' }}</strong>.
                <a href="{{ route('profile.edit') }}" class="font-semibold underline">Ubah di profil</a>
            </div>

            <form method="POST"
                data-konfirmasi="Akun Anda akan berubah menjadi **Petani** dan **tidak dapat dikembalikan** menjadi akun Individu. Lanjutkan?"
                data-konfirmasi-judul="Buka lapak petani" action="{{ route('akun.buka-lapak.store') }}"
                class="mt-6 space-y-4">
                @csrf

                <x-field label="Nama Toko / Kebun" name="nama_toko" :value="$user->nama_toko" required
                    placeholder="Contoh: Kebun Sayur Pak Budi" />

                <x-field label="Bio Singkat" name="bio" type="textarea" :value="$user->bio"
                    bantuan="Ceritakan komoditas atau kebun Anda (opsional)." />

                <x-field label="Alamat Lengkap Lapak" name="alamat_lengkap" type="textarea" :value="$user->alamat_lengkap" required
                    bantuan="Boleh alamat rumah, kantor, atau kebun. Tidak ditampilkan ke publik dan hanya terbuka bagi pembeli setelah pesanan diterima." />

                <x-field label="Tautan Google Maps (opsional)" name="tautan_maps" type="url" :value="$user->tautan_maps"
                    placeholder="https://maps.app.goo.gl/..."
                    bantuan="Salin tautan lokasi dari aplikasi Google Maps. Tidak ditampilkan ke publik." />

                <button type="submit"
                    class="w-full rounded-xl bg-green-800 px-4 py-3 text-sm font-semibold text-white transition duration-200 hover:bg-green-900">
                    Buka Lapak
                </button>
            </form>
        </div>
    </x-kartu>
@endsection
