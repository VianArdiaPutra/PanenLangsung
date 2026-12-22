@extends('errors.minimal')

@section('title', 'Terjadi kesalahan')

@section('content')
    @include('errors._pesan', [
        'kode' => 500,
        'judul' => 'Terjadi kesalahan di server',
        'pesan' => 'Maaf, ada gangguan di sisi kami. Silakan coba lagi beberapa saat lagi.',
    ])
@endsection
