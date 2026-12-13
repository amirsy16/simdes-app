<?php

namespace App\Modules\Wilayah\Infrastructure\Filament;

use App\Modules\Wilayah\Application\KelolaTautanPersetujuan;
use App\Modules\Wilayah\Domain\Tahap;
use Closure;
use Filament\Actions\Action;
use Filament\Notifications\Notification;

/**
 * Aksi panel untuk tautan pribadi seorang penyetuju. Token hanya tampil
 * sekali, pada notifikasi saat dibuat atau diganti.
 */
final class AksiTautanPersetujuan
{
    public static function kelola(Tahap $tahap, Closure $wilayahId): array
    {
        $kelola = fn (): KelolaTautanPersetujuan => app(KelolaTautanPersetujuan::class);

        return [
            Action::make('tautan')
                ->label(fn (): string => $kelola()->punyaTautan($tahap, $wilayahId())
                    ? 'Ganti tautan persetujuan'
                    : 'Buat tautan persetujuan')
                ->icon('heroicon-o-link')
                ->requiresConfirmation(fn (): bool => $kelola()->punyaTautan($tahap, $wilayahId()))
                ->modalDescription('Tautan lama langsung tidak berlaku. Tautan baru hanya ditampilkan sekali; salin sekarang.')
                ->action(function () use ($kelola, $tahap, $wilayahId): void {
                    $token = $kelola()->buat($tahap, $wilayahId());

                    Notification::make()
                        ->title('Tautan persetujuan siap. Salin sekarang; tidak ditampilkan lagi.')
                        ->body(route('persetujuan', $token))
                        ->persistent()
                        ->success()
                        ->send();
                }),
            Action::make('cabut-tautan')
                ->label('Cabut tautan persetujuan')
                ->icon('heroicon-o-link-slash')
                ->color('danger')
                ->visible(fn (): bool => $kelola()->punyaTautan($tahap, $wilayahId()))
                ->requiresConfirmation()
                ->modalDescription('Penyetuju tidak akan bisa membuka tautan lama sampai tautan dibuat lagi.')
                ->action(function () use ($kelola, $tahap, $wilayahId): void {
                    $kelola()->cabut($tahap, $wilayahId());

                    Notification::make()
                        ->title('Tautan persetujuan dicabut.')
                        ->success()
                        ->send();
                }),
        ];
    }
}
