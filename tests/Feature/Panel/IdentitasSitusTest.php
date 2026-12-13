<?php

use App\Modules\Pengguna\Domain\Peran;
use App\Modules\Pengguna\Infrastructure\Filament\HalamanIdentitasSitus;
use App\Modules\Pengguna\Infrastructure\Model\IdentitasSitus;
use App\Modules\Pengguna\Infrastructure\Model\Pengguna;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

/*
 * Kedua peran staf diuji dengan dataset yang sama di beberapa perilaku:
 * halaman identitas ditolak dan menunya tidak tampil.
 */
dataset('peran selain admin', [
    'staf kecamatan' => [Peran::StafKecamatan, 'staf-kecamatan'],
    'staf kelurahan' => [Peran::StafKelurahan, 'staf-kelurahan'],
]);

it('menyimpan nama situs dan logo dari panel oleh admin kecamatan', function () {
    Storage::fake('public');
    $this->seed();

    $this->actingAs(Pengguna::query()->where('username', 'admin-kecamatan')->sole());

    Livewire::test(HalamanIdentitasSitus::class)
        ->fillForm([
            'nama_situs' => 'Surat Kecamatan Alam Barajo',
            'logo' => UploadedFile::fake()->image('logo.png'),
        ])
        ->call('simpan')
        ->assertHasNoFormErrors();

    $identitas = IdentitasSitus::query()->sole();

    expect($identitas->nama_situs)->toBe('Surat Kecamatan Alam Barajo');

    Storage::disk('public')->assertExists($identitas->logo);
});

it('menolak peran selain admin kecamatan membuka halaman identitas', function (Peran $peran, string $namaPengguna) {
    $this->seed();

    $this->actingAs(Pengguna::query()->where('username', $namaPengguna)->sole());

    Livewire::test(HalamanIdentitasSitus::class)->assertForbidden();
})->with('peran selain admin');

it('menyembunyikan menu identitas situs dari peran selain admin kecamatan', function (Peran $peran, string $namaPengguna) {
    $this->seed();

    $this->actingAs(Pengguna::query()->where('username', $namaPengguna)->sole());

    $this->followingRedirects()->get('/panel')->assertOk()->assertDontSee('Identitas situs');
})->with('peran selain admin');

it('menampilkan identitas di halaman masuk panel dan di navigasi panel', function () {
    Storage::fake('public');
    $this->seed();

    Storage::disk('public')->put('logo/panel.png', 'isi-logo');
    IdentitasSitus::query()->create([
        'nama_situs' => 'Surat Kecamatan Alam Barajo',
        'logo' => 'logo/panel.png',
    ]);

    $this->get('/panel/login')->assertOk()->assertSee('Surat Kecamatan Alam Barajo');

    $this->actingAs(Pengguna::query()->where('username', 'admin-kecamatan')->sole());

    $this->followingRedirects()->get('/panel')->assertOk()
        ->assertSee('Surat Kecamatan Alam Barajo')
        ->assertSee('/storage/logo/panel.png');
});
