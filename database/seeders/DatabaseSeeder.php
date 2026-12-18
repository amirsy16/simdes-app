<?php

namespace Database\Seeders;

use App\Modules\Penduduk\Infrastructure\Database\Seeders\PendudukSeeder;
use App\Modules\Pengguna\Infrastructure\Database\Seeders\PenggunaSeeder;
use App\Modules\Wilayah\Infrastructure\Database\Seeders\WilayahSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            WilayahSeeder::class,
            PenggunaSeeder::class,
            PendudukSeeder::class,
        ]);
    }
}
