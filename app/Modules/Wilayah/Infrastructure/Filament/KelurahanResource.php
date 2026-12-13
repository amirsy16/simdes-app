<?php

namespace App\Modules\Wilayah\Infrastructure\Filament;

use App\Modules\Wilayah\Infrastructure\Model\Kelurahan;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class KelurahanResource extends Resource
{
    protected static ?string $model = Kelurahan::class;

    protected static ?string $navigationLabel = 'Kelurahan';

    protected static ?string $slug = 'kelurahan';

    protected static string|UnitEnum|null $navigationGroup = 'Wilayah';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-map-pin';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->can('kelola-wilayah');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('nama')
                ->label('Nama kelurahan')
                ->required()
                ->maxLength(255),
            TextInput::make('nama_lurah')
                ->label('Nama lurah')
                ->maxLength(255),
            TextInput::make('nomor_wa_lurah')
                ->label('Nomor WhatsApp lurah')
                ->tel()
                ->maxLength(255),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('nama')->label('Kelurahan')->searchable(),
            TextColumn::make('nama_lurah')->label('Lurah')->placeholder('-'),
            TextColumn::make('nomor_wa_lurah')->label('WhatsApp lurah')->placeholder('-'),
        ])->recordActions([
            EditAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => KelurahanResource\Pages\ListKelurahan::route('/'),
            'edit' => KelurahanResource\Pages\EditKelurahan::route('/{record}/edit'),
        ];
    }
}
