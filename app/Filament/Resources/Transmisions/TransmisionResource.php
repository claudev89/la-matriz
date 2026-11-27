<?php

namespace App\Filament\Resources\Transmisions;

use App\Filament\Resources\Transmisions\Pages\CreateTransmision;
use App\Filament\Resources\Transmisions\Pages\EditTransmision;
use App\Filament\Resources\Transmisions\Pages\ListTransmisions;
use App\Filament\Resources\Transmisions\Schemas\TransmisionForm;
use App\Filament\Resources\Transmisions\Tables\TransmisionsTable;
use App\Models\Transmision;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class TransmisionResource extends Resource
{

    protected static ?string $model = Transmision::class;
    protected static string | UnitEnum | null $navigationGroup ="Contenido";
    protected static ?string $modelLabel = 'Transmisión';
    protected static ?string $pluralModelLabel = 'transmisiones';


    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSignal;

    protected static ?string $recordTitleAttribute = 'titulo';

    public static function form(Schema $schema): Schema
    {
        return TransmisionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TransmisionsTable::configure($table);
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
            'index' => ListTransmisions::route('/'),
            'create' => CreateTransmision::route('/create'),
            'edit' => EditTransmision::route('/{record}/edit'),
        ];
    }
}
