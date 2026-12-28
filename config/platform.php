<?php

/*
|--------------------------------------------------------------------------
| Konstanta aturan bisnis platform
|--------------------------------------------------------------------------
| Semua angka dan daftar aturan dikumpulkan di sini. Di kode lain jangan
| menulis angka langsung, panggil lewat config(), misalnya:
|   config('platform.kuota_pesanan_aktif.konsumen')
*/

return [

    // Batas jumlah pesanan aktif per pembeli, kuncinya sama dengan peran akun.
    'kuota_pesanan_aktif' => [
        'konsumen'    => 6,
        'distributor' => 20,
    ],

    // 7 status pesanan.
    'status_pesanan' => [
        'diajukan',
        'diterima',
        'ditolak',
        'dikirim_atau_siap',
        'menunggu_konfirmasi',
        'selesai',
        'dibatalkan',
    ],

    // Status yang dihitung sebagai "pesanan aktif" untuk kuota.
    'status_aktif' => [
        'diajukan',
        'diterima',
        'dikirim_atau_siap',
        'menunggu_konfirmasi',
    ],

    // Data kontak pembeli (HP, alamat, Google Maps) hanya terbuka pada status ini.
    'status_kontak_terbuka' => [
        'diterima',
        'dikirim_atau_siap',
        'menunggu_konfirmasi',
    ],

    // Petani memperpanjang perkiraan_tiba: maksimal 1 kali, paling lama +24 jam.
    'perpanjangan' => [
        'maks_kali' => 1,
        'maks_jam'  => 24,
    ],

    // Pojok Surplus.
    'surplus' => [
        'diskon_minimal_persen' => 20,
        'alasan' => [
            'cepat_rusak',
            'tidak_lolos_grade',
            'kelebihan_panen',
        ],
    ],

    // Upload gambar (dipakai ImageService).
    'gambar' => [
        'lebar_maks'    => 1280,
        'kualitas_webp' => 80,
        'kualitas_jpg'  => 82,
        'disk_produk'   => 'public', // foto produk, boleh diakses publik
        'disk_laporan'  => 'local',  // bukti laporan, privat
    ],

    // Normalisasi nomor HP: 08123... menjadi 628123...
    'telepon' => [
        'kode_negara' => '62',
    ],

    'email' => [
        'validasi_dns' => env('VALIDASI_EMAIL_DNS', true),
    ],

    // Tenggat, dievaluasi saat halaman diakses (tanpa cron job).
    'tenggat' => [
        'respons_petani_jam'      => 24,
        'ambil_sendiri_jam'       => 24,
        'perkiraan_tiba_maks_jam' => 72,
        'konfirmasi_selesai_jam'  => 72,
    ],

    // Pilihan satuan produk.
    'satuan' => ['kg', 'ikat', 'karung', 'buah', 'butir', 'sisir', 'liter', 'pak'],

    // Produk.
    'produk' => [
        'foto_maks_kb' => 4096,
    ],

    // Foto profil.
    'avatar' => [
        'lebar'   => 512,
        'maks_kb' => 6144,
        'disk'    => 'public',
    ],

    // Kode pesanan.
    'pesanan' => [
        'prefix' => 'PL-',
    ],

    // Riwayat notifikasi pesanan yang disimpan per pengguna.
    'notifikasi' => [
        'maks_simpan' => 30,
    ],

];
