<?php

namespace App\Filament\Resources\Donacions\Pages;

use App\Filament\Resources\Donacions\DonacionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDonacions extends ListRecords
{
    protected static string $resource = DonacionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            \App\Filament\Resources\Donacions\Widgets\DonacionesChart::class,
        ];
    }
}
