<?php

namespace App\Modules\Transaksi\Services;

use App\Modules\Akun\Models\User;
use App\Modules\Transaksi\Contracts\BatasProdukProvider;
use App\Modules\Transaksi\Models\Pesanan;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Mesin utama transaksi pesanan: pembuatan atomik, kuota, snapshot, perpindahan status,
 * stok via kontrak, dan pencatatan riwayat notifikasi.
 */
class PesananService
{
    public function __construct(
        private BatasProdukProvider $produk,
        private KodePesananGenerator $kodeGenerator,
        private PembersihPesananKedaluwarsa $pembersih,
        private PencatatNotifikasiPesanan $notifikasi,
    ) {}

    public function buat(User $pembeli, int $produkId, int $jumlah, ?string $catatan = null, ?string $metodePilihan = null): Pesanan
    {
        if (! $pembeli->bisaMemesan()) {
            throw ValidationException::withMessages([
                'produk_id' => 'Akun Anda tidak dapat membuat pesanan.',
            ]);
        }

        // Bersihkan pesanan kedaluwarsa milik pembeli sebelum mengecek kuota.
        $this->pembersih->bersihkan(pembeliId: $pembeli->id);

        $data = $this->produk->ambilUntukPemesanan($produkId);

        if (! $data) {
            throw ValidationException::withMessages([
                'produk_id' => 'Produk tidak tersedia, stok habis, atau sudah melewati batas segar.',
            ]);
        }

        if (! $pembeli->bisaMemesanDari($data['petani_id'])) {
            throw ValidationException::withMessages([
                'produk_id' => 'Anda tidak dapat memesan produk dari lapak sendiri.',
            ]);
        }

        if ($jumlah < 1 || $jumlah > $data['stok_tersedia']) {
            throw ValidationException::withMessages([
                'jumlah' => "Jumlah harus antara 1 sampai {$data['stok_tersedia']} {$data['satuan']}.",
            ]);
        }

        if ($data['metode'] === 'keduanya') {
            if (! in_array($metodePilihan, ['diantar_penjual', 'ambil_sendiri'], true)) {
                throw ValidationException::withMessages([
                    'metode' => 'Pilih metode serah terima terlebih dahulu.',
                ]);
            }
            $metodeFinal = $metodePilihan;
        } else {
            $metodeFinal = $data['metode'];
        }

        // Harga dan total selalu dihitung di server.
        $totalHarga = (int) $data['harga'] * $jumlah;
        $kuota = $pembeli->kuotaPesananAktif();

        return DB::transaction(function () use ($pembeli, $data, $jumlah, $totalHarga, $kuota, $catatan, $metodeFinal) {
            // Kunci baris pembeli agar dua klik bersamaan tidak melewati batas kuota.
            User::whereKey($pembeli->id)->lockForUpdate()->firstOrFail();

            $aktif = Pesanan::where('pembeli_id', $pembeli->id)->aktif()->count();

            if ($aktif >= $kuota) {
                throw ValidationException::withMessages([
                    'jumlah' => "Kuota pesanan aktif Anda sudah penuh (maksimal {$kuota} pesanan aktif).",
                ]);
            }

            // Ulangi jika terjadi tabrakan kode unik secara bersamaan.
            for ($percobaan = 0; $percobaan < 3; $percobaan++) {
                try {
                    $pesanan = Pesanan::create([
                        'kode' => $this->kodeGenerator->buat(),
                        'pembeli_id' => $pembeli->id,
                        'petani_id' => $data['petani_id'],
                        'produk_id' => $data['id'],
                        'jumlah' => $jumlah,
                        'total_harga' => $totalHarga,
                        'status' => 'diajukan',
                        'catatan_pembeli' => $catatan !== null && trim($catatan) !== '' ? trim($catatan) : null,
                        'dampak_batal_ke' => 'netral',
                        'snap_nama' => $data['nama'],
                        'snap_harga' => $data['harga'],
                        'snap_satuan' => $data['satuan'],
                        'snap_foto' => $data['foto'],
                        'snap_metode' => $metodeFinal,
                        'snap_batas_segar' => $data['batas_segar'],
                    ]);

                    $this->notifikasi->catat(
                        $pesanan->petani_id,
                        $pesanan->id,
                        'pesanan_masuk',
                        'Pesanan masuk baru',
                        "**{$pesanan->snap_nama}** ({$pesanan->jumlah} {$pesanan->snap_satuan}) dari **{$pembeli->namaPublik()}**",
                    );

                    return $pesanan;
                } catch (QueryException $e) {
                    if ($percobaan === 2 || ! $this->adalahTabrakanUnik($e)) {
                        throw $e;
                    }
                }
            }
        });
    }

