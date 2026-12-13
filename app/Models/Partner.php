<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    protected $guarded = ['id'];

    protected static function booted(): void
    {
        static::creating(function (self $model): void {
            if (blank($model->orden) || $model->orden ===0) {
                $model->orden = (static::max('orden') ?? 0) + 1;
            }
        });
    }
}
