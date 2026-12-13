<?php

use Illuminate\Support\Facades\DB;

it('mengisi struktur RW dan RT contoh di bawah tiap kelurahan', function () {
    $this->seed();

    // Data contoh spesifikasi: tiap kelurahan 3 RW, tiap RW 4 RT.
    expect(DB::table('rw')->count())->toBe(15)
        ->and(DB::table('rt')->count())->toBe(60);

    $kelurahanIds = DB::table('kelurahan')->orderBy('id')->pluck('id');

    foreach ($kelurahanIds as $kelurahanId) {
        $rwIds = DB::table('rw')->where('kelurahan_id', $kelurahanId)->orderBy('id')->pluck('id');

        expect($rwIds)->toHaveCount(3);

        foreach ($rwIds as $rwId) {
            expect(DB::table('rt')->where('rw_id', $rwId)->count())->toBe(4);
        }
    }
});

it('menghubungkan setiap RT ke RW di kelurahan yang benar', function () {
    $this->seed();

    $rtSalah = DB::table('rt')
        ->join('rw', 'rw.id', '=', 'rt.rw_id')
        ->join('kelurahan', 'kelurahan.id', '=', 'rw.kelurahan_id')
        ->whereNull('kelurahan.id')
        ->count();

    expect($rtSalah)->toBe(0)
        ->and(DB::table('rw')->whereNull('kelurahan_id')->count())->toBe(0);
});
