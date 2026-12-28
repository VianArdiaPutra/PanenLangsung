# PanenLangsung

Platform perdagangan hasil pertanian langsung dari petani ke konsumen dan distributor B2B untuk memangkas rantai distribusi panjang serta mengurangi _food waste_ hasil panen segar.

Dikembangkan untuk **IT Competition 2026** — Tema _"Empowering Innovation Through Technology"_, Subtema **Pertanian dan Ketahanan Pangan**.

- **Live Demo:** `https://panenlangsung.my.id`
- **Repository:** `https://github.com/VianArdiaPutra/PanenLangsung`

---

## Fitur Utama

- **Etalase Hasil Panen & Diskon Panen (Pojok Surplus):** Halaman `/pasar-tani` untuk katalog reguler dan `/diskon-panen` untuk produk berdiskon minimal **20%** dengan kategori alasan `cepat_rusak`, `tidak_lolos_grade`, dan `kelebihan_panen`.
- **Sistem Multi-Peran & Aktivasi Lapak:** Mendukung peran `konsumen`, `petani`, `distributor` (B2B), dan `admin`. Registrasi publik hanya membuka peran `konsumen` dan `distributor`; akun `konsumen` dapat mengaktifkan lapak `petani` melalui `/buka-lapak` (peran diubah eksplisit di sisi server, bukan dari input form) dan tetap bisa berbelanja dari petani lain tanpa dapat memesan produknya sendiri.
- **Mesin Pesanan 7 Status & Pengamanan Stok:** Siklus transaksi mencakup 7 status (`diajukan`, `diterima`, `ditolak`, `dikirim_atau_siap`, `menunggu_konfirmasi`, `selesai`, `dibatalkan`) dengan 4 status aktif (`diajukan`, `diterima`, `dikirim_atau_siap`, `menunggu_konfirmasi`).
    - **Snapshot & Harga Server-Side:** Harga, total transaksi, nama, satuan, foto, metode pengiriman, dan batas segar disimpan sebagai snapshot di sisi server saat checkout (mendukung pilihan metode `keduanya`: `diantar_penjual` atau `ambil_sendiri`).
    - **Kode Pesanan Unik:** Dihasilkan oleh `KodePesananGenerator` dengan format `PL-` + 8 karakter acak tanpa karakter mirip (`23456789ABCDEFGHJKMNPQRSTUVWXYZ`), dilengkapi percobaan ulang hingga 10 kali dan penanganan tabrakan unik hingga 3 kali saat transaksi.
    - **Kuota & Kunci Transaksi (`lockForUpdate`):** Kuota pesanan aktif dibatasi **6** untuk konsumen/petani dan **20** untuk distributor, dikunci dengan transaksi database dan `lockForUpdate()` agar klik bersamaan tidak melampaui kuota maupun merusak konsistensi status.
    - **Siklus Stok & Perpanjangan:** Pencadangan stok (`cadangkanStok`) dilakukan saat petani menerima pesanan (`terima`), dilepas kembali (`lepaskanStok`) saat dibatalkan setelah diterima, dan dipotong permanen (`selesaikanStok`) saat pesanan selesai. Untuk pengiriman penjual, perkiraan tiba awal maksimal **72 jam** dan dapat diperpanjang maksimal **1 kali (+24 jam)**.
    - **Penguncian Produk & Dampak Pembatalan:** `ProdukGuard` melarang penghapusan atau perubahan satuan produk ketika `stok_tercadang > 0` atau masih terikat pesanan aktif. Setiap pembatalan mencatat `dampak_batal_ke`: `netral` (pembeli batal saat `diajukan`, petani menolak saat `diajukan`, atau batal otomatis), `pembeli` (pembeli batal saat `diterima` atau pembatalan petani via `bisaDibatalkanAmbilSendiri()`), dan `petani` (petani batal saat `diterima`).
- **Otomatisasi Tanpa Cron Job (_On-Demand Lazy Cleanup_):** Dievaluasi saat halaman diakses maupun sebelum pengecekan kuota dan penerimaan pesanan melalui `PembersihPesananKedaluwarsa`:
    1. Pesanan berstatus `diajukan` yang melewati batas respons (**24 jam**) atau melewati `snap_batas_segar` otomatis dibatalkan (`dampak_batal_ke = 'netral'`).
    2. Pesanan berstatus `menunggu_konfirmasi` yang melewati batas konfirmasi pembeli (**72 jam** / 3×24 jam sejak `petani_selesai_at`) otomatis diselesaikan dan stok dipotong permanen.
