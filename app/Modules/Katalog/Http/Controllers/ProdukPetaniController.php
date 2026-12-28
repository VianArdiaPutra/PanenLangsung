<?php

namespace App\Modules\Katalog\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Katalog\Http\Requests\ProdukRequest;
use App\Modules\Katalog\Models\KategoriProduk;
use App\Modules\Katalog\Models\Produk;
use App\Modules\Katalog\Services\ProdukGuard;
use App\Support\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use InvalidArgumentException;

class ProdukPetaniController extends Controller
{
    public function index(Request $request): View
    {
        $petaniId = $request->user()->id;
        $cari = trim((string) $request->query('q', ''));
        $status = in_array($request->query('status'), ['tayang', 'tidak-tayang', 'surplus'], true)
            ? $request->query('status')
            : 'semua';
        $kategoriId = $request->integer('kategori') ?: null;
        $metode = in_array($request->string('metode')->toString(), ['ambil_sendiri', 'diantar_penjual', 'keduanya'], true)
            ? $request->string('metode')->toString()
            : '';
        $batas = max(30, $request->integer('batas', 30));

        // Hitungan tab dan daftar sama-sama mengikuti pencarian & filter yang sedang aktif.
        $milik = fn() => Produk::where('petani_id', $petaniId)
            ->when($cari !== '', fn($q) => $q->where('nama', 'like', '%' . addcslashes($cari, '%_\\') . '%'))
            ->when($kategoriId !== null, fn($q) => $q->where('kategori_produk_id', $kategoriId))
            ->when($metode !== '', fn($q) => $q->where('metode', $metode));

        $hitung = [
            'semua' => $milik()->count(),
            'tayang' => $milik()->diEtalase()->count(),
            'tidak-tayang' => $milik()->tidakTayang()->count(),
            'surplus' => $milik()->surplus()->count(),
        ];

        $hasil = $milik()
            ->with('kategori')
            ->when($status === 'tayang', fn($q) => $q->diEtalase())
            ->when($status === 'tidak-tayang', fn($q) => $q->tidakTayang())
            ->when($status === 'surplus', fn($q) => $q->surplus())
            ->latest()
            ->take($batas + 1)
            ->get();

        $adaLagi = $hasil->count() > $batas;
        $produk = $adaLagi ? $hasil->take($batas) : $hasil;
        $totalTab = $hitung[$status];

        $daftarKategori = KategoriProduk::orderBy('nama')->pluck('nama', 'id')->all();

        // Membedakan "belum punya produk" dari "pencarian/filter tidak menemukan apa pun".
        $adaProduk = Produk::where('petani_id', $petaniId)->exists();

        return view('katalog::petani.produk.index', compact(
            'produk',
            'hitung',
            'status',
            'cari',
            'kategoriId',
            'metode',
            'daftarKategori',
            'batas',
            'adaLagi',
            'totalTab',
            'adaProduk',
        ));
    }

    public function create(): View
    {
        return $this->form(new Produk(['aktif' => true]), false);
    }

    public function store(ProdukRequest $request, ImageService $gambar): RedirectResponse
    {
        try {
            $foto = $gambar->simpanProduk($request->file('foto'));
        } catch (InvalidArgumentException $e) {
            return back()->withInput()->withErrors(['foto' => $e->getMessage()]);
        }

        Produk::create($request->atribut() + [
            'petani_id' => $request->user()->id,
            'foto' => $foto,
        ]);

        return redirect()->route('petani.produk.index')->with('status', 'Produk berhasil ditambahkan.');
    }

    public function edit(Request $request, Produk $produk, ProdukGuard $guard): View
    {
        $this->pastikanMilik($request, $produk);

        return $this->form($produk, $guard->terikatPesananAktif($produk));
    }

    public function update(ProdukRequest $request, Produk $produk, ImageService $gambar): RedirectResponse
    {
        $data = $request->atribut();
        $fotoLama = $produk->foto;

        // Stok hanya ditimpa jika petani benar-benar mengubahnya, agar pencadangan stok
        // yang terjadi sejak form dibuka tidak terhapus.
        if ($request->has('stok_awal') && $request->integer('stok_awal') === (int) $data['stok_tersedia']) {
            unset($data['stok_tersedia']);
        }

        if ($request->hasFile('foto')) {
            try {
                $data['foto'] = $gambar->simpanProduk($request->file('foto'));
            } catch (InvalidArgumentException $e) {
                return back()->withInput()->withErrors(['foto' => $e->getMessage()]);
            }
        }

        $produk->update($data);

        if (isset($data['foto'])) {
            $gambar->hapus($fotoLama, config('platform.gambar.disk_produk'));
        }

        return redirect()->route('petani.produk.index')->with('status', 'Produk berhasil diperbarui.');
    }

    public function destroy(Request $request, Produk $produk, ProdukGuard $guard): RedirectResponse
    {
        $this->pastikanMilik($request, $produk);

        if ($guard->terikatPesananAktif($produk)) {
            return back()->withErrors([
                'hapus' => 'Produk tidak dapat dihapus karena masih terikat pesanan aktif. Nonaktifkan tayang agar tidak ada pesanan baru.',
            ]);
        }

        $produk->delete(); // soft delete, foto dan riwayat tetap tersimpan

        return redirect()->route('petani.produk.index')->with('status', 'Produk dihapus.');
    }

    public function updateStok(Request $request, Produk $produk): RedirectResponse
    {
        $this->pastikanMilik($request, $produk);

        $data = $request->validate(
            ['stok_tersedia' => ['required', 'integer', 'min:0', 'max:1000000']],
            [],
            ['stok_tersedia' => 'Stok'],
        );

        // Dikunci agar tidak bentrok dengan pencadangan stok dari pesanan.
        DB::transaction(function () use ($produk, $data) {
            Produk::whereKey($produk->id)->lockForUpdate()->firstOrFail()
                ->update(['stok_tersedia' => $data['stok_tersedia']]);
        });

        // Notifikasi kecil ditampilkan tepat di bawah kolom stok produk ini, bukan sebagai banner atas.
        return back()->with('stok_diperbarui', $produk->id);
    }

    public function tayangkan(Request $request, Produk $produk): RedirectResponse
    {
        $this->pastikanMilik($request, $produk);

        if ($produk->diturunkanAdmin()) {
            return back()->withErrors([
                'tayang' => 'Produk ini dibekukan oleh admin dan tidak dapat ditayangkan kembali sampai dipulihkan.',
            ]);
        }

        $produk->update(['aktif' => true]);

        $pesan = $produk->statusTayang() === 'tayang'
            ? $produk->nama . ' kini tayang di etalase.'
            : $produk->nama . ' ditandai tayang, tetapi belum tampil di etalase karena stok habis atau batas segarnya sudah lewat.';

        return back()->with('status', $pesan);
    }

    private function form(Produk $produk, bool $satuanTerkunci): View
    {
        return view('katalog::petani.produk.form', [
            'produk' => $produk,
            'kategori' => KategoriProduk::orderBy('nama')->pluck('nama', 'id')->all(),
            'satuanTerkunci' => $satuanTerkunci,
        ]);
    }

    private function pastikanMilik(Request $request, Produk $produk): void
    {
        abort_unless($produk->petani_id === $request->user()->id, 404);
    }
}
