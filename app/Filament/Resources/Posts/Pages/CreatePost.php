<?php

namespace App\Filament\Resources\Posts\Pages;

use App\Filament\Resources\Posts\PostResource;
use App\Filament\Traits\RedireccionarAlIndice;
use Filament\Resources\Pages\CreateRecord;

class CreatePost extends CreateRecord
{
    use RedireccionarAlIndice;

    protected static string $resource = PostResource::class;
}
