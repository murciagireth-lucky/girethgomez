<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tipo_Producto;
use App\Models\Productos;

use Illuminate\Support\Facades\Auth;

class ProductosController extends Controller
{
    public function show(){
        $id = Tipo_Producto::get();
        return view('formulario_agregar_producto',['ids'=>$id]);
    }
    public function registro(Request $request){
        $user = Auth::user()->vendedores;
        $validated = $request->validate(['nombre_producto' => 'required|string',
        'fk_id_tipo_producto' => 'required|numeric','descripcion'=> 'required|string',
        'imagen'=>'nullable','stock'=>'required|numeric',
        'precio'=>'required|numeric']);
        $productos = $user->productos()->create([
        'nombre_producto' => $request->nombre_producto,'fk_id_tipo_producto'=> $request->fk_id_tipo_producto,
        'descripcion'=> $request->descripcion,'stock'=>$request->stock,'precio'=>$request->precio
        ]);
        if($request->hasFile('imagen')){
        $extension = $request->file('imagen')->getClientOriginalExtension();
        $nombreArchivo = $productos->id.'.'.$extension;
        $request->file('imagen')->storeAs('productos',$nombreArchivo,'public');
        $productos->imagen = $nombreArchivo;
        $productos->save();
        }
        return redirect()->route('dashboard_vendedor');
    }
    public function formulario_update($id){
        Productos::findOrFail($id);
        return view('formulario_actualizar_producto',['ids'=>$id]);

    }
    public function block($id){
        $producto = Productos::findOrFail($id);
        $producto->update(['estado'=> 'bloqueado']);
         return redirect()->route('dashboard_vendedor');
    }
    public function update(Request $request,$id){
        $request->validate([
            'stock' => 'required|numeric',
            'precio' => 'required|numeric',
        ]);
        $producto_update = Productos::findOrFail($id);
        $producto_update->update([
            'stock'=> $request->stock,
            'precio'=> $request->precio
        ]);
        return redirect()->route('dashboard_vendedor');
    }

}

