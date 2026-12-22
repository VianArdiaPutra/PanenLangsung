@extends('layouts.public')

@section('title', 'Terlalu banyak permintaan')

@section('content')
    @include('errors._pesan', [
        'kode' => 429,
        'judul' => 'Terlalu banyak permintaan',
        'pesan' => 'Anda terlalu sering mengirim permintaan. Tunggu sebentar lalu coba lagi.',
    ])
@endsection
