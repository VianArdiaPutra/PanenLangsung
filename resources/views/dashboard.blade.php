@extends('layouts.dashboard')

@section('title', 'Dashboard')
@section('judul', 'Dashboard')

@section('content')
    <x-kartu class="max-w-xl">
        <div class="p-5">
            <p class="text-sm text-slate-500">Selamat datang,</p>
            <p class="text-xl font-bold">{{ auth()->user()->name }}</p>
            <span class="mt-3 inline-block rounded-lg bg-green-50 px-3 py-1 text-xs font-semibold capitalize text-green-800">
                {{ auth()->user()->peran }}
            </span>
        </div>
    </x-kartu>
@endsection
