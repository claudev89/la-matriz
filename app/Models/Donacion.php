<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donacion extends Model
{
    protected $fillable = ['email', 'nombre', 'rut', 'monto', 'mensual'];
}
