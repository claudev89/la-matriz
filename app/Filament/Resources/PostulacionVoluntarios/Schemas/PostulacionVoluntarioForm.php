<?php

namespace App\Filament\Resources\PostulacionVoluntarios\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PostulacionVoluntarioForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nombre')
                    ->required(),
                TextInput::make('apellidos')
                    ->required(),
                TextInput::make('email')
                    ->label('Correo')
                    ->email()
                    ->required(),
                TextInput::make('telefono')
                    ->label('Teléfono (+569)')
                    ->tel()
                    ->required()
                    ->numeric(),
                Select::make('rol')
                    ->options(['Artista' => 'Artista', 'Staff' => 'Staff', 'Monitor' => 'Monitor', 'Partner' => 'Partner'])
                    ->required(),
                TextInput::make('mensaje')
                    ->default(null),
                Toggle::make('activo')
                    ->required(),
            ]);
    }
}
