<?php

it('menampilkan nama DigiSurat dan tombol Buat Surat', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('DigiSurat')
        ->assertSee('Buat Surat');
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
