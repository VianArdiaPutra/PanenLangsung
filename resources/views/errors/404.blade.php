@extends('layouts.public')

@section('title', 'Halaman tidak ditemukan')

@section('content')
    @include('errors._pesan', [
        'kode' => 404,
        'judul' => 'Halaman tidak ditemukan',
        'pesan' => 'Halaman yang Anda cari tidak ada, sudah dipindahkan, atau sedang tidak tayang.',
    ])
@endsection
