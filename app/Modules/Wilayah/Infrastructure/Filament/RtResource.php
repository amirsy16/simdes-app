<?php

namespace App\Modules\Wilayah\Infrastructure\Filament;

use App\Modules\Wilayah\Infrastructure\Model\Rt;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class RtResource extends Resource
{
    protected static ?string $model = Rt::class;

    protected static ?string $navigationLabel = 'RT';

    protected static ?string $slug = 'rt';

    protected static string|UnitEnum|null $navigationGroup = 'Wilayah';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-home-modern';

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->can('kelola-wilayah');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('rw_id')
                ->label('RW')
                ->relationship('rw', 'nama')
                ->required(),
            TextInput::make('nama')
                ->label('Nama RT')
                ->required()
                ->maxLength(255),
            TextInput::make('nama_ketua')
                ->label('Nama ketua RT')
                ->maxLength(255),
            TextInput::make('nomor_wa_ketua')
                ->label('Nomor WhatsApp ketua RT')
                ->tel()
                ->maxLength(255),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('nama')->label('RT')->searchable(),
            TextColumn::make('rw.nama')->label('RW'),
            TextColumn::make('rw.kelurahan.nama')->label('Kelurahan'),
            TextColumn::make('nama_ketua')->label('Ketua')->placeholder('-'),
            TextColumn::make('nomor_wa_ketua')->label('WhatsApp ketua')->placeholder('-'),
        ])->recordActions([
            EditAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => RtResource\Pages\ListRt::route('/'),
            'create' => RtResource\Pages\CreateRt::route('/buat'),
            'edit' => RtResource\Pages\EditRt::route('/{record}/edit'),
        ];
    }
}
