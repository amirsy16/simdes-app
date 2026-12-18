<?php

use App\Modules\Penduduk\Application\CariPenduduk;
use Illuminate\Support\Facades\DB;

it('menemukan warga oleh NIK dan tanggal lahir yang cocok', function () {
    $this->seed();

    $warga = DB::table('penduduk')->orderBy('id')->first();

    $hasil = app(CariPenduduk::class)->cari($warga->nik, $warga->tanggal_lahir);

    expect($hasil?->nik)->toBe($warga->nik)
        ->and($hasil?->nama)->toBe($warga->nama)
        ->and($hasil?->rtId)->toBe($warga->rt_id);
});

it('mengembalikan null untuk NIK tak dikenal maupun tanggal lahir salah, tanpa bisa dibedakan', function () {
    $this->seed();

    $warga = DB::table('penduduk')->orderBy('id')->first();
    $cari = app(CariPenduduk::class);

    // NIK benar, tanggal lahir salah.
    $salahTanggal = $cari->cari($warga->nik, '1970-01-01');

    // NIK salah, tanggal lahir benar.
    $nikSalah = $cari->cari('3200000000000000', $warga->tanggal_lahir);

    // Keduanya null dan sama tipe, sehingga pembedanya tidak bocor ke pemanggil.
    expect($salahTanggal)->toBeNull()
        ->and($nikSalah)->toBeNull();
});
