<?php

namespace App\Filament\Traits;

trait RedireccionarAlIndice
{
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
