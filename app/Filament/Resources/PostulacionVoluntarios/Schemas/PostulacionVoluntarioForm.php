<?php

namespace App\Filament\Resources\PostulacionVoluntarios\Schemas;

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
                    ->label('Email address')
                    ->email()
                    ->required(),
                TextInput::make('telefono')
                    ->tel()
                    ->required()
                    ->numeric(),
                TextInput::make('rol')
                    ->required(),
                TextInput::make('mensaje')
                    ->default(null),
                Toggle::make('activo')
                    ->required(),
            ]);
    }
}
