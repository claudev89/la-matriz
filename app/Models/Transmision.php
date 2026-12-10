<?php

namespace App\Models;

use Embed\Embed;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Throwable;

class Transmision extends Model
{
    protected $table = 'transmisiones';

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
            if ($transmision->isDirty('url') && filled($transmision->url)) {
                try {
                    $embed = new Embed();
                    $info = $embed->get($transmision->url);

                    $transmision->embed_html = $info->code?->html;
                    $transmision->plataforma = $info->providerName;

                    if (blank($transmision->titulo) && filled($info->title)) {
                        $transmision->titulo = $info->title;
                    }

                    if (blank($transmision->descripcion) && filled($info->description)) {
                        $transmision->descripcion = $info->description;
                    }

                    if (blank($transmision->imagen_url) && $info->image !== null) {
                        $transmision->imagen_url = (string) $info->image;
                    }
                } catch (Throwable $e) {
                    $transmision->embed_html = null;
                }
            }

            if ($transmision->exists && ! $transmision->isDirty('titulo') && filled($transmision->slug)) {
                return;
            }

            $baseSlug = Str::slug($transmision->titulo ?: 'transmision');
            $slug = $baseSlug;
            $counter = 1;

            while (
            static::where('slug', $slug)
                ->when($transmision->exists, fn ($query) => $query->whereKeyNot($transmision->getKey()))
                ->exists()
            ) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }

            $transmision->slug = $slug;
        });
    }
}
