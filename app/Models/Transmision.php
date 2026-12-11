<?php

namespace App\Models;

use App\Actions\ExtraerDatosEmbed;
use Embed\Embed;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Throwable;

class Transmision extends Model
{
    protected $table = 'transmisions';

    protected $fillable = [
        'titulo',
        'slug',
        'descripcion',
        'url',
        'plataforma',
        'imagen_url',
        'embed_html',
        'fecha',
    ];

    protected function casts(): array
    {
        return [
            'fecha' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Transmision $transmision): void {
            if ($transmision->isDirty('url') && filled($transmision->url && blank($transmision->embed_html))) {
                $datos = ExtraerDatosEmbed::execute($transmision->url);

                if ($datos['ok']) {
                    $transmision->embed_html = $datos['embed_html'];
                    $transmision->plataforma ??= $datos['plataforma'];
                    $transmision->imagen_url ??= $datos['imagen_url'];
                    $transmision->titulo ??= $datos['titulo'];
                    $transmision->descripcion ??= $datos['descripcion'];
                }
            }

            if ($transmision->exists && !$transmision->isDirty('titulo') && filled($transmision->slug)) {
                return;
            }

            $baseSlug = Str::slug($transmision->titulo ?: 'transmision');
            $slug = $baseSlug;
            $counter = 1;

            while (
            static::where('slug', $slug)
                ->when($transmision->exists, fn($query) => $query->whereKeyNot($transmision->getKey()))
                ->exists()
            ) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }

            $transmision->slug = $slug;
        });
    }
}
