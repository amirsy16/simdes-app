@extends('layouts.warga')

@section('title', 'Buat Surat')

@section('content')
    <main class="mx-auto flex min-h-screen max-w-lg flex-col items-center justify-center gap-6 px-6 py-10 text-center">
        <h1 class="text-4xl font-bold">Buat Surat</h1>

        <p>Langkah membuat surat masih disiapkan.</p>

        <a href="{{ route('beranda') }}" class="inline-flex min-h-14 items-center justify-center rounded-2xl bg-red-700 px-8 text-xl font-semibold text-white">
            Kembali
        </a>
    </main>
@endsection
