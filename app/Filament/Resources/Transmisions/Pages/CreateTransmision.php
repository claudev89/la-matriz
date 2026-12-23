<?php

namespace App\Filament\Resources\Transmisions\Pages;

use App\Filament\Resources\Transmisions\TransmisionResource;
use App\Filament\Traits\RedireccionarAlIndice;
use Filament\Resources\Pages\CreateRecord;

class CreateTransmision extends CreateRecord
{
    use RedireccionarAlIndice;

    protected static string $resource = TransmisionResource::class;
}
