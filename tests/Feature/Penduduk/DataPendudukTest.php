<?php

use App\Modules\Pengguna\Infrastructure\Model\Pengguna;
use Illuminate\Support\Facades\DB;

it('mengisi 600 warga contoh, sepuluh per RT', function () {
    $this->seed();

    expect(DB::table('penduduk')->count())->toBe(600)
        ->and(DB::table('penduduk')->distinct()->count('rt_id'))->toBe(60);
});

it('menghubungkan setiap warga ke RT yang ada dan mengisi NIK unik 16 digit', function () {
    $this->seed();

    $wargaSalah = DB::table('penduduk')
        ->leftJoin('rt', 'rt.id', '=', 'penduduk.rt_id')
        ->whereNull('rt.id')
        ->count();

    $nik = DB::table('penduduk')->pluck('nik');

    expect($wargaSalah)->toBe(0)
        ->and($nik->unique()->count())->toBe(600)
        ->and($nik->map(fn (string $v) => strlen($v))->unique()->all())->toBe([16])
        ->and($nik->every(fn (string $v) => ctype_digit($v)))->toBeTrue();
});

it('mengisi warga dengan tanggal lahir, alamat, dan nomor WhatsApp', function () {
    $this->seed();

    $kosong = DB::table('penduduk')
        ->whereNull('tanggal_lahir')
        ->orWhereNull('alamat')
        ->orWhereNull('nomor_wa')
        ->count();

    expect($kosong)->toBe(0);
});

it('menyimpan lingkup kelurahan staf kelurahan pada akunnya', function () {
    $this->seed();

    $kelurahanId = DB::table('kelurahan')->where('nama', 'Bagan Pete')->value('id');

    expect(Pengguna::query()->where('username', 'staf-kelurahan')->value('kelurahan_id'))->toBe($kelurahanId)
        ->and(Pengguna::query()->where('username', 'staf-kecamatan')->value('kelurahan_id'))->toBeNull()
        ->and(Pengguna::query()->where('username', 'admin-kecamatan')->value('kelurahan_id'))->toBeNull();
});
