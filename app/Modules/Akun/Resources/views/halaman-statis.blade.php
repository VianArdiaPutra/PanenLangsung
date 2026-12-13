@extends('layouts.public')

@section('title', $halaman->judul)

@section('breadcrumb')
    <x-breadcrumb :items="[['label' => $halaman->judul]]" />
@endsection
@section('content')
    <div class="mx-auto max-w-3xl px-4 py-10">
        <x-kartu>
            <article class="p-6 md:p-8">
                <h1 class="text-2xl font-bold">{{ $halaman->judul }}</h1>
                <div class="mt-6 whitespace-pre-line text-slate-700">{{ $halaman->isi }}</div>
                <p class="mt-8 text-xs text-slate-500">Terakhir diperbarui {{ $halaman->updated_at->format('d/m/Y') }}</p>
            </article>
        </x-kartu>
    </div>
@endsection
