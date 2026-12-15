<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\PostulacionVoluntarios\PostulacionVoluntarioResource;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\View\TablesRenderHook;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use App\Models\PostulacionVoluntario;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;

class UltimasPostulaciones extends TableWidget
{
    protected int | string | array $columnSpan = [
        'default' => 'full',
        'sm' => 'full',
        'md' => 'full',
        'lg' => 'full',
        'xl' => 'full',
        '2xl' => 'full',
    ];
    public function table(Table $table): Table
    {
        return $table
            ->heading('Últimas postulaciones de voluntariado')
            ->query(fn (): Builder => PostulacionVoluntario::query()->where('activo', 0)->orderByDesc('created_at')->limit(5))
            ->columns([
                TextColumn::make('nombre')
                    ->formatStateUsing(fn (string $state, Model $record): string => "{$state} {$record->apellidos}"),
                TextColumn::make('rol'),
                TextColumn::make('email')->label('Correo'),
                TextColumn::make('created_at')->label('Fecha de postulación')
                    ->since()
                    ->isoDateTimeTooltip('D [de] MMM [de] YYYY, HH:mm'),
            ])
            ->paginated(false)
            ->headerActions([
                Action::make('verTodos')
                    ->url(PostulacionVoluntarioResource::getIndexUrl())
                    ->icon('heroicon-m-arrow-right')
                    ->iconPosition('after')
                    ->link()->color('secondary')
            ]);
    }
}
