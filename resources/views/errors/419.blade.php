@extends('layouts.public')

@section('title', 'Sesi kedaluwarsa')

@section('content')
    @include('errors._pesan', [
        'kode' => 419,
        'judul' => 'Sesi halaman kedaluwarsa',
        'pesan' => 'Halaman ini terlalu lama dibuka. Muat ulang halaman lalu coba lagi.',
    ])
@endsection
