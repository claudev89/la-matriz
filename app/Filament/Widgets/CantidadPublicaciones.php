<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Posts\PostResource;
use App\Models\Post;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CantidadPublicaciones extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Cantidad de publicaciones:', Post::count())
                ->url(PostResource::getIndexUrl()),
        ];
    }

    protected int | string | array $columnSpan = [
        'default' => 'full',
        'md' => 1,
    ];
}
