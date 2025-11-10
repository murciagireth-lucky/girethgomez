<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use app\Models\Detalle_Venta;
use app\Models\movimientos;

class Productos extends Model
{
    protected $table = "productos";
    protected $fillable=[
        'fk_id_vendedor',
        'estado',
        'fk_id_tipo_producto',
        'nombre_producto',
        'descripcion',
        'imagen',
        'stock',
        'precio'
    ];
    public function vendedores(){
        return $this->belongsTo(Vendedores::class,'fk_id_vendedor');
    }
    public function tipo_producto(){
        return $this->belongsTo(Tipo_Producto::class,'fk_id_tipo_producto');
    }
    public function detalle_venta(){
        return $this->hasMany(Detalle_Venta::class,'fk_id_producto');
    }

    public function movimientos(){
        return $this->hasMany(Movimientos::class,'fk_id_producto');
    }
}
