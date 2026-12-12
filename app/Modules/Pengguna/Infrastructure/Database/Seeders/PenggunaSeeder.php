<?php

namespace App\Modules\Pengguna\Infrastructure\Database\Seeders;

use App\Modules\Pengguna\Domain\Peran;
use App\Modules\Pengguna\Infrastructure\Model\Pengguna;
use Illuminate\Database\Seeder;

class PenggunaSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['nama' => 'Admin Kecamatan', 'username' => 'admin-kecamatan', 'peran' => Peran::AdminKecamatan],
            ['nama' => 'Staf Kecamatan', 'username' => 'staf-kecamatan', 'peran' => Peran::StafKecamatan],
            ['nama' => 'Staf Kelurahan', 'username' => 'staf-kelurahan', 'peran' => Peran::StafKelurahan],
        ] as $akun) {
            // firstOrCreate, bukan updateOrCreate: pengisian ulang tidak boleh
            // menimpa nama dan kata sandi yang sudah diubah petugasnya.
            Pengguna::firstOrCreate(
                ['username' => $akun['username']],
                [
                    'nama' => $akun['nama'],
                    'password' => 'password',
                    'peran' => $akun['peran'],
                ],
            );
        }
    }
}
