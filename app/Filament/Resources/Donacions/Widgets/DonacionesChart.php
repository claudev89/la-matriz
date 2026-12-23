<?php

namespace App\Filament\Resources\Donacions\Widgets;

use App\Models\Donacion;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class DonacionesChart extends ChartWidget
{
    protected ?string $heading = 'Donaciones últimos 6 meses';

    protected ?string $maxHeight = '200px';

    protected int|string|array $columnSpan = [
        'default' => 'full',
        'md' => 'full',
        'lg' => 'full',
        'xl' => 'full',
    ];

    protected function getData(): array
    {
        $incio = Carbon::now()->subMonths(5)->startOfMonth();

        $totalesPorMes = Donacion::query()
            ->select(
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as mes"),
                DB::raw('SUM(monto) as total')
            )
            ->where('estado', 'aprobado')
            ->where('created_at', '>=', $incio)
            ->groupBy('mes')
            ->pluck('total', 'mes');

        $labels = [];
        $data = [];

        for ($i = 5; $i >= 0; $i--) {
            $fecha = Carbon::now()->subMonths($i);
            $clave = $fecha->format('Y-m');

            $labels[] = ucfirst($fecha->locale('es')->translatedFormat('M-Y'));
            $data[] = (int) ($totalesPorMes[$clave] ?? 0);
        }

        return [
            'datasets' => [
                [
                    'label' => 'Monto recaudado ($)',
                    'data' => $data,
                    'backgroundColor' => 'rgba(16, 185, 129, 0.2)',
                    'borderColor' => '#10b981',
                    'borderWidth' => 2,
                    'fill' => true,
                ],
            ],
            'labels' => $labels,
        ];

    }

    protected function getType(): string
    {
        return 'line';
    }
}
