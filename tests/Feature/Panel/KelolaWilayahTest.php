<?php

use App\Modules\Pengguna\Domain\Peran;
use App\Modules\Pengguna\Infrastructure\Model\Pengguna;
use App\Modules\Wilayah\Infrastructure\Filament\HalamanCamat;
use App\Modules\Wilayah\Infrastructure\Filament\KelurahanResource\Pages\EditKelurahan;
use App\Modules\Wilayah\Infrastructure\Filament\RtResource\Pages\EditRt;
use App\Modules\Wilayah\Infrastructure\Filament\RwResource\Pages\CreateRw;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;

function masukAdminKecamatan(): Pengguna
{
    test()->seed();

    $pengguna = Pengguna::query()->where('username', 'admin-kecamatan')->sole();
    test()->actingAs($pengguna);

    return $pengguna;
}

it('mengubah lurah kelurahan dari panel', function () {
    $admin = masukAdminKecamatan();
    $kelurahanId = DB::table('kelurahan')->where('nama', 'Bagan Pete')->value('id');

    Livewire::test(EditKelurahan::class, ['record' => $kelurahanId])
        ->fillForm(['nama_lurah' => 'Pak Lurah Pete', 'nomor_wa_lurah' => '628120'])
        ->call('save')
        ->assertHasNoFormErrors();

    expect(DB::table('kelurahan')->find($kelurahanId)->nama_lurah)->toBe('Pak Lurah Pete');
});

it('menambahkan RW di bawah kelurahan dari panel', function () {
    masukAdminKecamatan();
    $kelurahanId = DB::table('kelurahan')->where('nama', 'Bagan Pete')->value('id');

    Livewire::test(CreateRw::class)
        ->fillForm([
            'kelurahan_id' => $kelurahanId,
            'nama' => 'RW 004',
            'nama_ketua' => 'Pak RW Empat',
            'nomor_wa_ketua' => '628121',
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $rw = DB::table('rw')->where('nama', 'RW 004')->first();

    expect($rw)->not->toBeNull()
        ->and($rw->kelurahan_id)->toBe($kelurahanId)
        ->and($rw->nama_ketua)->toBe('Pak RW Empat');
});

it('mengubah ketua RT dari panel', function () {
    masukAdminKecamatan();
    $rtId = DB::table('rt')->orderBy('id')->value('id');

    Livewire::test(EditRt::class, ['record' => $rtId])
        ->fillForm(['nama_ketua' => 'Pak Ketua RT', 'nomor_wa_ketua' => '628122'])
        ->call('save')
        ->assertHasNoFormErrors();

    expect(DB::table('rt')->find($rtId)->nama_ketua)->toBe('Pak Ketua RT');
});

it('mengisi camat dari panel', function () {
    masukAdminKecamatan();

    Livewire::test(HalamanCamat::class)
        ->fillForm(['nama_camat' => 'Pak Camat', 'nomor_wa_camat' => '628123'])
        ->call('simpan')
        ->assertHasNoFormErrors();

    expect(DB::table('kecamatan')->value('nama_camat'))->toBe('Pak Camat');
});

it('membuat dan mencabut tautan persetujuan dari panel', function () {
    masukAdminKecamatan();
    $rtId = DB::table('rt')->orderBy('id')->value('id');

    Livewire::test(EditRt::class, ['record' => $rtId])
        ->callAction('tautan')
        ->assertNotified();

    expect(DB::table('tautan_persetujuan')->where('tahap', 'rt')->where('wilayah_id', $rtId)->whereNotNull('token_hash')->exists())->toBeTrue();

    Livewire::test(EditRt::class, ['record' => $rtId])
        ->callAction('cabut-tautan')
        ->assertNotified();

    expect(DB::table('tautan_persetujuan')->where('tahap', 'rt')->where('wilayah_id', $rtId)->value('token_hash'))->toBeNull();
});

it('menolak peran selain admin mengelola wilayah', function (Peran $peran, string $namaPengguna) {
    $this->seed();
    $this->actingAs(Pengguna::query()->where('username', $namaPengguna)->sole());

    $kelurahanId = DB::table('kelurahan')->value('id');

    Livewire::test(EditKelurahan::class, ['record' => $kelurahanId])->assertForbidden();

    $this->followingRedirects()->get('/panel/rw')->assertForbidden();
})->with('peran selain admin');

it('menyembunyikan menu wilayah dari peran selain admin', function (Peran $peran, string $namaPengguna) {
    $this->seed();
    $this->actingAs(Pengguna::query()->where('username', $namaPengguna)->sole());

    // Jarumnya fragmen URL menu, karena nama akun "Staf Kelurahan" sendiri
    // memuat kata Kelurahan.
    $this->followingRedirects()->get('/panel')->assertOk()->assertDontSee('panel/kelurahan');
})->with('peran selain admin');
