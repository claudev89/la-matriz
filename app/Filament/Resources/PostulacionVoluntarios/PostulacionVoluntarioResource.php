<?php

namespace App\Filament\Resources\PostulacionVoluntarios;

use App\Filament\Resources\PostulacionVoluntarios\Pages\CreatePostulacionVoluntario;
use App\Filament\Resources\PostulacionVoluntarios\Pages\EditPostulacionVoluntario;
use App\Filament\Resources\PostulacionVoluntarios\Pages\ListPostulacionVoluntarios;
use App\Filament\Resources\PostulacionVoluntarios\Pages\ViewPostulacionVoluntario;
use App\Filament\Resources\PostulacionVoluntarios\Schemas\PostulacionVoluntarioForm;
use App\Filament\Resources\PostulacionVoluntarios\Schemas\PostulacionVoluntarioInfolist;
use App\Filament\Resources\PostulacionVoluntarios\Tables\PostulacionVoluntariosTable;
use App\Models\PostulacionVoluntario;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class PostulacionVoluntarioResource extends Resource
{
    protected static ?string $model = PostulacionVoluntario::class;

    protected static string | UnitEnum | null $navigationGroup ="Comunidad y Aportes";
    protected static ?int $navigationSort = 10;


    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static ?string $recordTitleAttribute = 'nombre, apellido';
    protected static ?string $modelLabel = "Postulación";
    protected static ?string $pluralModelLabel = "postulaciones";

    public static function form(Schema $schema): Schema
    {
        return PostulacionVoluntarioForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PostulacionVoluntarioInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PostulacionVoluntariosTable::configure($table);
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
        $count = static::getModel()::where('activo', 0)->count();

        return $count > 0 ? (string) $count : null;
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
            'index' => ListPostulacionVoluntarios::route('/'),
            'create' => CreatePostulacionVoluntario::route('/create'),
            'view' => ViewPostulacionVoluntario::route('/{record}'),
            'edit' => EditPostulacionVoluntario::route('/{record}/edit'),
        ];
    }
}
