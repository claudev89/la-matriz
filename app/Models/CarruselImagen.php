<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarruselImagen extends Model
{
    protected $fillable = [
        'titulo',
        'subtitulo',
        'imagen',
        'boton_texto',
        'boton_url',
        'orden',
        'activo',
    ];
}
