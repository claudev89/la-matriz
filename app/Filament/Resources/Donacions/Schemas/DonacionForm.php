<?php

namespace App\Filament\Resources\Donacions\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class DonacionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                TextInput::make('nombre')
                    ->required(),
                TextInput::make('rut')
                    ->required(),
                TextInput::make('monto')
                    ->required()
                    ->numeric(),
                Toggle::make('mensual')
                    ->required(),
            ]);
    }
}
