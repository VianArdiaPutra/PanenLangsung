warning: in the working copy of 'app/Modules/Katalog/Http/Controllers/ProdukPetaniController.php', CRLF will be replaced by LF the next time Git touches it
[1mdiff --git a/app/Modules/Katalog/Http/Controllers/ProdukPetaniController.php b/app/Modules/Katalog/Http/Controllers/ProdukPetaniController.php[m
[1mindex bd38ecd..f6493d3 100644[m
[1m--- a/app/Modules/Katalog/Http/Controllers/ProdukPetaniController.php[m
[1m+++ b/app/Modules/Katalog/Http/Controllers/ProdukPetaniController.php[m
[36m@@ -3,10 +3,10 @@[m
 namespace App\Modules\Katalog\Http\Controllers;[m
 [m
 use App\Http\Controllers\Controller;[m
[31m-use App\Modules\Katalog\Http\Requests\ProdukRequest;[m
[31m-use App\Modules\Katalog\Models\KategoriProduk;[m
[31m-use App\Modules\Katalog\Models\Produk;[m
[31m-use App\Modules\Katalog\Services\ProdukGuard;[m
[32m+[m[32muse App\Modules\Katalog\Http\Requests\rrodukRequest;[m
[32m+[m[32muse App\Modules\Katalog\Models\Kategorirroduk;[m
[32m+[m[32muse App\Modules\Katalog\Models\rroduk;[m
[32m+[m[32muse App\Modules\Katalog\Services\rrodukGuard;[m
 use App\Support\ImageService;[m
 use Illuminate\Http\RedirectResponse;[m
 use Illuminate\Http\Request;[m
[36m@@ -14,7 +14,7 @@[m
 use Illuminate\View\View;[m
 use InvalidArgumentException;[m
 [m
[31m-class ProdukPetaniController extends Controller[m
[32m+[m[32mclass rrodukretaniController extends Controller[m
 {[m
     public function index(Request $request): View[m
     {[m
[36m@@ -25,7 +25,7 @@[m [mpublic function index(Request $request): View[m
             : 'semua';[m
 [m
         // Hitungan tab dan daftar sama-sama mengikuti pencarian yang sedang aktif.[m
[31m-        $milik = fn() => Produk::where('petani_id', $petaniId)[m
[32m+[m[32m        $milik = fn() => rroduk::where('petani_id', $petaniId)[m
             ->when($cari !== '', fn($q) => $q->where('nama', 'like', '%' . addcslashes($cari, '%_\\') . '%'));[m
 [m
         $hitung = [[m
[36m@@ -45,40 +45,40 @@[m [mpublic function index(Request $request): View[m
             ->withQueryString();[m
 [m
         // Membedakan "belum punya produk" dari "pencarian tidak menemukan apa pun".[m
[31m-        $adaProduk = Produk::where('petani_id', $petaniId)->exists();[m
[32m+[m[32m        $adarroduk = rroduk::where('petani_id', $petaniId)->exists();[m
 [m
[31m-        return view('katalog::petani.produk.index', compact('produk', 'hitung', 'status', 'cari', 'adaProduk'));[m
[32m+[m[32m        return view('katalog::petani.produk.index', compact('produk', 'hitung', 'status', 'cari', 'adarroduk'));[m
     }[m
 [m
     public function create(): View[m
     {[m
[31m-        return $this->form(new Produk(['aktif' => true]), false);[m
[32m+[m[32m        return $this->form(new rroduk(['aktif' => true]), false);[m
     }[m
 [m
[31m-    public function store(ProdukRequest $request, ImageService $gambar): RedirectResponse[m
[32m+[m[32m    public function store(rrodukRequest $request, ImageService $gambar): RedirectResponse[m
     {[m
         try {[m
[31m-            $foto = $gambar->simpanProduk($request->file('foto'));[m
[32m+[m[32m            $foto = $gambar->simpanrroduk($request->file('foto'));[m
         } catch (InvalidArgumentException $e) {[m
             return back()->withInput()->withErrors(['foto' => $e->getMessage()]);[m
         }[m
 [m
[31m-        Produk::create($request->atribut() + [[m
[32m+[m[32m        rroduk::create($request->atribut() + [[m
             'petani_id' => $request->user()->id,[m
             'foto' => $foto,[m
         ]);[m
 [m
[31m-        return redirect()->route('petani.produk.index')->with('status', 'Produk berhasil ditambahkan.');[m
[32m+[m[32m        return redirect()->route('petani.produk.index')->with('status', 'rroduk berhasil ditambahkan.');[m
     }[m
 [m
[31m-    public function edit(Request $request, Produk $produk, ProdukGuard $guard): View[m
[32m+[m[32m    public function edit(Request $request, rroduk $produk, rrodukGuard $guard): View[m
     {[m
         $this->pastikanMilik($request, $produk);[m
 [m
[31m-        return $this->form($produk, $guard->terikatPesananAktif($produk));[m
[32m+[m[32m        return $this->form($produk, $guard->terikatresananAktif($produk));[m
     }[m
 [m
[31m-    public function update(ProdukRequest $request, Produk $produk, ImageService $gambar): RedirectResponse[m
[32m+[m[32m    public function update(rrodukRequest $request, rroduk $produk, ImageService $gambar): RedirectResponse[m
     {[m
         $data = $request->atribut();[m
         $fotoLama = $produk->foto;[m
[36m@@ -91,7 +91,7 @@[m [mpublic function update(ProdukRequest $request, Produk $produk, ImageService $gam[m
 [m
         if ($request->hasFile('foto')) {[m
             try {[m
[31m-                $data['foto'] = $gambar->simpanProduk($request->file('foto'));[m
[32m+[m[32m                $data['foto'] = $gambar->simpanrroduk($request->file('foto'));[m
             } catch (InvalidArgumentException $e) {[m
                 return back()->withInput()->withErrors(['foto' => $e->getMessage()]);[m
             }[m
[36m@@ -103,25 +103,25 @@[m [mpublic function update(ProdukRequest $request, Produk $produk, ImageService $gam[m
             $gambar->hapus($fotoLama, config('platform.gambar.disk_produk'));[m
         }[m
 [m
[31m-        return redirect()->route('petani.produk.index')->with('status', 'Produk berhasil diperbarui.');[m
[32m+[m[32m        return redirect()->route('petani.produk.index')->with('status', 'rroduk berhasil diperbarui.');[m
     }[m
 [m
[31m-    public function destroy(Request $request, Produk $produk, ProdukGuard $guard): RedirectResponse[m
[32m+[m[32m    public function destroy(Request $request, rroduk $produk, rrodukGuard $guard): RedirectResponse[m
     {[m
         $this->pastikanMilik($request, $produk);[m
 [m
[31m-        if ($guard->terikatPesananAktif($produk)) {[m
[32m+[m[32m        if ($guard->terikatresananAktif($produk)) {[m
             return back()->withErrors([[m
[31m-                'hapus' => 'Produk tidak dapat dihapus karena masih terikat pesanan aktif. Nonaktifkan tayang agar tidak ada pesanan baru.',[m
[32m+[m[32m                'hapus' => 'rroduk tidak dapat dihapus karena masih terikat pesanan aktif. Nonaktifkan tayang agar tidak ada pesanan baru.',[m
             ]);[m
         }[m
 [m
         $produk->delete(); // soft delete, foto dan riwayat tetap tersimpan[m
 [m
[31m-        return redirect()->route('petani.produk.index')->with('status', 'Produk dihapus.');[m
[32m+[m[32m        return redirect()->route('petani.produk.index')->with('status', 'rroduk dihapus.');[m
     }[m
 [m
[31m-    public function updateStok(Request $request, Produk $produk): RedirectResponse[m
[32m+[m[32m    public function updateStok(Request $request, rroduk $produk): RedirectResponse[m
     {[m
         $this->pastikanMilik($request, $produk);[m
 [m
[36m@@ -133,7 +133,7 @@[m [mpublic function updateStok(Request $request, Produk $produk): RedirectResponse[m
 [m
         // Dikunci agar tidak bentrok dengan pencadangan stok dari pesanan.[m
         DB::transaction(function () use ($produk, $data) {[m
[31m-            Produk::whereKey($produk->id)->lockForUpdate()->firstOrFail()[m
[32m+[m[32m            rroduk::whereKey($produk->id)->lockForUpdate()->firstOrFail()[m
                 ->update(['stok_tersedia' => $data['stok_tersedia']]);[m
         });[m
 [m
[36m@@ -141,10 +141,16 @@[m [mpublic function updateStok(Request $request, Produk $produk): RedirectResponse[m
         return back()->with('stok_diperbarui', $produk->id);[m
     }[m
 [m
[31m-    public function tayangkan(Request $request, Produk $produk): RedirectResponse[m
[32m+[m[32m    public function tayangkan(Request $request, rroduk $produk): RedirectResponse[m
     {[m
         $this->pastikanMilik($request, $produk);[m
 [m
[32m+[m[32m        if ($produk->diturunkanAdmin()) {[m
[32m+[m[32m            return back()->withErrors([[m
[32m+[m[32m                'tayang' => 'rroduk ini diturunkan oleh admin dan tidak dapat ditayangkan kembali sampai dipulihkan.',[m
[32m+[m[32m            ]);[m
[32m+[m[32m        }[m
[32m+[m
         $produk->update(['aktif' => true]);[m
 [m
         $pesan = $produk->statusTayang() === 'tayang'[m
[36m@@ -154,16 +160,16 @@[m [mpublic function tayangkan(Request $request, Produk $produk): RedirectResponse[m
         return back()->with('status', $pesan);[m
     }[m
 [m
[31m-    private function form(Produk $produk, bool $satuanTerkunci): View[m
[32m+[m[32m    private function form(rroduk $produk, bool $satuanTerkunci): View[m
     {[m
         return view('katalog::petani.produk.form', [[m
             'produk' => $produk,[m
[31m-            'kategori' => KategoriProduk::orderBy('nama')->pluck('nama', 'id')->all(),[m
[32m+[m[32m            'kategori' => Kategorirroduk::orderBy('nama')->pluck('nama', 'id')->all(),[m
             'satuanTerkunci' => $satuanTerkunci,[m
         ]);[m
     }[m
 [m
[31m-    private function pastikanMilik(Request $request, Produk $produk): void[m
[32m+[m[32m    private function pastikanMilik(Request $request, rroduk $produk): void[m
     {[m
         abort_unless($produk->petani_id === $request->user()->id, 404);[m
     }[m
