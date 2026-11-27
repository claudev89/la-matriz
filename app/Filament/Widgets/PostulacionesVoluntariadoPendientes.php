<?php

namespace App\Filament\Widgets;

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
            Stat::make('Postulaciones de voluntarios pendientes:', PostulacionVoluntario::where('activo', 0)->count()),
            Stat::make(
                'Recaudación de este mes:',
                number_format(
                    Donacion::whereBetween(
                        'created_at', [Carbon::now()->startOfMonth()->startOfDay(), Carbon::now()->endOfDay()])->sum('monto'),
                    0, ',', '.'
                )
            ),
            Stat::make('Cantidad de publicaciones:', Post::count()),
        ];
    }
}
