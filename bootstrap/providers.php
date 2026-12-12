<?php

use App\Modules\Pengguna\PenggunaServiceProvider;
use App\Modules\Wilayah\WilayahServiceProvider;
use App\Providers\AppServiceProvider;
use App\Providers\Filament\PanelPetugasProvider;

return [
    AppServiceProvider::class,
    PenggunaServiceProvider::class,
    WilayahServiceProvider::class,
    PanelPetugasProvider::class,
];
