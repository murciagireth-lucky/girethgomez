<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Detalle_Venta;

class Clientes extends Model
{
    protected $table="cliente";
    protected $fillable=[
        'fk_id_users'
    ];
public function user(){
        return $this->belongsTo(User::class,'fk_id_users');
    }  
     public function detalle_venta(){
        return $this->hasMany(Detalle_Venta::class,'fk_id_cliente');
     }
}
