{{-- Kumpulan kartu produk. Variabel: $produk (paginator), $denganStok (bool), $ratingPetani (array). Dipakai halaman dan muatan scroll. --}}
@foreach ($produk as $p)
    <x-kartu-produk :produk="$p" :dengan-stok="$denganStok" :rating="$ratingPetani[$p->petani_id] ?? null" />
@endforeach
