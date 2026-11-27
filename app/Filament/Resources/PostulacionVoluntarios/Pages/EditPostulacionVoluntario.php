<?php

namespace App\Filament\Resources\PostulacionVoluntarios\Pages;

use App\Filament\Resources\PostulacionVoluntarios\PostulacionVoluntarioResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditPostulacionVoluntario extends EditRecord
{
    protected static string $resource = PostulacionVoluntarioResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
