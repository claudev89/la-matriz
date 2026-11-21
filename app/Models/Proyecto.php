<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proyecto extends Model
{
    public $timestamps = false;

    protected $fillable = ['nombre', 'posicion'];
}
