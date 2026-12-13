<?php

use App\Modules\Pengguna\Domain\Peran;
use App\Modules\Pengguna\Infrastructure\Model\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/*
 * Uji fitur memakai basis data uji yang dimigrasi ulang untuk setiap
 * proses, dan tidak memerlukan aset Vite yang sudah dibangun.
 */
pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->beforeEach(function () {
        $this->withoutVite();

        // Uji halaman panel merender komponen Livewire, dan Livewire menyimpan
        // tanda itu di properti statik untuk menginjeksikan asetnya ke respons
        // non-Livewire berikutnya (perilaku navigasi SPA Livewire). Tanpa
        // dibersihkan, aset itu bocor ke uji halaman warga pada proses yang
        // sama. flushState() menyetel ulang semua statik komponen Livewire.
        app('livewire')->flushState();
    })
    ->in('Feature');

/*
 * Helper bersama: masuk sebagai admin kecamatan untuk uji panel.
 */
function masukAdminKecamatan(): Pengguna
{
    test()->seed();

    $pengguna = Pengguna::query()->where('username', 'admin-kecamatan')->sole();
    test()->actingAs($pengguna);

    return $pengguna;
}

/*
 * Dataset bersama: peran di luar admin kecamatan, dipakai beberapa uji hak
 * akses yang perilakunya sama (ditolak, menu tak terlihat).
 */
dataset('peran selain admin', [
    'staf kecamatan' => [Peran::StafKecamatan, 'staf-kecamatan'],
    'staf kelurahan' => [Peran::StafKelurahan, 'staf-kelurahan'],
]);
