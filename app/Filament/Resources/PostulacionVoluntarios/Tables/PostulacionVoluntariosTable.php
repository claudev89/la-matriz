<?php

namespace App\Filament\Resources\PostulacionVoluntarios\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Filament\Notifications\Notification;
use Livewire\Component;

class PostulacionVoluntariosTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nombre')
                    ->formatStateUsing(fn (string $state, Model $record): string => "{$state} {$record->apellidos}")
                    ->searchable(['nombre', 'apellidos']),
                TextColumn::make('email')
                    ->label('Correo')
                    ->searchable(),
                TextColumn::make('telefono')
                    ->prefix('+569 ')
                    ->label('Teléfono'),
                TextColumn::make('rol'),
                ToggleColumn::make('activo')
                    ->afterStateUpdated(function (Component $livewire): void {
                        $livewire->dispatch('refresh-sidebar');
                    })
                    ->sortable(),
                TextColumn::make('mensaje')
                    ->limit(20),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
