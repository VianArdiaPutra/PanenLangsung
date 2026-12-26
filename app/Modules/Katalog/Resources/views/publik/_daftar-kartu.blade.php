{{-- Kumpulan kartu produk. Variabel: $produk (paginator), $denganStok (bool), $ratingProduk (array). Dipakai halaman dan muatan scroll. --}}
@foreach ($produk as $p)
    <x-kartu-produk :produk="$p" :dengan-stok="$denganStok" :rating="$ratingProduk[$p->id] ?? null" />
@endforeach
