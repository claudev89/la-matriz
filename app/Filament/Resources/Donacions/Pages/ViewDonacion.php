<?php

namespace App\Filament\Resources\Donacions\Pages;

use App\Filament\Resources\Donacions\DonacionResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewDonacion extends ViewRecord
{
    protected static string $resource = DonacionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
