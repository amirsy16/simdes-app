<?php

use App\Modules\Pengguna\Domain\Peran;
use App\Modules\Pengguna\Infrastructure\Model\Pengguna;
use Illuminate\Support\Facades\Hash;

it('membuat tiga akun contoh sesuai perannya', function () {
    $this->seed();

    $akun = Pengguna::query()->orderBy('username')->get()->map(
        fn (Pengguna $p) => [$p->username, $p->nama, $p->peran],
    )->all();

    expect($akun)->toBe([
        ['admin-kecamatan', 'Admin Kecamatan', Peran::AdminKecamatan],
        ['staf-kecamatan', 'Staf Kecamatan', Peran::StafKecamatan],
        ['staf-kelurahan', 'Staf Kelurahan', Peran::StafKelurahan],
    ]);
});

it('membiarkan akun contoh yang sudah diubah tetap apa adanya saat mengisi ulang', function () {
    $this->seed();

    // Petugas sudah mengganti nama dan kata sandinya sendiri.
    $pengguna = Pengguna::query()->where('username', 'staf-kelurahan')->firstOrFail();
    $pengguna->update(['nama' => 'Rina', 'password' => 'sandi-baru-rina']);

    $this->seed();

    $pengguna->refresh();

    expect($pengguna->nama)->toBe('Rina')
        ->and(Hash::check('sandi-baru-rina', $pengguna->password))->toBeTrue();
});
