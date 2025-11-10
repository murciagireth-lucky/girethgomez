<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Venta;

class Detalle_Venta extends Model
{
    protected $table = "detalle_venta";
    protected $fillable = [
    'fk_id_cliente',
    'fk_id_producto',
    'cantidad',
    'subtotal'
    ];
    public function clientes(){
        return $this->belongsTo(Clientes::class,'fk_id_cliente');
    }
    public function productos(){
        return $this->belongsTo(Productos::class,'fk_id_producto');
    }

    public function ventas(){
        return $this->hasMany(Venta::class,'fk_detalle_venta');
    }
}
