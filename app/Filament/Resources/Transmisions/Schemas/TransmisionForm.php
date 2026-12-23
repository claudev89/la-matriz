<?php

namespace App\Filament\Resources\Transmisions\Schemas;

use App\Actions\ExtraerDatosEmbed;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\HtmlString;

class TransmisionForm
{
    public static function configure(Schema $schema): Schema
    {
        $cargarDesdeUrl = function (?string $state, Set $set, Get $get): void {
            if (blank($state) || ! filter_var($state, FILTER_VALIDATE_URL)) {
                return;
            }

            $datos = ExtraerDatosEmbed::execute($state);

            if (! $datos['ok']) {
                Notification::make()
                    ->title('No se pudieron obtener los datos del enlace')
                    ->body($datos['error'])
                    ->warning()
                    ->send();

                return;
            }

            $set('plataforma', $datos['plataforma']);
            $set('imagen_url', $datos['imagen_url']);
            $set('embed_html', $datos['embed_html']);

            if (blank($get('titulo')) && filled($datos['titulo'])) {
                $set('titulo', $datos['titulo']);
            }

            if (blank($get('descripcion')) && filled($datos['descripcion'])) {
                $set('descripcion', $datos['descripcion']);
            }

            Notification::make()
                ->title('Datos de '.($datos['plataforma'] ?? 'la transmisión').' cargados')
                ->success()
                ->send();
        };

        return $schema
            ->components([
                TextInput::make('url')
                    ->label('Enlace de la tansmisión')
                    ->placeholder('https://www.youtube.com/watch?v=...')
                    ->maxLength(500)
                    ->url()
                    ->live(debounce: 300)
                    ->afterStateUpdated(function (?string $state, Set $set, Get $get) use ($cargarDesdeUrl): void {
                        $set('plataforma', null);
                        $set('imagen_url', null);
                        $set('embed_html', null);

                        $cargarDesdeUrl($state, $set, $get);
                    })
                    ->required()
                    ->suffixAction(
                        Action::make('obtenerDatos')
                            ->label('Cargar datos')
                            ->icon(Heroicon::OutlinedArrowPath)
                            ->action(fn (?string $state, Set $set, Get $get) => $cargarDesdeUrl($state, $set, $get))
                    ),

                TextInput::make('titulo')
                    ->label('Título')
                    ->maxLength(255),

                Text::make(function (Get $get): HtmlString {
                    $imagen = $get('imagen_url');
                    $plataforma = $get('plataforma');

                    if (blank($imagen)) {
                        return new HtmlString('
                        <div class="flex h-56 w-full max-w-md flex-col items-center justify-center rounded-lg border-2 border-dashed border-gray-300 bg-gray-50/50 text-gray-400 dark:border-gray-700 dark:bg-gray-900/50 dark:text-gray-500">
                            <svg class="mb-2 h-10 w-10 opacity-60" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m15.75 10.5 4.72-4.72a.75.75 0 0 1 1.28.53v11.38a.75.75 0 0 1-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 0 0 2.25-2.25v-9a2.25 2.25 0 0 0-2.25-2.25h-9A2.25 2.25 0 0 0 2.25 7.5v9a2.25 2.25 0 0 0 2.25 2.25Z" />
                            </svg>
                            <span class="text-sm font-medium">Vista previa de la transmisión</span>
                            <span class="text-xs opacity-75">Ingresa una URL arriba para cargar la portada</span>
                        </div>
                        ');
                    }

                    $badge = filled($plataforma)
                        ? '<span class="absolute top-2.5 left-2.5 rounded-md bg-gray-900/85 px-2.5 py-1 text-xs font-semibold text-white shadow-sm backdrop-blur-xs">'.e($plataforma).'</span>'
                        : '';

                    return new HtmlString('
                    <div class="relative h-56 w-full max-w-md overflow-hidden rounded-lg border border-gray-300 dark:border-gray-700">
                        '.$badge.'
                        <img src="'.e($imagen).'" alt="Portada" class="h-full w-full object-cover" />
                    </div>
                    ');
                }),

                Textarea::make('descripcion')
                    ->rows(8)
                    ->label('Descripción'),

                DatePicker::make('fecha')
                    ->default(now())
                    ->required(),

                Hidden::make('plataforma'),
                Hidden::make('imagen_url'),
                Hidden::make('embed_html'),
            ]);
    }
}