- **Privasi Kontak & Notifikasi Pesanan:** Data kontak pembeli (nomor HP, alamat lengkap, tautan Google Maps) dikonfigurasi hanya terbuka pada status `diterima`, `dikirim_atau_siap`, dan `menunggu_konfirmasi`. Setiap perpindahan status mencatat notifikasi ke pihak lawan (disimpan hingga **30** riwayat per pengguna).
- **Reputasi & Ulasan Terverifikasi:** Pembeli hanya dapat mengirim ulasan (`POST /pesanan/{kode}/ulasan`) untuk pesanan miliknya yang berstatus `selesai`, dibatasi maksimal **1 ulasan per pesanan** (dicek sebelum simpan dan dilindungi constraint unik database). Endpoint ulasan tersedia pada `/produk/{produk}/ulasan` dan `/petani/{user}/ulasan`.
- **Direktori Mitra Grosir (B2B):** Halaman publik `/mitra-grosir` dan profil `/mitra-grosir/{user}` untuk menampilkan distributor lengkap dengan kapasitas minimum (kg), kategori komoditas yang dicari, syarat pasokan, dan wilayah.
- **Panel & Moderasi Admin:** Dashboard metrik ringkasan (`/admin`), manajemen akun dengan filter peran/status dan pencarian nama, email, nama toko, atau nama usaha (penonaktifan bersifat non-destruktif tanpa menghapus riwayat, melindungi akun diri sendiri serta akun `admin`, dan langsung menghapus sesi database pengguna yang dinonaktifkan), moderasi produk (`turunkan`/`pulihkan`), serta moderasi ulasan (`sembunyikan`/`tampilkan`).
- **Pengolahan Gambar Aman (`ImageService`):** Seluruh unggahan foto melewati `app/Support/ImageService.php` berbasis PHP GD — memvalidasi tipe file (JPG/PNG/WebP) dan batas resolusi **16 MP**, melakukan _auto-rotate_ EXIF (JPEG), mengonversi ke **WebP** (kualitas `80`, fallback JPG kualitas `82` berlatar putih), menghapus metadata EXIF/GPS, menamai file dengan UUID, serta memisahkan disk `public` (foto produk maks. **4 MB** / lebar maks. **1280 px**, foto profil maks. **6 MB** / potong persegi **512 px**) dari disk `local` privat (bukti laporan).
- **Validasi Hybrid, Keamanan & Kelengkapan Profil:** Validasi FormRequest di backend (normalisasi email huruf kecil + `email:rfc,dns` yang dapat diatur via `VALIDASI_EMAIL_DNS`, kata sandi minimal 8 karakter dengan huruf besar, huruf kecil, angka, dan simbol, normalisasi nomor telepon ke `628...`, kecocokan relasi `provinsi_id`–`kabupaten_kota_id`, aturan `TautanGoogleMaps`, serta `throttle:10,1` pada registrasi dan `throttle:20,1` pada pembuatan pesanan) dipadukan dengan skrip frontend di `resources/js/validasi-form.js`. Tersedia pula indikator _progress bar_ kelengkapan profil per peran (`merah`/`kuning`/`hijau`).

---

## Arsitektur Sistem

`PanenLangsung` menggunakan arsitektur **Modular Monolith** di atas **Laravel 13**, membagi domain bisnis ke dalam **5 modul** di bawah `app/Modules/` (seluruhnya terdaftar di `bootstrap/providers.php`), didukung utilitas bersama di `app/Support/` (`ImageService.php` dan `PengelompokWaktu.php`):

| Modul           | Tanggung Jawab Utama                                                                                                                                                                                                                                        |
| :-------------- | :---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **`Akun`**      | Autentikasi, registrasi (`konsumen` & `distributor`), aktivasi lapak petani (`/buka-lapak`), profil & foto profil, normalisasi nomor HP (`TeleponNormalizer`), wilayah (provinsi & kabupaten/kota), halaman statis & panduan, serta Direktori Mitra Grosir. |
| **`Katalog`**   | Beranda, Etalase (`/pasar-tani`), Diskon Panen (`/diskon-panen`), CRUD & pengelolaan stok cepat produk petani, pencarian produk, kategori komoditas, pencadangan stok, dan penguncian produk (`ProdukGuard`).                                               |
| **`Transaksi`** | Siklus 7 status pesanan, kode unik `PL-`, kuota aktif, notifikasi pesanan, dan evaluasi tenggat kedaluwarsa (`PembersihPesananKedaluwarsa`).                                                                                                                |
| **`Reputasi`**  | Pengiriman & validasi ulasan pasca-transaksi, agregasi data reputasi untuk katalog, dan layanan moderasi ulasan.                                                                                                                                            |
| **`Admin`**     | Dashboard ringkasan, manajemen status akun, moderasi produk, dan moderasi ulasan melalui kontrak lintas modul.                                                                                                                                              |

**Aturan Batas Modul:** Pertukaran data bisnis dan operasional lintas modul dilakukan melalui antarmuka di folder `Contracts/` masing-masing modul (`AkunAdminProvider`, `KatalogAdminProvider`, `ReputasiAdminProvider`, `TransaksiAdminProvider`, `DaftarKategoriProvider`, `PesananAktifProvider`, `ReputasiPetaniProvider`, `PesananUlasanProvider`, `BatasProdukProvider`, dan `UlasanPesananProvider`), sementara model identitas autentikasi `App\Modules\Akun\Models\User` masih digunakan langsung sebagai parameter pelaku pada layanan transaksi dan ulasan.

