<?php

namespace App\Filament\Resources\Configuracions\Pages;

use App\Filament\Resources\Configuracions\ConfiguracionResource;
use App\Filament\Resources\Configuracions\Schemas\ConfiguracionForm;
use App\Models\CarruselImagen;
use App\Models\Configuracion;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ManageConfiguracion extends Page
{
    protected static string $resource = ConfiguracionResource::class;

    protected static ?string $title = 'Configuración';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            ...Configuracion::query()
                ->whereIn('key', ConfiguracionForm::CLAVES)
                ->pluck('value', 'key')
                ->all(),
            'imagenes' => CarruselImagen::query()
                ->orderBy('orden')
                ->orderBy('id')
                ->get(['id', 'titulo', 'subtitulo', 'imagen', 'boton_texto', 'boton_url', 'activo'])
                ->toArray(),
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return ConfiguracionForm::configure($schema)->statePath('data');
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([
                        Action::make('save')
                            ->label('Guardar cambios')
                            ->submit('save')
                            ->keyBindings(['mod+s']),
                    ]),
                ]),
        ]);
    }

    public function save(): void
    {
        $data = $this->form->getState();

        DB::transaction(function () use ($data): void {
            foreach (ConfiguracionForm::CLAVES as $clave) {
                // La columna `value` no admite null.
                Configuracion::updateOrCreate(['key' => $clave], ['value' => (string) ($data[$clave] ?? '')]);
            }

            $this->guardarSlider(array_values($data['imagenes'] ?? []));
        });

        if (filled($data['password'] ?? null)) {
            $this->cambiarPassword($data['password']);
        }

        Notification::make()
            ->title('Configuración guardada')
            ->success()
            ->send();

        // Recarga el formulario para tomar los ids de las imágenes nuevas y limpiar las contraseñas.
        $this->mount();
    }

    private function guardarSlider(array $imagenes): void
    {
        CarruselImagen::query()->whereNotIn('id', array_filter(array_column($imagenes, 'id')))->delete();

        // `orden` es único: primero se apartan las filas existentes para poder reordenarlas.
        CarruselImagen::query()->get()->values()
            ->each(fn (CarruselImagen $imagen, int $i) => $imagen->update(['orden' => 60000 + $i]));

        foreach ($imagenes as $orden => $datos) {
            CarruselImagen::findOrNew($datos['id'] ?? null)
                ->fill([...$datos, 'orden' => $orden])
                ->save();
        }
    }

    private function cambiarPassword(string $password): void
    {
        $hash = Hash::make($password);

        Filament::auth()->user()->update(['password' => $hash]);

        // Evita que AuthenticateSession cierre la sesión actual.
        if (request()->hasSession()) {
            request()->session()->put(['password_hash_'.Filament::getAuthGuard() => $hash]);
        }
    }
}
