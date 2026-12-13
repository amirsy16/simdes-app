@extends('layouts.warga')

@section('title', $identitas->namaSitus)

@section('content')
    <main class="mx-auto flex min-h-screen max-w-lg flex-col items-center justify-center gap-6 px-6 py-10 text-center">
        @if ($logoUrl)
            <img src="{{ $logoUrl }}" alt="{{ $identitas->namaSitus }}" class="mx-auto h-24 w-auto">
        @endif

        <h1 class="text-5xl font-bold">{{ $identitas->namaSitus }}</h1>

        <p class="text-xl">Layanan surat Kecamatan Alam Barajo</p>

        <a
        href="{{ route('buat-surat') }}"
        class="inline-flex min-h-14 items-center justify-center rounded-2xl bg-green-700 px-8 text-xl font-semibold text-white"
        >
            Buat Surat
        </a>
    </main>
@endsection
