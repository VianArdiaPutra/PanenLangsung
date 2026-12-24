{{-- Kumpulan kartu produk. Variabel: $produk (paginator), $denganStok (bool). Dipakai halaman dan muatan scroll. --}}
@foreach ($produk as $p)
    <x-kartu-produk :produk="$p" :dengan-stok="$denganStok" />
@endforeach
