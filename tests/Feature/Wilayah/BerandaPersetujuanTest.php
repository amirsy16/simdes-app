<?php

use App\Modules\Wilayah\Application\KelolaTautanPersetujuan;
use App\Modules\Wilayah\Domain\Tahap;
use Illuminate\Support\Facades\DB;

it('membuka beranda persetujuan dengan tautan yang sah', function () {
    $this->seed();

    $rtId = DB::table('rt')->orderBy('id')->value('id');
    DB::table('rt')->where('id', $rtId)->update(['nama_ketua' => 'Pak Ketua RT']);

    $token = app(KelolaTautanPersetujuan::class)->buat(Tahap::Rt, $rtId);

    $respons = $this->get('/persetujuan/'.$token);

    $html = strtolower((string) $respons->getContent());

    expect($respons->getStatusCode())->toBe(200)
        ->and($html)->toContain('beranda persetujuan')
        ->and($html)->toContain('pak ketua rt')
        ->and($html)->toContain('belum ada permohonan')
        ->and($html)->not->toContain('filament')
        ->and($html)->not->toContain('livewire');
});

it('menolak tautan yang tidak sah, sudah diganti, atau sudah dicabut', function () {
    $this->seed();

    $rtId = DB::table('rt')->orderBy('id')->value('id');
    $kelola = app(KelolaTautanPersetujuan::class);

    $tokenLama = $kelola->buat(Tahap::Rt, $rtId);

    // Token yang tidak pernah ada.
    $this->get('/persetujuan/token-ngawur')->assertNotFound();

    // Token lama setelah diganti.
    $tokenBaru = $kelola->buat(Tahap::Rt, $rtId);
    $this->get('/persetujuan/'.$tokenLama)->assertNotFound();
    $this->get('/persetujuan/'.$tokenBaru)->assertOk();

    // Token terakhir setelah dicabut.
    $kelola->cabut(Tahap::Rt, $rtId);
    $this->get('/persetujuan/'.$tokenBaru)->assertNotFound();
});