---

## Teknologi yang Digunakan

- **Backend:** PHP 8.3+ (produksi: PHP 8.5.14), Laravel 13 (`v13.45.0`), Laravel Breeze (`^2.4`), Laravel Tinker (`^3.0`)
- **Database:** MySQL / MariaDB (produksi) — konfigurasi default `.env.example` menggunakan SQLite
- **Frontend:** Laravel Blade Templates, Tailwind CSS (`3.4.19`, `@tailwindcss/forms ^0.5.2`, PostCSS, Autoprefixer), Vanilla JavaScript modular (`14` berkas di `resources/js/`), Flatpickr (`^4.6.13`), Vite (`^8.0.0`, `laravel-vite-plugin ^3.1`)
- **Deployment:** Shared Hosting DomaiNesia Nimbus Go (cPanel); `4` berkas hasil build di `/public/build` disertakan dalam repositori Git agar dapat berjalan tanpa Node.js di server produksi

---

## Akun Demo

Seluruh akun demo dibuat oleh `app/Modules/Akun/Database/Seeders/DemoAkunSeeder.php` (idempoten via `updateOrCreate`) dengan kata sandi standar: **`TaniLangsung#2026`**

### Akun Utama (ID 1–4)

| Peran           | Email                   | Profil / Keterangan                                                                      |
| :-------------- | :---------------------- | :--------------------------------------------------------------------------------------- |
| **Admin**       | `admin@tani.test`       | Admin Platform — dashboard metrik, manajemen akun, dan moderasi                          |
| **Petani**      | `petani@tani.test`      | Petani Demo (`Lapak Demo`, Kab. Magelang) — kelola produk & pesanan masuk                |
| **Konsumen**    | `konsumen@tani.test`    | Konsumen Demo (Kota Semarang) — belanja (kuota 6 aktif) & Buka Lapak                     |
| **Distributor** | `distributor@tani.test` | Distributor Demo (`CV Panen Raya`, Kota Surabaya) — kuota 20 aktif & profil mitra grosir |

### Akun Tambahan Hasil Seeder

| Peran           | Email                    | Profil / Wilayah                                  |
| :-------------- | :----------------------- | :------------------------------------------------ |
| **Petani**      | `petani2@tani.test`      | Budi Santoso (`Kebun Merapi`, Kab. Sleman)        |
| **Petani**      | `petani3@tani.test`      | Siti Aminah (`Tani Makmur`, Kab. Garut)           |
| **Petani**      | `petani4@tani.test`      | Agus Wijaya (`Sumber Rejeki`, Kab. Kediri)        |
| **Petani**      | `petani5@tani.test`      | Dewi Lestari (`Ladang Buah`, Kota Batu)           |
| **Distributor** | `distributor2@tani.test` | Rudi Hartono (`Grosir Segar Malang`, Kota Malang) |

---

## Instalasi Lokal

### Prasyarat

- PHP 8.3+ (ekstensi aktif: `gd` atau `imagick`, `mbstring`, `pdo_mysql`, `fileinfo`, `intl`)
- Composer
- SQLite atau MySQL / MariaDB
- Node.js & NPM _(opsional jika hanya menjalankan build yang sudah tersedia di `/public/build`)_

### Langkah Menjalankan

1. **Clone repositori**

    ```bash
    git clone [https://github.com/VianArdiaPutra/PanenLangsung.git](https://github.com/VianArdiaPutra/PanenLangsung.git)
    cd PanenLangsung
    ```

2. **Install dependensi PHP**

    ```bash
    composer install
    ```

3. **Salin dan konfigurasi `.env`**

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

    Secara default `.env.example` menggunakan `DB_CONNECTION=sqlite`. Untuk menggunakan MySQL/MariaDB, ubah `DB_CONNECTION=mysql` dan sesuaikan `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, serta `DB_PASSWORD`.

    > **Catatan Demo Offline:** Jika menjalankan aplikasi secara lokal tanpa koneksi internet, atur `VALIDASI_EMAIL_DNS=false` pada `.env` agar validasi DNS pada form registrasi dan ganti email tidak menolak input saat offline.

4. **Jalankan migrasi, seeder demo, dan storage symlink**

    ```bash
    php artisan migrate --seed
    php artisan storage:link
    ```

    `DatabaseSeeder` menjalankan `WilayahSeeder`, `DemoAkunSeeder`, `HalamanStatisSeeder`, `KategoriProdukSeeder`, dan `ProdukDemoSeeder`.

5. **Build aset frontend _(opsional jika mengubah CSS/JS)_**

    ```bash
    npm install
    npm run build
    ```

6. **Jalankan server lokal**

    ```bash
    php artisan serve
    ```

    Akses aplikasi melalui `http://127.0.0.1:8000`.

---

## Tim Pengembang

- **Octavian Ardia Putra** — _Solo Developer_
