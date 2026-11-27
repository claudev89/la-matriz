<?php

namespace App\Filament\Resources\Transmisions\Pages;

use App\Filament\Resources\Transmisions\TransmisionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTransmision extends EditRecord
{
    protected static string $resource = TransmisionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
