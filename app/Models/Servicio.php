<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['nombre', 'descripcion', 'precio', 'duracion_estimada', 'estado', 'user_id'])]
class Servicio extends Model
{
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
