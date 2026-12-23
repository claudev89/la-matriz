<?php

namespace App\Filament\Resources\Partners\Pages;

use App\Filament\Resources\Partners\PartnerResource;
use App\Filament\Traits\RedireccionarAlIndice;
use Filament\Resources\Pages\CreateRecord;

class CreatePartner extends CreateRecord
{
    use RedireccionarAlIndice;

    protected static string $resource = PartnerResource::class;
}
