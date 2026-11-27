<?php

namespace App\Filament\Resources\PostulacionVoluntarios\Pages;

use App\Filament\Resources\PostulacionVoluntarios\PostulacionVoluntarioResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewPostulacionVoluntario extends ViewRecord
{
    protected static string $resource = PostulacionVoluntarioResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
