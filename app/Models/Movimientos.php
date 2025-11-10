<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Productos;

class Movimientos extends Model
{
    protected $fillable =[
        'fk_id_producto',
        'tipo_movimientos',
        'cantidad',
        'dinero_venta',
        'descripcion'
    ];

    public function productos(){
        return $this->belongsTo(Productos::class,'fk_id_producto');
    }
}
