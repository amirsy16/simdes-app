@extends('layouts.warga')

@section('title', 'DigiSurat')

@section('content')
    <main class="mx-auto flex min-h-screen max-w-lg flex-col items-center justify-center gap-6 px-6 py-10 text-center">
        <h1 class="text-5xl font-bold">DigiSurat</h1>

        <p class="text-xl">Layanan surat Kecamatan Alam Barajo</p>

        <a
        href="{{ route('buat-surat') }}"
        class="inline-flex min-h-14 items-center justify-center rounded-2xl bg-green-700 px-8 text-xl font-semibold text-white"
        >
            Buat Surat
        </a>
    </main>
@endsection
