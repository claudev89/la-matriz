<?php

namespace App\Filament\Resources\Donacions;

use App\Filament\Resources\Donacions\Pages\CreateDonacion;
use App\Filament\Resources\Donacions\Pages\EditDonacion;
use App\Filament\Resources\Donacions\Pages\ListDonacions;
use App\Filament\Resources\Donacions\Pages\ViewDonacion;
use App\Filament\Resources\Donacions\Schemas\DonacionForm;
use App\Filament\Resources\Donacions\Schemas\DonacionInfolist;
use App\Filament\Resources\Donacions\Tables\DonacionsTable;
use App\Filament\Resources\Donacions\Widgets\DonacionesChart;
use App\Models\Donacion;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class DonacionResource extends Resource
{
    protected static ?string $model = Donacion::class;

    protected static string|UnitEnum|null $navigationGroup = 'Comunidad y Aportes';

    protected static ?string $modelLabel = 'Donación';

    protected static ?string $pluralModelLabel = 'donaciones';

    protected static ?int $navigationSort = 30;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;

    protected static ?string $recordTitleAttribute = 'monto, created_at';

    public static function form(Schema $schema): Schema
    {
        return DonacionForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return DonacionInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DonacionsTable::configure($table);
    }

    public static function getWidgets(): array
    {
        return [
            DonacionesChart::class,
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function getNavigationBadge(): ?string
    {
        $pendientes = static::getModel()::where('estado', 'pendiente')->count();

        return $pendientes > 0 ? (string) $pendientes : null;
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDonacions::route('/'),
            'create' => CreateDonacion::route('/create'),
            'view' => ViewDonacion::route('/{record}'),
            'edit' => EditDonacion::route('/{record}/edit'),
        ];
    }
}
