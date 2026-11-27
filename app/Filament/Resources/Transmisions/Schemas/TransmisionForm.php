<?php

namespace App\Filament\Resources\Transmisions\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class TransmisionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('titulo')
                    ->required(),
                TextInput::make('slug')
                    ->required(),
                TextInput::make('descripcion')
                    ->required(),
                TextInput::make('url')
                    ->url()
                    ->required(),
                TextInput::make('plataforma')
                    ->required(),
                Textarea::make('imagen_url')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('embed_html')
                    ->required()
                    ->columnSpanFull(),
                DatePicker::make('fecha')
                    ->required(),
            ]);
    }
}
