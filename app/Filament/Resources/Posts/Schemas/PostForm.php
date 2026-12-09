<?php

namespace App\Filament\Resources\Posts\Schemas;

use App\Actions\OptimizarImagenEnWebp;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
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
                        ['table', 'attachFiles'],
                        ['undo', 'redo'],
                    ])
                    ->fileAttachmentsAcceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif'])
                    ->fileAttachmentsMaxSize(8192)
                    ->fileAttachmentsDisk('public')
                    ->fileAttachmentsDirectory('posts/imagenes')
                    ->saveUploadedFileAttachmentUsing(
                        fn (TemporaryUploadedFile $file): string => OptimizarImagenEnWebp::execute(
                            file: $file,
                            directory: 'posts/imagenes',
                            maxWidth: 1600,
                        )
                    )
                    ->columnSpanFull(),
                FileUpload::make('imagen')
                    ->label('Imagen de portada')
                    ->image()
                    ->imageEditor()
                    ->disk('public')
                    ->directory('posts/portadas')
                    ->maxSize(8192)
                    ->saveUploadedFileUsing(
                        fn (TemporaryUploadedFile $file): string => OptimizarImagenEnWebp::execute(
                            file: $file,
                            directory: 'posts/portadas',
                            maxWidth: 1920,
                        )
                    )
                    ->required(),
                Toggle::make('activo')
                    ->label('Publicado')
                    ->default(true)
                    ->required(),
            ]);
    }
}
