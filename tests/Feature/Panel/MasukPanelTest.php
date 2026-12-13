<?php

use App\Modules\Pengguna\Domain\Peran;
use App\Modules\Pengguna\Infrastructure\Filament\MasukPanel;
use Livewire\Livewire;

it('mengarahkan pengunjung tanpa akun ke halaman masuk', function () {
    $this->get('/panel')->assertRedirect('/panel/login');
});

it('memasukkan akun contoh ke panel sesuai perannya', function (Peran $peran, string $namaPengguna) {
    $this->seed();

    Livewire::test(MasukPanel::class)
        ->set('data.username', $namaPengguna)
        ->set('data.password', 'password')
        ->call('authenticate')
        ->assertHasNoFormErrors()
        ->assertRedirect('/panel');

    expect(auth()->user())
        ->not->toBeNull()
        ->peran->toBe($peran);

    $this->followingRedirects()->get('/panel')->assertOk();
})->with([
    'admin kecamatan' => [Peran::AdminKecamatan, 'admin-kecamatan'],
    'staf kecamatan' => [Peran::StafKecamatan, 'staf-kecamatan'],
    'staf kelurahan' => [Peran::StafKelurahan, 'staf-kelurahan'],
]);

it('menolak masuk bila kata sandi salah', function () {
    $this->seed();

    Livewire::test(MasukPanel::class)
        ->set('data.username', 'admin-kecamatan')
        ->set('data.password', 'kata-sandi-salah')
        ->call('authenticate')
        ->assertHasFormErrors(['username'])
        ->assertNoRedirect();

    $this->assertGuest();
});

it('memberi pesan isian wajib dalam bahasa Indonesia', function () {
    $halaman = Livewire::test(MasukPanel::class)->call('authenticate')->assertHasFormErrors(['username' => 'required']);

    expect($halaman->instance()->getErrorBag()->first('data.username'))->toBe('Nama pengguna wajib diisi.');
});
