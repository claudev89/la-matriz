<?php

namespace App\Filament\Widgets;

use Filament\Actions\BulkActionGroup;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use App\Models\PostulacionVoluntario;

class UltimasPostulaciones extends TableWidget
{
    protected int | string | array $columnSpan = 'full';
    public function table(Table $table): Table
    {
        return $table
            ->heading('Últimas postulaciones de voluntariado')
            ->query(fn (): Builder => PostulacionVoluntario::query()->where('activo', 0)->orderByDesc('created_at')->limit(5))
            ->columns([
                TextColumn::make('nombre'),
                TextColumn::make('apellidos'),
                TextColumn::make('email')->name('Correo'),
                TextColumn::make('created_at')->name('Fecha de postulación'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                //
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
