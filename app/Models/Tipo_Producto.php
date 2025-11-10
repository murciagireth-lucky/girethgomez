<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tipo_Producto extends Model
{
    protected $table = 'tipo_producto';
    protected $fillable = [
        'categoria'
    ];
    public function productos(){
        return $this->hasMany(Productos::class,'fk_id_tipo_producto');
    }
}
