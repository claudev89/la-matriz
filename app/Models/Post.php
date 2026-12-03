<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Post extends Model
{
    protected $fillable = [
        'titulo',
        'slug',
        'tipo',
        'contenido',
        'imagen',
        'activo'
    ];

    protected static function booted():void
    {
        static::saving(function (self $model) {
            if ($model->exists && ! $model->isDirty('titulo') && filled($model->slug)) {
                return;
            }

            $baseSlug = Str::slug($model->titulo);
            $slug = $baseSlug;
            $counter = 1;

            while (
                static::where('slug', $slug)
                    ->when($model->exists, fn ($query) => $query->whereKeyNot($model->getKey()))
                    ->exists()
            ) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }

            $model->slug = $slug;
        });
    }
}
