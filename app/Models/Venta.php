<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    protected $table = "ventas";
    protected $fillable = [
        'fk_detalle_venta',
        'Metodo_Pago',
        'total'
    ];

    public function detalle_venta(){
        return $this->belongsTo(Detalle_Venta::class,'fk_detalle_venta');
    }
}
