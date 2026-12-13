@extends('layouts.warga')

@section('title', 'Beranda persetujuan')

@section('content')
    <main class="mx-auto flex min-h-screen max-w-lg flex-col items-center justify-center gap-6 px-6 py-10 text-center">
        <h1 class="text-4xl font-bold">Beranda persetujuan</h1>

        @if ($penetuju?->nama)
            <p class="text-xl">Anda masuk sebagai <strong>{{ $penetuju->nama }}</strong>.</p>
        @endif

        <p class="text-xl">Belum ada permohonan yang menunggu keputusan Anda.</p>
    </main>
@endsection
