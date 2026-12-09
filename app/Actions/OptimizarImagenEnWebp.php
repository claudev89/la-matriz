<?php

namespace App\Actions;

use GdImage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use RuntimeException;

class OptimizarImagenEnWebp
{
    public static function execute(
        TemporaryUploadedFile $file,
        string $directory,
        string $disk = 'public',
        int $maxWidth = 1600,
        int $quality = 80,
    ): string {
        $realPath = $file->getRealPath();
        $mime = $file->getMimeType();

        $source = match ($mime) {
            'image/jpeg', 'image/jpg' => imagecreatefromjpeg($realPath),
            'image/png' => imagecreatefrompng($realPath),
            'image/webp' => imagecreatefromwebp($realPath),
            'image/gif' => imagecreatefromgif($realPath),
            default => throw new RuntimeException('Formato de imagen no soportado.'),
        };

        if (! $source instanceof GdImage) {
            throw new RuntimeException('No se pudo procesar la imagen subida.');
        }

        imagepalettetotruecolor($source);
        imagealphablending($source, true);
        imagesavealpha($source, true);

        if (imagesx($source) > $maxWidth) {
            $scaled = imagescale($source, $maxWidth);
            if (! $scaled instanceof GdImage) {
                throw new RuntimeException('Error al redimensionar la imagen.');
            }
            $source = $scaled;
        }

        ob_start();
        imagewebp($source, null, $quality);
        $webpData = ob_get_clean();

        if ($webpData === false) {
            throw new RuntimeException('Error al codificar la imagen a WebP.');
        }

        $path = trim($directory, '/'). '/' . Str::ulid() . '.webp';
        Storage::disk($disk)->put($path, $webpData);

        return $path;
    }
}
