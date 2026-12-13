<?php

use App\Modules\Pengguna\Infrastructure\Model\Pengguna;

it('debug nav', function () {
    $this->seed();
    $this->actingAs(Pengguna::query()->where('username', 'staf-kecamatan')->sole());

    $html = (string) $this->followingRedirects()->get('/panel')->getContent();

    $pos = stripos($html, 'Kelurahan');
    echo 'posisi: ', $pos === false ? 'tidak ada' : $pos, "\n";

    if ($pos !== false) {
        echo substr($html, max(0, $pos - 250), 600), "\n";
    }

    expect(true)->toBeTrue();
});
