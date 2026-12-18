<?php

use App\Modules\Wilayah\Application\CariSimpulWilayah;
use App\Modules\Wilayah\Application\DaftarWilayah;
use App\Modules\Wilayah\Application\LihatWilayahWarga;
use Illuminate\Support\Facades\DB;

it('menemukan wilayah seorang warga dari RT-nya', function () {
    $this->seed();

    $rtId = DB::table('rt')->orderBy('id')->value('id');

    $wilayah = app(LihatWilayahWarga::class)->wargaDariRt($rtId);

    expect($wilayah?->rtId)->toBe($rtId)
        ->and($wilayah?->namaRt)->toBe('RT 001/001')
        ->and($wilayah?->namaRw)->toBe('RW 001')
        ->and($wilayah?->kelurahanId)->toBe(DB::table('kelurahan')->where('nama', 'Bagan Pete')->value('id'))
        ->and($wilayah?->namaKelurahan)->toBe('Bagan Pete')
        ->and(app(LihatWilayahWarga::class)->wargaDariRt(99999))->toBeNull();
});

it('mencari simpul RT dari nama kelurahan, RW, dan RT', function () {
    $this->seed();

    $rtIdYangBenar = DB::table('rt')
        ->join('rw', 'rw.id', '=', 'rt.rw_id')
        ->join('kelurahan', 'kelurahan.id', '=', 'rw.kelurahan_id')
        ->where('kelurahan.nama', 'Bagan Pete')
        ->where('rw.nama', 'RW 001')
        ->where('rt.nama', 'RT 001/001')
        ->value('rt.id');

    expect(app(CariSimpulWilayah::class)->cari('Bagan Pete', 'RW 001', 'RT 001/001'))->toBe($rtIdYangBenar)
        ->and(app(CariSimpulWilayah::class)->cari('Bagan Pete', 'RW 001', 'RT aneh'))->toBeNull()
        ->and(app(CariSimpulWilayah::class)->cari('Kelurahan salah', 'RW 001', 'RT 001/001'))->toBeNull();
});

it('mendaftar kelurahan, RW, dan RT bertingkat untuk formulir', function () {
    $this->seed();

    $daftar = app(DaftarWilayah::class);

    $kelurahan = $daftar->kelurahan();

    expect($kelurahan)->toHaveCount(5)
        ->and($kelurahan[0]['nama'])->toBe('Bagan Pete');

    $rw = $daftar->rwDiKelurahan((int) $kelurahan[0]['id']);

    expect($rw)->toHaveCount(3)
        ->and($rw[0]['nama'])->toBe('RW 001');

    $rt = $daftar->rtDiRw((int) $rw[0]['id']);

    expect($rt)->toHaveCount(4)
        ->and($rt[0]['nama'])->toBe('RT 001/001');
});
