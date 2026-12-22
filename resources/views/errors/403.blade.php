@extends('layouts.public')

@section('title', 'Akses ditolak')

@section('content')
    @include('errors._pesan', [
        'kode' => 403,
        'judul' => 'Akses ditolak',
        'pesan' => 'Anda tidak memiliki izin untuk membuka halaman ini.',
    ])
@endsection
