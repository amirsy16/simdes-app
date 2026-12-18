<?php

namespace App\Modules\Pengguna\Infrastructure\Database\Seeders;

use App\Modules\Pengguna\Domain\Peran;
use App\Modules\Pengguna\Infrastructure\Model\Pengguna;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PenggunaSeeder extends Seeder
{
    public function run(): void
    {
        // Lingkup contoh: staf kelurahan bertugas di kelurahan pertama.
        $kelurahanId = DB::table('kelurahan')->orderBy('id')->value('id');

        foreach ([
            ['nama' => 'Admin Kecamatan', 'username' => 'admin-kecamatan', 'peran' => Peran::AdminKecamatan, 'kelurahan_id' => null],
            ['nama' => 'Staf Kecamatan', 'username' => 'staf-kecamatan', 'peran' => Peran::StafKecamatan, 'kelurahan_id' => null],
            ['nama' => 'Staf Kelurahan', 'username' => 'staf-kelurahan', 'peran' => Peran::StafKelurahan, 'kelurahan_id' => $kelurahanId],
        ] as $akun) {
            // firstOrCreate, bukan updateOrCreate: pengisian ulang tidak boleh
            // menimpa nama dan kata sandi yang sudah diubah petugasnya.
            Pengguna::firstOrCreate(
                ['username' => $akun['username']],
                [
                    'nama' => $akun['nama'],
                    'password' => 'password',
                    'peran' => $akun['peran'],
                    'kelurahan_id' => $akun['kelurahan_id'],
                ],
            );
        }
    }
}
