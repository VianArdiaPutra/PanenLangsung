@extends('errors.minimal')

@section('title', 'Sedang dalam perawatan')

@section('content')
    @include('errors._pesan', [
        'kode' => 503,
        'judul' => 'Sedang dalam perawatan',
        'pesan' => 'Layanan sedang diperbarui. Silakan kembali beberapa saat lagi.',
    ])
@endsection
