<?php

namespace App\Filament\Resources\Posts\Schemas;

use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('titulo')
                    ->required()
                    ->maxLength(255),
                Radio::make('tipo')
                    ->options(['noticia' => 'Noticia', 'blog' => 'Blog'])
                    ->inline()
                    ->required(),
                RichEditor::make('contenido')
                    ->required()
                    ->resizableImages()
                    ->toolbarButtons([
                        ['bold', 'italic', 'underline', 'strike', 'link'],
                        ['h2', 'h3'],
                        ['alignStart', 'alignCenter', 'alignEnd'],
                        ['blockquote', 'bulletList', 'orderedList'],
                        ['table', 'attachFiles',], // Poner ícono de imagen
                        ['undo', 'redo'],
                    ])
                    ->fileAttachmentsAcceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif',])
                    ->fileAttachmentsMaxSize(1024*50)
                    ->fileAttachmentsDisk('public')
                    ->fileAttachmentsDirectory('posts/imagenes')
                    ->saveUploadedFileAttachmentUsing(function (TemporaryUploadedFile $file): string {
                        $realPath = $file->getRealPath();
                        $mime = $file->getMimeType();
                        $source = match ($mime) {
                            'image/jpeg', 'image/jpg' => imagecreatefromjpeg($realPath),
                            'image/png' => imagecreatefrompng($realPath),
                            'image/webp' => imagecreatefromwebp($realPath),
                            'image/gif' => imagecreatefromgif($realPath),
                            default => throw new \RuntimeException('Formato de imagen no soportado.'),
                        };
                        imagepalettetotruecolor($source);
                        imagealphablending($source, true);
                        imagesavealpha($source, true);
                        $width = imagesx($source);
                        if ($width > 1600) {
                            $source = imagescale($source, 1600);
                        }
                        ob_start();
                        imagewebp($source, null, 80);
                        $webpData = ob_get_clean();
                        imagedestroy($source);
                        $path = 'posts/imagenes/' . Str::ulid() . '.webp';
                        Storage::disk('public')->put($path, $webpData);
                        return $path;
                    })
                    ->columnSpanFull(),
                TextInput::make('imagen')
                    ->required(),
                Toggle::make('activo')
                    ->required(),
            ]);
    }
}
