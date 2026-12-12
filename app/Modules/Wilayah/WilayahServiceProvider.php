<?php

namespace App\Modules\Wilayah;

use Illuminate\Support\ServiceProvider;

class WilayahServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/Infrastructure/Database/Migrations');
    }
}