    public function terima(Pesanan $pesanan, User $petani): Pesanan
    {
        return DB::transaction(function () use ($pesanan, $petani) {
            $p = Pesanan::whereKey($pesanan->id)->lockForUpdate()->firstOrFail();

            abort_unless($p->petani_id === $petani->id, 404);

            if ($p->status !== 'diajukan') {
                throw ValidationException::withMessages([
                    'aksi' => 'Pesanan ini tidak lagi berada pada status menunggu konfirmasi.',
                ]);
            }

            if ($this->pembersih->bersihkanSatu($p)) {
                throw ValidationException::withMessages([
                    'aksi' => 'Pesanan ini sudah melewati batas waktu respons dan dibatalkan otomatis.',
                ]);
            }

            // Pencadangan stok dilakukan saat petani menerima (tidak menolak produk aktif=false).
            if (! $this->produk->cadangkanStok($p->produk_id, $p->jumlah)) {
                throw ValidationException::withMessages([
                    'aksi' => "Stok produk tidak mencukupi untuk menerima pesanan ini ({$p->jumlah} {$p->snap_satuan}) atau produk sudah dihapus.",
                ]);
            }

            $p->status = 'diterima';
            $p->diterima_at = now();
            $p->save();

            $this->notifikasi->catat(
                $p->pembeli_id,
                $p->id,
                'pesanan_diterima',
                'Pesanan diterima petani',
                "**{$p->snap_nama}** dari **{$petani->namaPublik()}** · kontak kini terbuka",
            );

            return $p;
        });
    }

    public function tolak(Pesanan $pesanan, User $petani, string $alasan): Pesanan
    {
        return DB::transaction(function () use ($pesanan, $petani, $alasan) {
            $p = Pesanan::whereKey($pesanan->id)->lockForUpdate()->firstOrFail();

            abort_unless($p->petani_id === $petani->id, 404);

            if ($p->status !== 'diajukan') {
                throw ValidationException::withMessages([
                    'aksi' => 'Pesanan ini tidak dapat ditolak pada status saat ini.',
                ]);
            }

            $p->status = 'ditolak';
            $p->alasan = trim($alasan);
            $p->dampak_batal_ke = 'netral';
            $p->save();

            $this->notifikasi->catat(
                $p->pembeli_id,
                $p->id,
                'pesanan_ditolak',
                'Pesanan ditolak petani',
                "**{$p->snap_nama}** dari **{$petani->namaPublik()}**",
            );

            return $p;
        });
    }

