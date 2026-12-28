@extends('layouts.public')

@section('title', 'Panduan Penggunaan | ' . config('app.name'))

@php
    $kuotaKonsumen = (int) config('platform.kuota_pesanan_aktif.konsumen', 6);
    $kuotaDistributor = (int) config('platform.kuota_pesanan_aktif.distributor', 20);
    $diskonMin = (int) config('platform.surplus.diskon_minimal_persen', 20);
    $jamRespons = (int) config('platform.tenggat.respons_petani_jam', 24);
    $jamAmbil = (int) config('platform.tenggat.ambil_sendiri_jam', 24);
    $jamTibaMaks = (int) config('platform.tenggat.perkiraan_tiba_maks_jam', 72);
    $perpanjangKali = (int) config('platform.perpanjangan.maks_kali', 1);
    $perpanjangJam = (int) config('platform.perpanjangan.maks_jam', 24);
    $jamKonfirmasi = (int) config('platform.tenggat.konfirmasi_selesai_jam', 72);
    $hariKonfirmasi = intdiv($jamKonfirmasi, 24);
    $maksNotif = (int) config('platform.notifikasi.maks_simpan', 30);
    $fotoProdukMb = (int) (config('platform.produk.foto_maks_kb', 4096) / 1024);
    $fotoProfilMb = (int) (config('platform.avatar.maks_kb', 2048) / 1024);
    $daftarSatuan = implode(', ', config('platform.satuan', []));

    $pintasan = [
        ['id' => 'pembeli', 'label' => 'Bagian 1: Pembeli'],
        ['id' => 'petani', 'label' => 'Bagian 2: Petani'],
        ['id' => 'mitra', 'label' => 'Bagian 3: Mitra'],
        ['id' => 'pengiriman', 'label' => 'Pengiriman'],
        ['id' => 'aturan', 'label' => 'Aturan & FAQ'],
        ['id' => 'ringkasan', 'label' => 'Ringkasan Angka'],
    ];
@endphp

@section('breadcrumb')
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-slate-500">
        <a href="{{ route('beranda') }}" class="transition hover:text-green-800">Beranda</a>
        <span aria-hidden="true">/</span>
        <span class="font-semibold text-slate-800">Panduan Penggunaan</span>
    </nav>
@endsection

