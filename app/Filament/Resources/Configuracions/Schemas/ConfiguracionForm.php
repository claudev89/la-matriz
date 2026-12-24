<?php

namespace App\Filament\Resources\Configuracions\Schemas;

use App\Actions\OptimizarImagenEnWebp;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Size;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use Illuminate\Validation\Rules\Password;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class ConfiguracionForm
{
    /** Claves que se guardan en la tabla `configuracions`. */
    public const CLAVES = [
        'nombre', 'logo', 'mision', 'vision', 'que_hacemos',
        'email', 'telefono', 'whatsapp', 'direccion', 'instagram', 'facebook', 'youtube',
        'banco', 'tipo_cuenta', 'numero_cuenta', 'titular', 'rut', 'email_transferencia',
    ];

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Configuración')
                    ->persistTabInQueryString()
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('Identidad')
                            ->key('identidad', isInheritable: false)
                            ->icon(Heroicon::OutlinedIdentification)
                            ->columns(2)
                            ->schema([
                                TextInput::make('nombre')
                                    ->label('Nombre de la fundación')
                                    ->maxLength(255),
                                self::imagen('logo', 'identidad', maxWidth: 800)
                                    ->imageEditor(),
                                self::textoEnriquecido('mision', 'Misión'),
                                self::textoEnriquecido('vision', 'Visión'),
                                self::textoEnriquecido('que_hacemos', 'Qué hacemos'),
                            ]),

                        Tab::make('Contacto')
                            ->key('contacto', isInheritable: false)
                            ->icon(Heroicon::OutlinedEnvelope)
                            ->columns(2)
                            ->schema([
                                TextInput::make('email')->prefixIcon(Heroicon::OutlinedEnvelope)->label('Correo electrónico')->email()->maxLength(255),
                                TextInput::make('telefono')->prefixIcon(Heroicon::OutlinedPhone)->label('Teléfono')->tel()->maxLength(30),
                                TextInput::make('whatsapp')->label('WhatsApp')->prefixIcon(self::logoRed('whatsapp'))->tel()->maxLength(30),
                                TextInput::make('direccion')->prefixIcon(Heroicon::OutlinedMapPin)->label('Dirección')->maxLength(255),
                                TextInput::make('instagram')->prefixIcon(self::logoRed('instagram'))->url()->maxLength(255),
                                TextInput::make('facebook')->prefixIcon(self::logoRed('facebook'))->url()->maxLength(255),
                                TextInput::make('youtube')->label('YouTube')->prefixIcon(self::logoRed('youtube'))->url()->maxLength(255),
                            ]),

                        Tab::make('Pagos')
                            ->key('pagos', isInheritable: false)
                            ->icon(Heroicon::OutlinedBanknotes)
                            ->columns(2)
                            ->schema([
                                TextInput::make('banco')->maxLength(100),
                                Select::make('tipo_cuenta')
                                    ->label('Tipo de cuenta')
                                    ->options([
                                        'Cuenta Corriente' => 'Cuenta Corriente',
                                        'Cuenta Vista' => 'Cuenta Vista',
                                        'Cuenta de Ahorro' => 'Cuenta de Ahorro',
                                        'CuentaRUT' => 'CuentaRUT',
                                    ]),
                                TextInput::make('numero_cuenta')->label('Número de cuenta')->maxLength(30),
                                TextInput::make('titular')->maxLength(255),
                                TextInput::make('rut')->label('RUT')->placeholder('76.123.456-7')->maxLength(12),
                                TextInput::make('email_transferencia')
                                    ->label('Correo para comprobantes')
                                    ->email()
                                    ->maxLength(255),
                            ]),

                        Tab::make('Slider')
                            ->key('slider', isInheritable: false)
                            ->label('Carrusel de imágenes')
                            ->icon(Heroicon::OutlinedPhoto)
                            ->schema([
                                Repeater::make('imagenes')
                                    ->label('Imágenes del carrusel')
                                    ->addActionLabel('Agregar imagen')
                                    ->defaultItems(0)
                                    ->reorderable()
                                    ->reorderableWithButtons()
                                    ->collapsed()
                                    ->itemLabel(fn (array $state): HtmlString => self::encabezadoImagen($state))
                                    ->extraItemActions([self::accionActivo()])
                                    ->deleteAction(fn (Action $action) => $action->requiresConfirmation())
                                    ->columns(3)
                                    ->schema([
                                        Hidden::make('id'),
                                        Hidden::make('activo')->default(true),
                                        self::imagen('imagen', 'carrusel', maxWidth: 1920)
                                            ->imagePreviewHeight('120')
                                            ->required(),
                                        Group::make([
                                            TextInput::make('titulo')->label('Título')->maxLength(200),
                                            TextInput::make('subtitulo')->label('Subtítulo')->maxLength(255),
                                            TextInput::make('boton_texto')->label('Texto del botón')->maxLength(255),
                                            TextInput::make('boton_url')
                                                ->label('Enlace del botón')
                                                ->placeholder('https://... o /donar')
                                                ->regex('/^(https?:\/\/|\/|#)/')
                                                ->maxLength(255),
                                        ])->columns(2)->columnSpan(2),
                                    ]),
                            ]),

                        Tab::make('Seguridad')
                            ->key('seguridad', isInheritable: false)
                            ->icon(Heroicon::OutlinedLockClosed)
                            ->schema([
                                Group::make([
                                    TextInput::make('currentPassword')
                                        ->label('Contraseña actual')
                                        ->password()
                                        ->revealable()
                                        ->autocomplete('current-password')
                                        ->required(fn (Get $get): bool => filled($get('password')))
                                        ->currentPassword(guard: Filament::getAuthGuard())
                                        ->dehydrated(false),
                                    TextInput::make('password')
                                        ->label('Nueva contraseña')
                                        ->password()
                                        ->revealable()
                                        ->autocomplete('new-password')
                                        ->rule(Password::default())
                                        ->same('passwordConfirmation'),
                                    TextInput::make('passwordConfirmation')
                                        ->label('Confirmar nueva contraseña')
                                        ->password()
                                        ->revealable()
                                        ->autocomplete('new-password')
                                        ->dehydrated(false),
                                ])->maxWidth(Width::Medium),
                            ]),
                    ]),
            ]);
    }

    /** Miniatura y título, para reconocer cada imagen con el elemento cerrado. */
    private static function encabezadoImagen(array $state): HtmlString
    {
        $ruta = collect($state['imagen'] ?? [])->first();

        $miniatura = is_string($ruta)
            ? '<img src="'.e(Storage::disk('public')->url($ruta)).'" alt="" style="height:2.5rem;width:4rem;object-fit:cover;border-radius:.375rem">'
            : '';

        return new HtmlString(
            '<span style="display:inline-flex;align-items:center;gap:.75rem">'
            .$miniatura.e(($state['titulo'] ?? null) ?: 'Sin título')
            .'</span>'
        );
    }

    private static function accionActivo(): Action
    {
        $activo = fn (array $arguments, Repeater $component): bool => (bool) ($component->getRawState()[$arguments['item'] ?? '']['activo'] ?? false);

        return Action::make('alternarActivo')
            ->label(fn (array $arguments, Repeater $component): string => $activo($arguments, $component) ? 'Activo' : 'Inactivo')
            ->icon(fn (array $arguments, Repeater $component): Heroicon => $activo($arguments, $component) ? Heroicon::Eye : Heroicon::EyeSlash)
            ->color(fn (array $arguments, Repeater $component): string => $activo($arguments, $component) ? 'success' : 'gray')
            ->button()
            ->size(Size::Small)
            ->action(function (array $arguments, Repeater $component): void {
                $items = $component->getRawState();
                $items[$arguments['item']]['activo'] = ! ($items[$arguments['item']]['activo'] ?? false);
                $component->rawState($items);
            });
    }

    private static function imagen(string $nombre, string $directorio, int $maxWidth): FileUpload
    {
        return FileUpload::make($nombre)
            ->image()
            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif'])
            ->disk('public')
            ->visibility('public')
            ->directory($directorio)
            ->maxSize(8192)
            ->saveUploadedFileUsing(
                fn (TemporaryUploadedFile $file): string => OptimizarImagenEnWebp::execute(
                    file: $file,
                    directory: $directorio,
                    maxWidth: $maxWidth,
                )
            );
    }

    private static function textoEnriquecido(string $nombre, string $label): RichEditor
    {
        return RichEditor::make($nombre)
            ->label($label)
            ->resizableImages()
            ->toolbarButtons([
                ['bold', 'italic', 'underline', 'strike', 'link'],
                ['h2', 'h3'],
                ['alignStart', 'alignCenter', 'alignEnd'],
                ['blockquote', 'bulletList', 'orderedList'],
                ['table', 'attachFiles'],
                ['undo', 'redo'],
            ])
            ->fileAttachmentsAcceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif'])
            ->fileAttachmentsMaxSize(8192)
            ->fileAttachmentsDisk('public')
            ->fileAttachmentsDirectory('identidad/imagenes')
            ->fileAttachmentsVisibility('public')
            ->saveUploadedFileAttachmentUsing(
                fn (TemporaryUploadedFile $file): string => OptimizarImagenEnWebp::execute(
                    file: $file,
                    directory: 'identidad/imagenes',
                )
            )
            ->columnSpanFull();
    }

    private static function logoRed(string $red): HtmlString
    {
        $trazo = match ($red) {
            'instagram' => '<g fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/></g><circle cx="17.3" cy="6.7" r="1.3"/>',
            'facebook' => '<path d="M24 12.07C24 5.45 18.63.07 12 .07S0 5.45 0 12.07c0 5.99 4.39 10.96 10.13 11.86v-8.39H7.08v-3.47h3.05V9.43c0-3 1.79-4.67 4.53-4.67 1.31 0 2.69.23 2.69.23v2.96h-1.52c-1.49 0-1.96.92-1.96 1.87v2.25h3.33l-.53 3.47h-2.8v8.39C19.61 23.03 24 18.06 24 12.07z"/>',
            'youtube' => '<path d="M23.5 6.19a3.02 3.02 0 0 0-2.12-2.14C19.5 3.55 12 3.55 12 3.55s-7.5 0-9.38.5A3.02 3.02 0 0 0 .5 6.19C0 8.07 0 12 0 12s0 3.93.5 5.81a3.02 3.02 0 0 0 2.12 2.14c1.88.5 9.38.5 9.38.5s7.5 0 9.38-.5a3.02 3.02 0 0 0 2.12-2.14C24 15.93 24 12 24 12s0-3.93-.5-5.81zM9.55 15.57V8.43L15.82 12l-6.27 3.57z"/>',
            'whatsapp' => '<path fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" d="M3 21l1.65-4.9A9 9 0 1 1 8 19.4L3 21z"/><path d="M8.7 7.8c.3-.5 1.1-.5 1.4 0l.9 2-.8 1c.7 1.4 1.8 2.5 3.2 3.2l1-.8 2 .9c.1 1.3-1 2.3-2.3 2.1-3.2-.5-5.6-2.9-6-6 0-.9.2-1.8.6-2.4z"/>',
        };

        return new HtmlString('<svg class="fi-icon fi-size-md" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">'.$trazo.'</svg>');
    }
}
