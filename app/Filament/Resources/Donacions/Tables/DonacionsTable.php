<?php

namespace App\Filament\Resources\Donacions\Tables;

use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use Livewire\Component;

class DonacionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nombre')
                    ->searchable(),
                TextColumn::make('monto')
                    ->money('CLP', locale: 'es_CL')
                    ->summarize(
                        Sum::make()
                            ->label('Total aprobado')
                            ->query(fn ($query) => $query->where('estado', 'aprobado'))
                            ->money('CLP', locale: 'es_CL')
                    )
                    ->sortable(),
                IconColumn::make('mensual')
                    ->boolean(),
                TextColumn::make('metodo_pago')
                    ->label('Medio')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'mercadopago' => 'Mercado Pago',
                        'transferencia' => 'Transferencia',
                        'fintoc' => 'Fintoc',
                        default => ucfirst($state),
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'mercadopago' => 'info',
                        'transferencia' => 'warning',
                        default => 'gray',
                    }),
                TextColumn::make('estado')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->color(fn (string $state): string => match ($state) {
                        'aprobado' => 'success',
                        'pendiente' => 'warning',
                        'rechazado' => 'danger',
                        default => 'gray',
                    }),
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
                                'este_anio' => 'Este año ('.now()->year.')',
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
                            'este_anio' => 'Año '.now()->year,
                            'personalizado' => 'Entre '.($data['desde'] ?? '...').' y '.($data['hasta'] ?? '...'),
                        ];

                        return 'Período: '.($etiquetas[$data['rango']] ?? '');
                    }),
                SelectFilter::make('estado')
                    ->options([
                        'pendiente' => 'Pendiente',
                        'aprobado' => 'Aprobada',
                        'rechazado' => 'Rechazada',
                    ]),

                SelectFilter::make('metodo_pago')
                    ->label('Medio de pago')
                    ->options([
                        'mercadopago' => 'Mercado Pago',
                        'transferencia' => 'Transferencia',
                    ]),
            ])
            ->recordActions([
                Action::make('ver_comprobante')
                    ->label('Voucher')
                    ->icon(Heroicon::OutlinedDocumentMagnifyingGlass)
                    ->color('gray')
                    ->modalHeading(fn ($record): string => 'Comprobante - '.$record->nombre.' '.$record->apellidos)
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Cerrar')
                    ->modalWidth('2xl')
                    ->modalContent(function ($record): HtmlString {
                        $url = Storage::disk('public')->url($record->comprobante);
                        $esPdf = str_ends_with(strtolower($record->comprobante), '.pdf');

                        if ($esPdf) {
                            return new HtmlString(
                                "<iframe src='{$url}' style='width: 100%; height: 70vh; border: 1px solid #e5e7eb; border-radius: 0.5rem;'></iframe>"
                            );
                        }

                        return new HtmlString(
                            "<div style='display: flex; justify-content: center;'>
                                    <img src='{$url}' alt='Comprobante de transferencia' style='max-width: 100%; max-height: 70vh; object-fit: contain; border-radius: 0.5rem;' />
                                   </div>"
                        );
                    })
                    ->visible(fn ($record): bool => filled($record->comprobante)),

                Action::make('aprobar')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Confirmar transferencia')
                    ->modalDescription(function ($record): HtmlString {
                        $nombre = e($record->nombre.' '.$record->apellidos);
                        $monto = '$'.number_format($record->monto, 0, ',', '.');

                        return new HtmlString(
                            "¿Confirmas que <strong>{$nombre}</strong> ha hecho un abono por <strong>{$monto}</strong>?"
                        );
                    })
                    ->action(function ($record, Component $livewire): void {
                        $record->update(['estado' => 'aprobado']);
                        $livewire->dispatch('refresh-sidebar');
                    })
                    ->visible(fn ($record): bool => $record->estado === 'pendiente'),

                Action::make('rechazar')
                    ->icon(Heroicon::OutlinedXCircle)
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Rechazar transferencia')
                    ->modalDescription(function ($record): HtmlString {
                        $nombre = e($record->nombre.' '.$record->apellidos);
                        $monto = '$'.number_format($record->monto, 0, ',', '.');

                        return new HtmlString(
                            "¿Confirmas que la transferencia de <strong>{$nombre}</strong> por <strong>{$monto}</strong> no es válida?"
                        );
                    })
                    ->action(function ($record, Component $livewire): void {
                        $record->update(['estado' => 'rechazado']);
                        $livewire->dispatch('refresh-sidebar');
                    })
                    ->visible(fn ($record): bool => $record->estado === 'pendiente'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    //
                ]),
            ]);
    }
}
