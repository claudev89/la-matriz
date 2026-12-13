<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\PostulacionVoluntarios\PostulacionVoluntarioResource;
use Carbon\Carbon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\PostulacionVoluntario;
use App\Models\Donacion;
use App\Models\Post;

class PostulacionesVoluntariadoPendientes extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Postulaciones de voluntarios pendientes:', PostulacionVoluntario::where('activo', 0)->count())
            ->url(PostulacionVoluntarioResource::getIndexUrl()),
        ];
    }

    protected int | string | array $columnSpan = [
        'default' => 'full',
        'md' => 1,
    ];
}
