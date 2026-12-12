<?php

use Illuminate\Support\Facades\DB;

it('mengisi satu kecamatan dan lima kelurahan sebagai data awal', function () {
    $this->seed();

    expect(DB::table('kecamatan')->pluck('nama')->all())->toBe(['Alam Barajo']);

    expect(DB::table('kelurahan')->orderBy('id')->pluck('nama')->all())->toBe([
        'Bagan Pete',
        'Beliung',
        'Kenali Besar',
        'Mayang Mangurai',
        'Rawa Sari',
    ]);
});

it('menghubungkan setiap kelurahan ke kecamatan Alam Barajo', function () {
    $this->seed();

    $kecamatanIds = DB::table('kelurahan')->distinct()->pluck('kecamatan_id');

    expect($kecamatanIds)->toHaveCount(1)
        ->and($kecamatanIds->first())->toBe(DB::table('kecamatan')->where('nama', 'Alam Barajo')->value('id'));
});
