<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['producto_id', 'user_id', 'tipo', 'cantidad', 'motivo'])]
class MovimientoStock extends Model
{
    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }
}
