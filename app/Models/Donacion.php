<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donacion extends Model
{
    use HasFactory;

    protected $fillable = ['email', 'nombre', 'rut', 'monto', 'mensual', 'metodo_pago', 'estado', 'comprobante'];
}
