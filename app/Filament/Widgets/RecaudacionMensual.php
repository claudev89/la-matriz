<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Donacions\DonacionResource;
use App\Models\Donacion;
use Carbon\Carbon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class RecaudacionMensual extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make(
                'Recaudación de este mes:',
                number_format(
                    Donacion::where('estado', 'aprobado')
                        ->whereBetween('created_at', [Carbon::now()->startOfMonth()->startOfDay(), Carbon::now()->endOfDay()])
                        ->sum('monto'),
                    0, ',', '.'
                )
            )
                ->url(DonacionResource::getIndexUrl()),
        ];
    }

    protected int|string|array $columnSpan = [
        'default' => 'full',
        'md' => 1,
    ];
}
