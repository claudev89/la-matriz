<?php

namespace App\Filament\Resources\Donacions\Pages;

use App\Filament\Resources\Donacions\DonacionResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditDonacion extends EditRecord
{
    protected static string $resource = DonacionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
