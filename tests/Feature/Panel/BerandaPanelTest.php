<?php

use App\Modules\Pengguna\Infrastructure\Model\Pengguna;

it('menampilkan kartu antrean pada beranda panel', function () {
    $this->seed();

    $this->actingAs(Pengguna::query()->where('username', 'admin-kecamatan')->sole());

    $this->get('/panel')->assertRedirect();

    $this->followingRedirects()->get('/panel')->assertOk()
        ->assertSee('Menunggu pemeriksaan')
        ->assertSee('Menunggu pejabat')
        ->assertSee('Terlambat')
        ->assertSee('Selesai hari ini');
});
