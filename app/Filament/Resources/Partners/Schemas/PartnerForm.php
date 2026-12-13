<?php

namespace App\Filament\Resources\Partners\Schemas;

use App\Actions\OptimizarImagenEnWebp;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class PartnerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nombre')
                    ->maxLength(128)
                    ->required(),
                FileUpload::make('logo')
                    ->image()
                    ->imageEditor()
                    ->disk('public')
                    ->directory('partners/logos')
                    ->maxSize(8192)
                    ->saveUploadedFileUsing(
                        fn (TemporaryUploadedFile $file): string => OptimizarImagenEnWebp::execute(
                            file: $file,
                            directory: 'partners/logo',
                            maxWidth: 1920,
                        )
                    )
                    ->required(),
                TextInput::make('website_url')
                    ->url()
                    ->default(null),
                Toggle::make('activo')
                    ->default(true)
            ]);
    }
}
