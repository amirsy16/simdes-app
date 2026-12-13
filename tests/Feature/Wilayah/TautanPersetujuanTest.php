<?php

use App\Modules\Wilayah\Application\KelolaTautanPersetujuan;
use App\Modules\Wilayah\Domain\Tahap;
use Illuminate\Support\Facades\DB;

it('membuat tautan pribadi yang disimpan sebagai hash', function () {
    $this->seed();

    $rtId = DB::table('rt')->orderBy('id')->value('id');

    $token = app(KelolaTautanPersetujuan::class)->buat(Tahap::Rt, $rtId);

    $tautan = DB::table('tautan_persetujuan')->where('tahap', 'rt')->where('wilayah_id', $rtId)->first();

    expect($token)->toHaveLength(64)
        ->and($tautan)->not->toBeNull()
        ->and($tautan->token_hash)->toBe(hash('sha256', $token))
        ->and($tautan->token_hash)->not->toBe($token)
        ->and($tautan->dicabut_pada)->toBeNull();
});

it('mengganti tautan sehingga token lama tidak berlaku', function () {
    $this->seed();

    $rtId = DB::table('rt')->orderBy('id')->value('id');
    $kelola = app(KelolaTautanPersetujuan::class);

    $tokenLama = $kelola->buat(Tahap::Rt, $rtId);
    $hashLama = DB::table('tautan_persetujuan')->where('tahap', 'rt')->where('wilayah_id', $rtId)->value('token_hash');

    $tokenBaru = $kelola->buat(Tahap::Rt, $rtId);

    expect($tokenBaru)->not->toBe($tokenLama)
        ->and(DB::table('tautan_persetujuan')->where('tahap', 'rt')->where('wilayah_id', $rtId)->value('token_hash'))->toBe(hash('sha256', $tokenBaru))
        ->and(hash('sha256', $tokenLama))->toBe($hashLama)
        ->and($kelola->punyaTautan(Tahap::Rt, $rtId))->toBeTrue();
});

it('mencabut tautan sehingga tidak ada token yang berlaku', function () {
    $this->seed();

    $rwId = DB::table('rw')->orderBy('id')->value('id');
    $kelola = app(KelolaTautanPersetujuan::class);

    $kelola->buat(Tahap::Rw, $rwId);
    $kelola->cabut(Tahap::Rw, $rwId);

    $tautan = DB::table('tautan_persetujuan')->where('tahap', 'rw')->where('wilayah_id', $rwId)->first();

    expect($tautan->token_hash)->toBeNull()
        ->and($tautan->dicabut_pada)->not->toBeNull()
        ->and($kelola->punyaTautan(Tahap::Rw, $rwId))->toBeFalse();
});

it('tidak membuat baris baru saat mencabut penyetuju yang belum pernah punya tautan', function () {
    $this->seed();

    $rwId = DB::table('rw')->orderBy('id')->value('id');

    app(KelolaTautanPersetujuan::class)->cabut(Tahap::Rw, $rwId);

    expect(DB::table('tautan_persetujuan')->where('tahap', 'rw')->where('wilayah_id', $rwId)->exists())->toBeFalse();
});
