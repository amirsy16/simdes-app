<?php

use App\Modules\Penduduk\Infrastructure\Filament\PendudukResource\Pages\CreatePenduduk;
use App\Modules\Penduduk\Infrastructure\Filament\PendudukResource\Pages\EditPenduduk;
use App\Modules\Penduduk\Infrastructure\Filament\PendudukResource\Pages\ListPenduduk;
use App\Modules\Penduduk\Infrastructure\Model\Penduduk;
use App\Modules\Pengguna\Application\LihatLingkupAkun;
use App\Modules\Pengguna\Infrastructure\Model\Pengguna;
use App\Modules\Wilayah\Application\LihatWilayahWarga;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;

it('petugas kecamatan mencari warga berdasarkan NIK dan nama', function () {
    $this->seed();
    $this->actingAs(Pengguna::query()->where('username', 'staf-kecamatan')->sole());

    $warga = Penduduk::query()->orderBy('id')->first();

    Livewire::test(ListPenduduk::class)
        ->searchTable($warga->nik)
        ->assertSee($warga->nama);

    Livewire::test(ListPenduduk::class)
        ->searchTable($warga->nama)
        ->assertSee($warga->nama);

    Livewire::test(ListPenduduk::class)
        ->searchTable('nik-tidak-ada')
        ->assertDontSee($warga->nama);
});

it('menambahkan satu warga lewat formulir', function () {
    $this->seed();
    $this->actingAs(Pengguna::query()->where('username', 'staf-kecamatan')->sole());

    $wilayah = app(LihatWilayahWarga::class)->wargaDariRt(
        DB::table('rt')->orderBy('id')->value('id'),
    );

    Livewire::test(CreatePenduduk::class)
        ->fillForm([
            'kelurahan_id' => $wilayah->kelurahanId,
            'rw_id' => $wilayah->rwId,
            'rt_id' => $wilayah->rtId,
            'nik' => '1671019901010009',
            'nama' => 'Warga Uji Baru',
            'tanggal_lahir' => '1990-01-01',
            'alamat' => 'Jl. Uji No. 1',
            'nomor_wa' => '6281299999999',
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $baru = DB::table('penduduk')->where('nik', '1671019901010009')->first();

    expect($baru)->not->toBeNull()
        ->and($baru->nama)->toBe('Warga Uji Baru')
        ->and($baru->rt_id)->toBe($wilayah->rtId);
});

it('mengubah satu warga lewat formulir', function () {
    $this->seed();
    $this->actingAs(Pengguna::query()->where('username', 'staf-kecamatan')->sole());

    $warga = Penduduk::query()->orderBy('id')->first();

    Livewire::test(EditPenduduk::class, ['record' => $warga->id])
        ->fillForm(['nama' => 'Nama Baru Warga'])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($warga->fresh()->nama)->toBe('Nama Baru Warga');
});

it('staf kelurahan hanya melihat penduduk kelurahannya, dibatasi di query', function () {
    $this->seed();
    $this->actingAs(Pengguna::query()->where('username', 'staf-kelurahan')->sole());

    $pendudukSaya = Penduduk::query()->whereIn('rt_id', rtIdsKelurahan(simpulKelurahan('Bagan Pete')['kelurahanId']))->first();
    $pendudukLain = Penduduk::query()->whereIn('rt_id', rtIdsKelurahan(simpulKelurahan('Rawa Sari')['kelurahanId']))->first();

    // Mencari NIK di luar lingkup tidak boleh menemukan apa pun: asersi ini
    // kuat pada tingkat query, tak bergantung halaman tabel.
    Livewire::test(ListPenduduk::class)
        ->searchTable($pendudukSaya->nik)
        ->assertSee($pendudukSaya->nama);

    Livewire::test(ListPenduduk::class)
        ->searchTable($pendudukLain->nik)
        ->assertDontSee($pendudukLain->nama);
});

it('staf kelurahan tidak dapat membuka warga kelurahan lain', function () {
    $this->seed();
    $this->actingAs(Pengguna::query()->where('username', 'staf-kelurahan')->sole());

    $pendudukLain = Penduduk::query()
        ->whereIn('rt_id', rtIdsKelurahan(simpulKelurahan('Rawa Sari')['kelurahanId']))
        ->first();

    Livewire::test(EditPenduduk::class, ['record' => $pendudukLain->id])->assertForbidden();
});

it('formulir menolak RT di luar kelurahan staf kelurahan', function () {
    $this->seed();
    $this->actingAs(Pengguna::query()->where('username', 'staf-kelurahan')->sole());

    $simpulLain = simpulKelurahan('Rawa Sari');

    Livewire::test(CreatePenduduk::class)
        ->fillForm([
            'kelurahan_id' => $simpulLain['kelurahanId'],
            'rw_id' => $simpulLain['rwId'],
            'rt_id' => $simpulLain['rtId'],
            'nik' => '1671019901010008',
            'nama' => 'Warga Luar',
            'tanggal_lahir' => '1990-01-01',
        ])
        ->call('create')
        ->assertHasFormErrors(['rt_id']);
});

it('lingkup akun diketahui lewat use case publik Pengguna', function () {
    $this->seed();

    $kelurahanId = DB::table('kelurahan')->where('nama', 'Bagan Pete')->value('id');
    $lihat = new LihatLingkupAkun;

    expect($lihat->kelurahanId((int) Pengguna::query()->where('username', 'staf-kelurahan')->value('id')))->toBe($kelurahanId)
        ->and($lihat->kelurahanId((int) Pengguna::query()->where('username', 'admin-kecamatan')->value('id')))->toBeNull()
        ->and($lihat->kelurahanId(99999))->toBeNull();
});

it('admin kecamatan melihat dan mengubah penduduk kelurahan mana pun', function () {
    masukAdminKecamatan();

    $pendudukLain = Penduduk::query()
        ->whereIn('rt_id', rtIdsKelurahan(simpulKelurahan('Rawa Sari')['kelurahanId']))
        ->first();

    Livewire::test(ListPenduduk::class)
        ->searchTable($pendudukLain->nik)
        ->assertSee($pendudukLain->nama);

    Livewire::test(EditPenduduk::class, ['record' => $pendudukLain->id])
        ->fillForm(['nama' => 'Diubah Admin'])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($pendudukLain->fresh()->nama)->toBe('Diubah Admin');
});
