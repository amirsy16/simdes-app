<?php

use App\Modules\Wilayah\Application\LihatPenetuju;
use App\Modules\Wilayah\Domain\Tahap;
use Illuminate\Support\Facades\DB;

it('menyebutkan penyetuju untuk suatu tahap dan wilayah', function () {
    $this->seed();

    $kecamatanId = DB::table('kecamatan')->value('id');
    $kelurahanId = DB::table('kelurahan')->where('nama', 'Bagan Pete')->value('id');
    $rwId = DB::table('rw')->where('kelurahan_id', $kelurahanId)->orderBy('id')->value('id');
    $rtId = DB::table('rt')->where('rw_id', $rwId)->orderBy('id')->value('id');

    DB::table('rt')->where('id', $rtId)->update(['nama_ketua' => 'Pak RT', 'nomor_wa_ketua' => '62811']);
    DB::table('rw')->where('id', $rwId)->update(['nama_ketua' => 'Pak RW', 'nomor_wa_ketua' => '62812']);
    DB::table('kelurahan')->where('id', $kelurahanId)->update(['nama_lurah' => 'Pak Lurah', 'nomor_wa_lurah' => '62813']);
    DB::table('kecamatan')->where('id', $kecamatanId)->update(['nama_camat' => 'Pak Camat', 'nomor_wa_camat' => '62814']);

    $lihat = new LihatPenetuju;

    expect($lihat->penetujuTahap(Tahap::Rt, $rtId)?->nama)->toBe('Pak RT')
        ->and($lihat->penetujuTahap(Tahap::Rt, $rtId)?->nomorWa)->toBe('62811')
        ->and($lihat->penetujuTahap(Tahap::Rw, $rwId)?->nama)->toBe('Pak RW')
        ->and($lihat->penetujuTahap(Tahap::Lurah, $kelurahanId)?->nama)->toBe('Pak Lurah')
        ->and($lihat->penetujuTahap(Tahap::Camat, $kecamatanId)?->nomorWa)->toBe('62814');
});

it('mengembalikan null bila wilayah tidak dikenal, dan nama kosong bila belum diisi', function () {
    $this->seed();

    $rtId = DB::table('rt')->orderBy('id')->value('id');
    $rwTanpaKetua = DB::table('rw')->orderBy('id')->value('id');

    $lihat = new LihatPenetuju;

    expect($lihat->penetujuTahap(Tahap::Rt, 99999))->toBeNull()
        ->and($lihat->penetujuTahap(Tahap::Rw, $rwTanpaKetua)?->nama)->toBeNull()
        ->and($lihat->penetujuTahap(Tahap::Rw, $rwTanpaKetua)?->nomorWa)->toBeNull();
});
