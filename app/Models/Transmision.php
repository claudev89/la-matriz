<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transmision extends Model
{
    protected $fillable = [
        'titulo',
        'slug',
        'descripcion',
        'url',
        'plataforma',
        'imagen_url',
        'embed_html',
        'fecha'
    ];
}
