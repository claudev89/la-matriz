<?php

namespace App\Filament\Resources\Transmisions\Pages;

use App\Filament\Resources\Transmisions\TransmisionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTransmisions extends ListRecords
{
    protected static string $resource = TransmisionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