@section('content')
    <div class="mx-auto max-w-4xl px-4 py-8 sm:py-10">
        {{-- Kepala halaman --}}
        <header class="border-b border-slate-200 pb-6">
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Panduan Penggunaan</h1>
            <p class="mt-2 text-sm leading-relaxed text-slate-600 sm:text-base">
                Ringkasan alur belanja, berjualan, bermitra, serta aturan transaksi di {{ config('app.name') }}.
            </p>

            {{-- Pintasan lompat bagian --}}
            <nav aria-label="Pintasan bagian panduan" class="mt-4 flex flex-wrap gap-2">
                @foreach ($pintasan as $p)
                    <a href="#{{ $p['id'] }}"
                        class="rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-green-800 hover:text-green-800">
                        {{ $p['label'] }}
                    </a>
                @endforeach
            </nav>
        </header>

        <div class="mt-8 space-y-10">
            {{-- Bagian 1: Pembeli --}}
            <section id="pembeli"
                class="scroll-mt-32 rounded-2xl border border-slate-200 bg-white p-5 sm:p-7 lg:scroll-mt-24">
                <div class="border-b border-slate-100 pb-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-green-800">Bagian 1</p>
                    <h2 class="mt-0.5 text-xl font-bold text-slate-900">Pembeli</h2>
                    <p class="mt-1 text-sm text-slate-600">
                        Berlaku untuk akun Individu (Konsumen), Distributor (B2B) lewat <strong>Pesanan Saya</strong>,
                        serta Petani yang berbelanja dari lapak lain lewat <strong>Belanjaan Saya</strong>.
                    </p>
                </div>

                <ol class="mt-5 space-y-5 text-sm leading-relaxed text-slate-700">
                    <li class="flex gap-3.5">
                        <span
                            class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-green-800 text-xs font-bold text-white">1</span>
                        <div>
                            <h3 class="font-bold text-slate-900">Cari hasil panen</h3>
                            <p class="mt-1">
                                Buka <a href="{{ route('etalase') }}"
                                    class="font-semibold text-green-800 hover:underline">Pasar</a>
                                untuk melihat seluruh produk (reguler dan diskon), atau langsung ke
                                <a href="{{ route('pojok-surplus') }}"
                                    class="font-semibold text-green-800 hover:underline">Diskon</a>
                                untuk hasil panen berpotongan minimal <strong>{{ $diskonMin }}%</strong>
                                (<em>Cepat rusak</em>, <em>Tidak lolos grade</em>, atau <em>Kelebihan panen</em>).
                                Gunakan kolom cari serta filter kategori, wilayah, tanggal panen, tipe produk, atau alasan
                                diskon.
                            </p>
                        </div>
                    </li>

                    <li class="flex gap-3.5">
                        <span
                            class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-green-800 text-xs font-bold text-white">2</span>
                        <div>
                            <h3 class="font-bold text-slate-900">Periksa detail &amp; ajukan pesanan</h3>
                            <p class="mt-1">
                                Pastikan harga, satuan, stok tersedia, tanggal panen, lokasi penjual, dan
                                <strong>batas segar</strong> (khusus produk Diskon) sudah sesuai. Tentukan jumlah,
                                pilih metode pengiriman (<em>Ambil sendiri</em> atau <em>Diantar penjual</em> jika tersedia
                                keduanya),
                                lalu isi catatan bila ada pertanyaan atau permintaan jadwal. Harga dan metode langsung
                                dikunci saat pesanan dibuat.
                            </p>
                        </div>
                    </li>

                    <li class="flex gap-3.5">
                        <span
                            class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-green-800 text-xs font-bold text-white">3</span>
                        <div>
                            <h3 class="font-bold text-slate-900">Tunggu konfirmasi &amp; chat penjual via WhatsApp</h3>
                            <p class="mt-1">
                                Pesanan masuk dengan status <strong>Menunggu konfirmasi</strong>. Begitu petani menerima
                                pesanan
                                (status <strong>Diterima petani</strong>), stok dicadangkan dan <strong>nomor HP, tombol
                                    Hubungi via WhatsApp, serta tautan Google Maps</strong> penjual otomatis terbuka di
                                halaman
                                <strong>Detail Pesanan</strong>. Gunakan WhatsApp untuk menyepakati jadwal, detail
                                pengiriman,
                                ongkos kirim (bila ada), dan cara pembayaran secara langsung.
                            </p>
                        </div>
                    </li>

                    <li class="flex gap-3.5">
                        <span
                            class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-green-800 text-xs font-bold text-white">4</span>
                        <div>
                            <h3 class="font-bold text-slate-900">Terima barang &amp; konfirmasi selesai</h3>
                            <p class="mt-1">
                                Pantau status pesanan (<em>Diajukan &rarr; Diterima &rarr; Siap Diambil / Dikirim &rarr;
                                    Konfirmasi &rarr; Selesai</em>)
                                melalui menu <strong>Transaksi</strong> dan ikon lonceng notifikasi. Pastikan barang sudah
                                diterima dengan baik
                                sebelum menekan <strong>Konfirmasi Selesai</strong> (karena kontak kembali disembunyikan
                                setelah pesanan selesai).
                                Jika petani sudah menandai selesai lebih dulu, pesanan otomatis selesai dalam
                                <strong>{{ $hariKonfirmasi }}&times;24 jam</strong> apabila tidak ada konfirmasi.
                            </p>
                        </div>
                    </li>

                    <li class="flex gap-3.5">
                        <span
                            class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-green-800 text-xs font-bold text-white">5</span>
                        <div>
                            <h3 class="font-bold text-slate-900">Beri ulasan</h3>
                            <p class="mt-1">
                                Pada pesanan berstatus <strong>Selesai</strong>, berikan ulasan berupa rating
                                <strong>1&ndash;5 bintang</strong>
                                dan komentar opsional (maks. 500 karakter) di halaman <strong>Detail Pesanan</strong>
                                untuk membantu petani dan pembeli lainnya.
                            </p>
                        </div>
                    </li>
                </ol>
            </section>

            {{-- Bagian 2: Petani --}}
            <section id="petani"
                class="scroll-mt-32 rounded-2xl border border-slate-200 bg-white p-5 sm:p-7 lg:scroll-mt-24">
                <div class="border-b border-slate-100 pb-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-green-800">Bagian 2</p>
                    <h2 class="mt-0.5 text-xl font-bold text-slate-900">Petani</h2>
                    <p class="mt-1 text-sm text-slate-600">
                        Untuk menjual hasil panen langsung ke pembeli maupun menawarkan pasokan skala besar ke mitra.
                    </p>
                </div>

                <ol class="mt-5 space-y-5 text-sm leading-relaxed text-slate-700">
                    <li class="flex gap-3.5">
                        <span
                            class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-green-800 text-xs font-bold text-white">1</span>
                        <div>
                            <h3 class="font-bold text-slate-900">Aktifkan lapak</h3>
                            <p class="mt-1">
                                Jika akun Anda masih berstatus <strong>Individu (Konsumen)</strong>, buka menu
                                <strong>Buka Lapak</strong> di drawer/sidebar, lalu lengkapi nama toko, alamat lengkap,
                                bio (opsional), dan tautan Google Maps (opsional). Setelah aktif, menu <strong>Produk
                                    Saya</strong>
                                dan pengelolaan pesanan penjualan langsung tersedia, sementara <strong>Belanjaan
                                    Saya</strong>
                                tetap bisa dipakai untuk berbelanja dari lapak lain.
                                <span class="text-slate-500">(Fitur Buka Lapak khusus untuk akun Individu, bukan
                                    Distributor.)</span>
                            </p>
                        </div>
                    </li>

                    <li class="flex gap-3.5">
                        <span
                            class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-green-800 text-xs font-bold text-white">2</span>
                        <div>
                            <h3 class="font-bold text-slate-900">Tambah produk reguler &amp; Diskon</h3>
                            <p class="mt-1">
                                Masuk ke <strong>Produk Saya &rarr; Tambah Produk</strong>. Lengkapi kategori, nama produk,
                                satuan (<code>{{ $daftarSatuan }}</code>), harga (min. Rp 100), stok, tanggal panen
                                (tidak boleh di masa depan), metode pengiriman, dan foto (JPG/PNG/WebP, maks.
                                {{ $fotoProdukMb }} MB).
                            </p>
                            <ul class="mt-2 list-disc space-y-1 pl-5 text-slate-600">
                                <li>
                                    Untuk produk <strong>Diskon</strong>, wajib isi harga normal dengan potongan minimal
                                    <strong>{{ $diskonMin }}%</strong>, alasan diskon, dan <strong>batas segar</strong>
                                    (di masa depan). Produk otomatis berhenti tayang jika stok habis atau melewati batas
                                    segar.
                                </li>
                                <li>
                                    Selama produk masih terikat pesanan aktif atau memiliki stok tercadang,
                                    <strong>satuan tidak dapat diubah</strong> dan <strong>produk tidak dapat
                                        dihapus</strong>.
                                    Nonaktifkan status tayang jika ingin menghentikan pesanan baru sementara.
                                </li>
                            </ul>
                        </div>
                    </li>

                    <li class="flex gap-3.5">
                        <span
                            class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-green-800 text-xs font-bold text-white">3</span>
                        <div>
                            <h3 class="font-bold text-slate-900">Tinjau &amp; proses pesanan masuk</h3>
                            <p class="mt-1">
                                Buka daftar pesanan penjualan Anda. Di halaman <strong>Detail Pesanan</strong>, Anda dapat
                                melihat <strong>rekam jejak pembeli</strong> di semua lapak (jumlah transaksi selesai dan
                                pembatalan) sebelum memilih <strong>Terima Pesanan</strong> atau <strong>Tolak
                                    Pesanan</strong>
                                (wajib isi alasan min. 5 karakter). Saat diterima, stok otomatis dicadangkan dan tombol
                                <strong>Hubungi via WhatsApp</strong> serta tautan Google Maps pembeli terbuka.
                            </p>
                        </div>
                    </li>

                    <li class="flex gap-3.5">
                        <span
                            class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-green-800 text-xs font-bold text-white">4</span>
                        <div>
                            <h3 class="font-bold text-slate-900">Cari Mitra untuk pasokan besar</h3>
                            <p class="mt-1">
                                Buka halaman <a href="{{ route('distributor.index') }}"
                                    class="font-semibold text-green-800 hover:underline">Mitra</a>
                                untuk menemukan distributor aktif. Gunakan filter kategori, wilayah, atau kolom
                                <strong>Pasokan saya (kg)</strong> untuk menyaring mitra yang sanggup menampung volume panen
                                Anda.
                            </p>
                        </div>
                    </li>
                </ol>
            </section>

            {{-- Bagian 3: Mitra --}}
            <section id="mitra"
                class="scroll-mt-32 rounded-2xl border border-slate-200 bg-white p-5 sm:p-7 lg:scroll-mt-24">
                <div class="border-b border-slate-100 pb-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-green-800">Bagian 3</p>
                    <h2 class="mt-0.5 text-xl font-bold text-slate-900">Mitra (Distributor)</h2>
                    <p class="mt-1 text-sm text-slate-600">
                        Untuk distributor atau usaha yang membutuhkan pasokan hasil panen skala besar.
                    </p>
                </div>

                <ol class="mt-5 space-y-5 text-sm leading-relaxed text-slate-700">
                    <li class="flex gap-3.5">
                        <span
                            class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-green-800 text-xs font-bold text-white">1</span>
                        <div>
                            <h3 class="font-bold text-slate-900">Lengkapi profil usaha &amp; raih lencana Profil Lengkap
                            </h3>
                            <p class="mt-1">
                                Seluruh akun Distributor aktif otomatis tampil di halaman
                                <a href="{{ route('distributor.index') }}"
                                    class="font-semibold text-green-800 hover:underline">Mitra</a>.
                                Agar mendapat lencana <strong>Profil Lengkap</strong> dan lebih mudah ditemukan petani,
                                lengkapi semua data ini di <strong>Profil Saya</strong>: nomor HP, wilayah, alamat lengkap,
                                <strong>nama usaha</strong>, <strong>bio</strong>, <strong>kapasitas minimal (kg)</strong>,
                                <strong>kategori yang dicari</strong>, dan <strong>syarat pasokan</strong>.
                            </p>
                        </div>
                    </li>

                    <li class="flex gap-3.5">
                        <span
                            class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-green-800 text-xs font-bold text-white">2</span>
                        <div>
                            <h3 class="font-bold text-slate-900">Belanja pasokan dengan kuota lebih besar</h3>
                            <p class="mt-1">
                                Akun Distributor dapat memesan langsung melalui <strong>Pasar</strong> atau
                                <strong>Diskon</strong>
                                hingga <strong>{{ $kuotaDistributor }} pesanan aktif</strong> secara bersamaan, serta
                                memantau
                                status dan tombol chat WhatsApp penjual dari <strong>Pesanan Saya</strong>.
                            </p>
                        </div>
                    </li>
                </ol>
            </section>

            {{-- Detail Metode Pengiriman --}}
            <section id="pengiriman"
                class="scroll-mt-32 rounded-2xl border border-slate-200 bg-white p-5 sm:p-7 lg:scroll-mt-24">
                <div class="border-b border-slate-100 pb-4">
                    <h2 class="text-xl font-bold text-slate-900">Metode Pengiriman</h2>
                    <p class="mt-1 text-sm text-slate-600">
                        Opsi pengiriman mengikuti pengaturan petani pada tiap produk (salah satu atau
                        <strong>Keduanya</strong>).
                    </p>
                </div>

                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4">
                        <h3 class="text-sm font-bold text-slate-900">Ambil sendiri (dijemput pembeli)</h3>
                        <ul class="mt-2.5 list-disc space-y-1.5 pl-4 text-sm leading-relaxed text-slate-700">
                            <li>Pembeli menjemput hasil panen langsung ke alamat/lapak penjual sesuai jadwal yang disepakati
                                lewat WhatsApp.</li>
                            <li>Saat petani menekan <strong>Tandai Siap Diambil</strong>, status menjadi <strong>Siap
                                    diambil</strong> dengan batas pengambilan <strong>{{ $jamAmbil }} jam</strong>.
                            </li>
                            <li>Jika melewati {{ $jamAmbil }} jam pesanan belum diambil, petani berhak membatalkan
                                pesanan; stok dikembalikan dan tercatat pada riwayat pembeli.</li>
                        </ul>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4">
                        <h3 class="text-sm font-bold text-slate-900">Diantar penjual</h3>
                        <ul class="mt-2.5 list-disc space-y-1.5 pl-4 text-sm leading-relaxed text-slate-700">
                            <li>Penjual mengantar pesanan ke alamat pembeli (beserta tautan Google Maps jika dicantumkan di
                                profil).</li>
                            <li>Saat menekan <strong>Tandai Dikirim</strong>, petani wajib mengisi <strong>perkiraan
                                    tiba</strong> maksimal <strong>{{ $jamTibaMaks }} jam</strong> dari saat itu.</li>
                            <li>Jika terjadi kendala, perkiraan tiba dapat diperpanjang maksimal
                                <strong>{{ $perpanjangKali }} kali</strong>, paling lama <strong>+{{ $perpanjangJam }}
                                    jam</strong>.</li>
                            <li>Ongkos kirim (bila ada) dan teknis pengantaran disepakati langsung di luar sistem.</li>
                        </ul>
                    </div>
                </div>
            </section>

            {{-- Aturan Singkat & FAQ --}}
            <section id="aturan"
                class="scroll-mt-32 rounded-2xl border border-slate-200 bg-white p-5 sm:p-7 lg:scroll-mt-24">
                <div class="border-b border-slate-100 pb-4">
                    <h2 class="text-xl font-bold text-slate-900">Aturan Singkat &amp; Pertanyaan Umum</h2>
                </div>

                <div class="mt-4 divide-y divide-slate-100 text-sm">
                    <details class="group py-3.5" open>
                        <summary
                            class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold text-slate-900">
                            <span>Bagaimana cara pembayaran dan perhitungan total pesanan?</span>
                            <svg class="h-4 w-4 shrink-0 text-slate-400 transition-transform duration-200 group-open:rotate-180"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg>
                        </summary>
                        <p class="mt-2 leading-relaxed text-slate-600">
                            Total pesanan dihitung otomatis dari <code>jumlah &times; harga satuan</code> dan dikunci sesuai
                            harga saat pesanan dibuat.
                            Platform tidak memproses pembayaran online maupun menghitung ongkir otomatis—pembayaran dan
                            ongkir disepakati langsung melalui WhatsApp setelah pesanan diterima petani.
                        </p>
                    </details>

                    <details class="group py-3.5">
                        <summary
                            class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold text-slate-900">
                            <span>Bagaimana privasi nomor HP dan tautan WhatsApp dijaga?</span>
                            <svg class="h-4 w-4 shrink-0 text-slate-400 transition-transform duration-200 group-open:rotate-180"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg>
                        </summary>
                        <p class="mt-2 leading-relaxed text-slate-600">
                            Nomor HP, tombol <strong>Hubungi via WhatsApp</strong>, dan tautan Google Maps hanya tampil pada
                            status
                            <strong>Diterima petani</strong>, <strong>Siap diambil / Sedang dikirim</strong>, dan
                            <strong>Menunggu konfirmasi pembeli</strong>. Saat pesanan masih diajukan atau sudah ditutup
                            (<em>Selesai</em>, <em>Ditolak</em>, <em>Dibatalkan</em>), kontak kembali disembunyikan.
                        </p>
                    </details>

                    <details class="group py-3.5">
                        <summary
                            class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold text-slate-900">
                            <span>Kapan pesanan dibatalkan atau diselesaikan secara otomatis?</span>
                            <svg class="h-4 w-4 shrink-0 text-slate-400 transition-transform duration-200 group-open:rotate-180"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg>
                        </summary>
                        <ul class="mt-2 list-disc space-y-1 pl-5 leading-relaxed text-slate-600">
                            <li>
                                <strong>Dibatalkan otomatis (netral):</strong> jika pesanan berstatus <em>Menunggu
                                    konfirmasi</em>
                                tidak direspons petani dalam <strong>{{ $jamRespons }} jam</strong>, atau melewati
                                <strong>batas segar</strong> produk Diskon (mana yang lebih cepat).
                            </li>
                            <li>
                                <strong>Selesai otomatis:</strong> jika petani sudah menandai pesanan selesai
                                (<em>Menunggu konfirmasi pembeli</em>) namun pembeli tidak mengonfirmasi dalam
                                <strong>{{ $hariKonfirmasi }}&times;24 jam ({{ $jamKonfirmasi }} jam)</strong>—stok
                                langsung dipotong permanen.
                            </li>
                        </ul>
                    </details>

                    <details class="group py-3.5">
                        <summary
                            class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold text-slate-900">
                            <span>Kapan pembatalan manual boleh dilakukan dan bagaimana dampaknya?</span>
                            <svg class="h-4 w-4 shrink-0 text-slate-400 transition-transform duration-200 group-open:rotate-180"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg>
                        </summary>
                        <ul class="mt-2 list-disc space-y-1 pl-5 leading-relaxed text-slate-600">
                            <li><strong>Pembeli</strong> saat <em>Menunggu konfirmasi</em>: netral (stok belum dicadangkan).
                            </li>
                            <li><strong>Pembeli</strong> saat <em>Diterima petani</em>: stok dikembalikan, tercatat pada
                                riwayat pembatalan pembeli.</li>
                            <li><strong>Petani</strong> saat <em>Diterima petani</em>: stok dikembalikan, tercatat ke akun
                                petani.</li>
                            <li><strong>Petani</strong> saat <em>Siap diambil</em> melewati {{ $jamAmbil }} jam: stok
                                dikembalikan, tercatat pada riwayat pembatalan pembeli.</li>
                        </ul>
                    </details>

                    <details class="group py-3.5">
                        <summary
                            class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold text-slate-900">
                            <span>Apakah petani tetap bisa berbelanja di {{ config('app.name') }}?</span>
                            <svg class="h-4 w-4 shrink-0 text-slate-400 transition-transform duration-200 group-open:rotate-180"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg>
                        </summary>
                        <p class="mt-2 leading-relaxed text-slate-600">
                            Bisa, kecuali dari lapaknya sendiri. Pesanan pembelian petani berada di menu <strong>Belanjaan
                                Saya</strong>
                            dengan kuota maksimal <strong>{{ $kuotaKonsumen }} pesanan aktif</strong>.
                        </p>
                    </details>
                </div>
            </section>

            {{-- Ringkasan Angka & Batas Waktu --}}
            <section id="ringkasan"
                class="scroll-mt-32 rounded-2xl border border-slate-200 bg-white p-5 sm:p-7 lg:scroll-mt-24">
                <h2 class="text-xl font-bold text-slate-900">Ringkasan Angka &amp; Batas Waktu</h2>
                <div class="mt-4 overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <tbody class="divide-y divide-slate-100">
                            <tr>
                                <td class="py-2.5 pr-4 text-slate-600">Kuota pesanan aktif (Individu &amp; Petani)</td>
                                <td class="py-2.5 font-semibold text-slate-900">Maks. {{ $kuotaKonsumen }} pesanan aktif
                                </td>
                            </tr>
                            <tr>
                                <td class="py-2.5 pr-4 text-slate-600">Kuota pesanan aktif (Distributor B2B)</td>
                                <td class="py-2.5 font-semibold text-slate-900">Maks. {{ $kuotaDistributor }} pesanan
                                    aktif</td>
                            </tr>
                            <tr>
                                <td class="py-2.5 pr-4 text-slate-600">Potongan minimal produk Diskon</td>
                                <td class="py-2.5 font-semibold text-slate-900">{{ $diskonMin }}% dari harga normal
                                </td>
                            </tr>
                            <tr>
                                <td class="py-2.5 pr-4 text-slate-600">Batas respons petani</td>
                                <td class="py-2.5 font-semibold text-slate-900">{{ $jamRespons }} jam (atau batas segar
                                    produk)</td>
                            </tr>
                            <tr>
                                <td class="py-2.5 pr-4 text-slate-600">Batas jemput <em>Ambil sendiri</em></td>
                                <td class="py-2.5 font-semibold text-slate-900">{{ $jamAmbil }} jam sejak siap diambil
                                </td>
                            </tr>
                            <tr>
                                <td class="py-2.5 pr-4 text-slate-600">Perkiraan tiba awal <em>Diantar penjual</em></td>
                                <td class="py-2.5 font-semibold text-slate-900">Maks. {{ $jamTibaMaks }} jam</td>
                            </tr>
                            <tr>
                                <td class="py-2.5 pr-4 text-slate-600">Perpanjangan perkiraan tiba</td>
                                <td class="py-2.5 font-semibold text-slate-900">Maks. {{ $perpanjangKali }} kali, paling
                                    lama +{{ $perpanjangJam }} jam</td>
                            </tr>
                            <tr>
                                <td class="py-2.5 pr-4 text-slate-600">Otomatis selesai setelah ditandai petani</td>
                                <td class="py-2.5 font-semibold text-slate-900">{{ $hariKonfirmasi }}&times;24 jam
                                    ({{ $jamKonfirmasi }} jam)</td>
                            </tr>
                            <tr>
                                <td class="py-2.5 pr-4 text-slate-600">Riwayat notifikasi lonceng</td>
                                <td class="py-2.5 font-semibold text-slate-900">Maks. {{ $maksNotif }} notifikasi
                                    terbaru per akun</td>
                            </tr>
                            <tr>
                                <td class="py-2.5 pr-4 text-slate-600">Batas ukuran foto (JPG, PNG, WebP)</td>
                                <td class="py-2.5 font-semibold text-slate-900">Produk {{ $fotoProdukMb }} MB &middot;
                                    Profil {{ $fotoProfilMb }} MB</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
@endsection
