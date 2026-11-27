<?php

namespace App\Filament\Resources\PostulacionVoluntarios\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class PostulacionVoluntarioInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('nombre'),
                TextEntry::make('apellidos'),
                TextEntry::make('email')
                    ->label('Email address'),
                TextEntry::make('telefono')
                    ->numeric(),
                TextEntry::make('rol'),
                TextEntry::make('mensaje')
                    ->placeholder('-'),
                IconEntry::make('activo')
                    ->boolean(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