    public function tandaiDikirimAtauSiap(Pesanan $pesanan, User $petani, ?Carbon $perkiraanTiba = null): Pesanan
    {
        return DB::transaction(function () use ($pesanan, $petani, $perkiraanTiba) {
            $p = Pesanan::whereKey($pesanan->id)->lockForUpdate()->firstOrFail();

            abort_unless($p->petani_id === $petani->id, 404);

            if ($p->status !== 'diterima') {
                throw ValidationException::withMessages([
                    'aksi' => 'Pesanan harus berstatus diterima sebelum ditandai dikirim atau siap diambil.',
                ]);
            }

            $sekarang = now();

            if ($p->snap_metode === 'diantar_penjual') {
                $maksJam = (int) config('platform.tenggat.perkiraan_tiba_maks_jam');
                $batasMaks = $sekarang->copy()->addHours($maksJam);

                if (! $perkiraanTiba || $perkiraanTiba->lte($sekarang)) {
                    throw ValidationException::withMessages([
                        'perkiraan_tiba' => 'Perkiraan tiba harus di masa depan.',
                    ]);
                }

                if ($perkiraanTiba->gt($batasMaks)) {
                    throw ValidationException::withMessages([
                        'perkiraan_tiba' => "Perkiraan tiba awal maksimal {$maksJam} jam dari sekarang.",
                    ]);
                }

                $p->perkiraan_tiba = $perkiraanTiba;
            } else {
                $p->perkiraan_tiba = null;
            }

            $p->status = 'dikirim_atau_siap';
            $p->dikirim_at = $sekarang;
            $p->save();

            $ambilSendiri = $p->snap_metode === 'ambil_sendiri';

            $this->notifikasi->catat(
                $p->pembeli_id,
                $p->id,
                $ambilSendiri ? 'pesanan_siap_diambil' : 'pesanan_dikirim',
                $ambilSendiri ? 'Pesanan siap diambil' : 'Pesanan sedang dikirim',
                "**{$p->snap_nama}** dari **{$petani->namaPublik()}**",
            );

            return $p;
        });
    }

    public function perpanjangPerkiraanTiba(Pesanan $pesanan, User $petani, Carbon $perkiraanBaru): Pesanan
    {
        return DB::transaction(function () use ($pesanan, $petani, $perkiraanBaru) {
            $p = Pesanan::whereKey($pesanan->id)->lockForUpdate()->firstOrFail();

            abort_unless($p->petani_id === $petani->id, 404);

            if (! $p->bisaDiperpanjang()) {
                throw ValidationException::withMessages([
                    'aksi' => 'Perkiraan tiba pesanan ini sudah tidak dapat diperpanjang.',
                ]);
            }

            $maksJam = (int) config('platform.perpanjangan.maks_jam');
            $batasMaks = $p->perkiraan_tiba->copy()->addHours($maksJam);

            if ($perkiraanBaru->lte($p->perkiraan_tiba)) {
                throw ValidationException::withMessages([
                    'perkiraan_tiba' => 'Perkiraan tiba baru harus lebih lambat dari perkiraan sebelumnya.',
                ]);
            }

            if ($perkiraanBaru->gt($batasMaks)) {
                throw ValidationException::withMessages([
                    'perkiraan_tiba' => "Perpanjangan paling lama +{$maksJam} jam dari perkiraan sebelumnya.",
                ]);
            }

            $p->perkiraan_tiba = $perkiraanBaru;
            $p->jumlah_perpanjangan += 1;
            $p->save();

            $this->notifikasi->catat(
                $p->pembeli_id,
                $p->id,
                'perkiraan_diperpanjang',
                'Perkiraan tiba diperbarui',
                "**{$p->snap_nama}** dari **{$petani->namaPublik()}** · estimasi baru **{$p->perkiraan_tiba->translatedFormat('j M, H.i')}**",
            );

            return $p;
        });
    }

