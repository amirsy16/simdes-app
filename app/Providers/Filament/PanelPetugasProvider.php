<?php

namespace App\Providers\Filament;

use App\Modules\Pengguna\Application\LihatIdentitasSitus;
use App\Modules\Pengguna\Infrastructure\Filament\MasukPanel;
use App\Modules\Permohonan\Infrastructure\Filament\BerandaPanel;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class PanelPetugasProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('panel')
            ->path('panel')
            ->login(MasukPanel::class)
            // Font dan palet hijau DigiSurat: hijau yang sama dengan tombol
            // sisi warga. font() juga memuat berkas fontnya.
            ->font('Plus Jakarta Sans', url: 'https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap')
            ->colors([
                'primary' => [
                    50 => '#f0fdf4',
                    100 => '#dcfce7',
                    200 => '#bbf7d0',
                    300 => '#86efac',
                    400 => '#4ade80',
                    500 => '#22c55e',
                    600 => '#16a34a',
                    700 => '#15803d',
                    800 => '#166534',
                    900 => '#14532d',
                    950 => '#052e16',
                ],
            ])
            // Nama dan logo diambil dari identitas situs yang diatur admin
            // kecamatan, jadi keduanya dinamis per permintaan.
            ->brandName(fn (): string => app(LihatIdentitasSitus::class)->ambil()->namaSitus)
            ->brandLogo(function (): ?string {
                $lihatIdentitas = app(LihatIdentitasSitus::class);

                return $lihatIdentitas->urlLogo($lihatIdentitas->ambil());
            })
            ->brandLogoHeight('2.5rem')
            // Palet warna, font, dan isi panel ditentukan tema ini.
            ->viteTheme('resources/css/filament/panel/theme.css')
            ->discoverResources(in: app_path('Modules'), for: 'App\Modules')
            ->discoverPages(in: app_path('Modules'), for: 'App\Modules')
            ->pages([
                BerandaPanel::class,
            ])
            ->discoverWidgets(in: app_path('Modules'), for: 'App\Modules')
            ->middleware([
                DisableBladeIconComponents::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                AuthenticateSession::class,
                SubstituteBindings::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
