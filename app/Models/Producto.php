<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['codigo', 'nombre', 'categoria', 'precio_alquiler', 'stock_actual', 'stock_minimo', 'unidad', 'foto', 'descripcion'])]
class Producto extends Model
{
    public function movimientos()
    {
        return $this->hasMany(MovimientoStock::class);
    }
}
