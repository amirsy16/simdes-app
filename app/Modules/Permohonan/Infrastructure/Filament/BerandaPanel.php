<?php

namespace App\Modules\Permohonan\Infrastructure\Filament;

use BackedEnum;
use Filament\Pages\Page;
use UnitEnum;

class BerandaPanel extends Page
{
    protected static ?string $navigationLabel = 'Beranda';

    protected static ?string $title = 'Beranda';

    protected static string|UnitEnum|null $navigationGroup = null;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-home';

    protected string $view = 'filament.permohonan.beranda';
}
