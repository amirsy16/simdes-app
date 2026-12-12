<?php

namespace App\Modules\Wilayah\Infrastructure\Database\Seeders;

use App\Modules\Wilayah\Infrastructure\Model\Kecamatan;
use App\Modules\Wilayah\Infrastructure\Model\Kelurahan;
use Illuminate\Database\Seeder;

class WilayahSeeder extends Seeder
{
    public function run(): void
    {
        $kecamatan = Kecamatan::firstOrCreate(['nama' => 'Alam Barajo']);

        foreach (['Bagan Pete', 'Beliung', 'Kenali Besar', 'Mayang Mangurai', 'Rawa Sari'] as $nama) {
            Kelurahan::firstOrCreate(
                ['nama' => $nama],
                ['kecamatan_id' => $kecamatan->id],
            );
        }
    }
}
