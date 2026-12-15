<?php

namespace App\Filament\Resources\Donacions\Tables;

use Carbon\Carbon;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Filament\Tables\Columns\Summarizers\Sum;
use Illuminate\Database\Eloquent\Builder;

class DonacionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nombre')
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Correo')
                    ->searchable(),
                TextColumn::make('rut')
                    ->searchable(),
                TextColumn::make('monto')
                    ->money('CLP', locale: 'es_CL')
                    ->summarize(
                        Sum::make()
                            ->label('Total filtrado')
                            ->money('CLP', locale: 'es_CL')
                    )
                    ->sortable(),
                IconColumn::make('mensual')
                    ->boolean(),
                TextColumn::make('created_at')
                    ->label('Fecha')
                    ->isoDateTimeTooltip('D [de] MMM [de] YYYY, HH:mm')
                    ->since()
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filtersLayout(FiltersLayout::AboveContent)
            ->filtersFormColumns(3)
            ->deferFilters(false)
            ->filters([
                Filter::make('created_at')
                    ->columnSpanFull()
                    ->columns(3)
                    ->label('Período')
                    ->form([
                        Select::make('rango')
                            ->label('Período rápido')
                            ->options([
                                'hoy' => 'Hoy',
                                'ultima_semana' => 'Última semana (7 días)',
                                'este_mes' => 'Este mes',
                                'mes_pasado' => 'Mes pasado',
                                'seis_meses' => 'Últimos 6 meses',
                                'este_anio' => 'Este año (' .  now()->year . ')',
                                'personalizado' => 'Entre dos fechas...',
                            ])
                        ->live(),

                        DatePicker::make('desde')
                            ->visible(fn ($get): bool => $get('rango') === 'personalizado')
                            ->live(),

                        DatePicker::make('hasta')
                            ->visible(fn ($get): bool => $get('rango') === 'personalizado')
                            ->live(),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        $rango = $data['rango'] ?? null;

                        if (! $rango) {
                            return $query;
                        }

                        $ahora = now()->toImmutable();

                        return match ($rango) {
                            'hoy' => $query->whereBetween('created_at', [
                                $ahora->startOfDay(),
                                $ahora->endOfDay(),
                            ]),
                            'ultima_semana' => $query->where('created_at', '>=', $ahora->subDays(7)->startOfDay()),
                            'este_mes' => $query->whereBetween('created_at', [
                                $ahora->startOfMonth(),
                                $ahora->endOfMonth(),
                            ]),
                            'mes_pasado' => $query->whereBetween('created_at', [
                                $ahora->subMonthNoOverflow()->startOfMonth(),
                                $ahora->subMonthNoOverflow()->endOfMonth(),
                            ]),
                            'seis_meses' => $query->where('created_at', '>=', $ahora->subMonths(6)->startOfDay()),
                            'este_anio' => $query->whereYear('created_at', $ahora->year),
                            'personalizado' => $query
                                ->when(
                                    $data['desde'] ?? null,
                                    fn (Builder $q, $date) => $q->where('created_at', '>=', Carbon::parse($date)->startOfDay())
                                )
                                ->when(
                                    $data['hasta'] ?? null,
                                    fn (Builder $q, $date) => $q->where('created_at', '<=', Carbon::parse($date)->endOfDay())
                                ),
                            default => $query,
                        };
                    })
                    ->indicateUsing(function (array $data): ?string {
                        if (! ($data['rango'] ?? null)) {
                            return null;
                        }

                        $etiquetas = [
                            'hoy' => 'Hoy',
                            'ultima_semana' => 'Última semana',
                            'este_mes' => 'Este mes',
                            'mes_pasado' => 'Mes pasado',
                            'seis_meses' => 'Últimos 6 meses',
                            'este_anio' => 'Año ' . now()->year,
                            'personalizado' => 'Entre ' . ($data['desde'] ?? '...') . ' y ' . ($data['hasta'] ?? '...'),
                        ];

                        return 'Período: ' . ($etiquetas[$data['rango']] ?? '');
                    }),
            ])
            ->recordActions([
                //
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    //
                ]),
            ]);
    }
}
