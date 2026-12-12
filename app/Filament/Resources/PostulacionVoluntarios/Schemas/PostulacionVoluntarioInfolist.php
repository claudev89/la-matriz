<?php

namespace App\Filament\Resources\PostulacionVoluntarios\Schemas;

use Filament\Actions\Action;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ToggleColumn;
use Illuminate\Database\Eloquent\Model;

class PostulacionVoluntarioInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('nombre')
                    ->formatStateUsing(fn (string $state, Model $record): string => "{$state} {$record->apellidos}"),
                TextEntry::make('email')
                    ->label('Correo'),
                TextEntry::make('telefono')
                    ->prefix('+569 ')
                    ->label('Teléfono'),
                TextEntry::make('rol'),
                TextEntry::make('mensaje')
                    ->placeholder('-'),
                IconEntry::make('activo')
                    ->label('Aprobado/a (clic para cambiar)')
                    ->boolean()
                    ->action(
                        Action::make('toggleActivo')
                            ->action(function (Model $record): void {
                            $record->update(['activo' => ! $record->activo]);

                            Notification::make()
                                ->title($record->activo ? 'Postulante aprobado/a' : 'Postulante no aprobado/a')
                                ->success()
                                ->send();
                        })
                    ),

                TextEntry::make('created_at')
                    ->label('Fecha de postulación')
                    ->since()
                    ->isoDateTimeTooltip('D [de] MMM [de] YYYY, HH:mm')
            ]);
    }
}
