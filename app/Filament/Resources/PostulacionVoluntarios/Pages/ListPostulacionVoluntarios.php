<?php

namespace App\Filament\Resources\PostulacionVoluntarios\Pages;

use App\Filament\Resources\PostulacionVoluntarios\PostulacionVoluntarioResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPostulacionVoluntarios extends ListRecords
{
    protected static string $resource = PostulacionVoluntarioResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
