<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vendedores extends Model
{
    protected $table="vendedor";
    protected $fillable=[
        'fk_id_user',
        'direccion_local',
        'nombre_local'
    ];
    public function user(){
        return $this->belongsTo(User::class,'fk_id_user');
    }
    public function productos(){
        return $this->hasMany(Productos::class,'fk_id_vendedor');
    }
}
