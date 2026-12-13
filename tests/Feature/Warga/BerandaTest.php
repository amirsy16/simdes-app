<?php

use App\Modules\Pengguna\Infrastructure\Model\IdentitasSitus;

it('menampilkan nama DigiSurat dan tombol Buat Surat', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('DigiSurat')
        ->assertSee('Buat Surat');
});

it('menampilkan nama situs dan logo yang diatur di identitas', function () {
    IdentitasSitus::query()->create([
        'nama_situs' => 'Surat Kecamatan Alam Barajo',
        'logo' => 'logo/contoh.png',
    ]);

    $html = (string) $this->get('/')->getContent();

    expect($html)->toContain('Surat Kecamatan Alam Barajo')
        ->and($html)->toContain('/storage/logo/contoh.png');
});

it('tidak memuat aset Filament maupun Livewire', function () {
    $html = strtolower((string) $this->get('/')->getContent());

    expect($html)->not->toContain('filament')->not->toContain('livewire');
});

it('membuka halaman Buat Surat lewat tombol di beranda', function () {
    $beranda = $this->get('/')->getContent();

    $tombol = preg_match('/href="([^"]*buat-surat)"/', (string) $beranda, $cocok) === 1 ? $cocok[1] : null;

    expect($tombol)->not->toBeNull();

    $this->get((string) $tombol)
        ->assertOk()
        ->assertSee('Buat Surat');
});