    /**
     * Petani menandai selesai -> masuk tahap 'menunggu_konfirmasi' (auto-selesai 3x24 jam).
     * Pembeli mengonfirmasi selesai -> langsung 'selesai' dan stok dipotong permanen.
     */
    public function selesaikan(Pesanan $pesanan, User $pelaku): Pesanan
    {
        return DB::transaction(function () use ($pesanan, $pelaku) {
            $p = Pesanan::whereKey($pesanan->id)->lockForUpdate()->firstOrFail();

            $adalahPembeli = $p->pembeli_id === $pelaku->id;
            $adalahPetani = $p->petani_id === $pelaku->id;
            abort_unless($adalahPembeli || $adalahPetani, 404);

            if ($adalahPetani) {
                if ($p->status !== 'dikirim_atau_siap') {
                    throw ValidationException::withMessages([
                        'aksi' => 'Pesanan hanya bisa ditandai selesai saat berstatus dikirim atau siap diambil.',
                    ]);
                }

                $p->status = 'menunggu_konfirmasi';
                $p->petani_selesai_at = now();
                $p->save();

                $jam = (int) config('platform.tenggat.konfirmasi_selesai_jam');

                $this->notifikasi->catat(
                    $p->pembeli_id,
                    $p->id,
                    'menunggu_konfirmasi',
                    'Konfirmasi pesanan selesai',
                    "**{$p->snap_nama}** dari **{$pelaku->namaPublik()}** · otomatis selesai dalam {$jam} jam",
                );

                return $p;
            }

            if (! in_array($p->status, ['dikirim_atau_siap', 'menunggu_konfirmasi'], true)) {
                throw ValidationException::withMessages([
                    'aksi' => 'Pesanan hanya bisa dikonfirmasi selesai saat berstatus dikirim, siap diambil, atau menunggu konfirmasi pembeli.',
                ]);
            }

            $this->produk->selesaikanStok($p->produk_id, $p->jumlah);

            $p->status = 'selesai';
            $p->selesai_at = now();
            $p->save();

            $this->notifikasi->catat(
                $p->petani_id,
                $p->id,
                'pesanan_selesai',
                'Penjualan selesai',
                "**{$p->snap_nama}** ({$p->jumlah} {$p->snap_satuan}) telah selesai dikonfirmasi oleh **{$pelaku->namaPublik()}**",
            );

            return $p;
        });
    }

    public function batalkan(Pesanan $pesanan, User $pelaku, string $alasan): Pesanan
    {
        return DB::transaction(function () use ($pesanan, $pelaku, $alasan) {
            $p = Pesanan::whereKey($pesanan->id)->lockForUpdate()->firstOrFail();

            $adalahPembeli = $p->pembeli_id === $pelaku->id;
            $adalahPetani = $p->petani_id === $pelaku->id;
            abort_unless($adalahPembeli || $adalahPetani, 404);

            $lepasStok = false;

            if ($adalahPembeli && $p->status === 'diajukan') {
                $dampak = 'netral';
            } elseif ($adalahPembeli && $p->status === 'diterima') {
                $dampak = 'pembeli';
                $lepasStok = true;
            } elseif ($adalahPetani && $p->status === 'diterima') {
                $dampak = 'petani';
                $lepasStok = true;
            } elseif ($adalahPetani && $p->bisaDibatalkanAmbilSendiri()) {
                $dampak = 'pembeli';
                $lepasStok = true;
            } else {
                throw ValidationException::withMessages([
                    'aksi' => 'Pesanan tidak dapat dibatalkan pada status saat ini.',
                ]);
            }

            if ($lepasStok) {
                $this->produk->lepaskanStok($p->produk_id, $p->jumlah);
            }

            $p->status = 'dibatalkan';
            $p->alasan = trim($alasan);
            $p->dampak_batal_ke = $dampak;
            $p->save();

            $penerimaId = $adalahPembeli ? $p->petani_id : $p->pembeli_id;
            $peranPelaku = $adalahPembeli ? 'pembeli' : 'petani';

            $this->notifikasi->catat(
                $penerimaId,
                $p->id,
                'pesanan_dibatalkan',
                "Pesanan dibatalkan {$peranPelaku}",
                "**{$p->snap_nama}** oleh **{$pelaku->namaPublik()}**",
            );

            return $p;
        });
    }

    private function adalahTabrakanUnik(QueryException $e): bool
    {
        $sqlState = (string) ($e->errorInfo[0] ?? $e->getCode());

        return in_array($sqlState, ['23000', '23505'], true);
    }
}
