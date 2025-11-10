<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tipo_Producto;
use App\Models\Productos;

use Illuminate\Support\Facades\Auth;

class ProductosController extends Controller
public function registro(Request $request){
    $user = Auth::user()->vendedores;
    $validated = $request->validate([
        ...
    ]);
    ...
    return redirect()->route('dashboard_vendedor');
    public function registro(Request $request)
{
    $user = Auth::user()->vendedores;

    $validated = $request->validate([
        'nombre_producto' => 'required|string',
        'fk_id_tipo_producto' => 'required|numeric',
        'descripcion'=> 'required|string',
        'imagen'=>'nullable|image',
        'stock'=>'required|numeric',
        'precio'=>'required|numeric'
    ]);

    $producto = $user->productos()->create([
        'nombre_producto' => $request->nombre_producto,
        'fk_id_tipo_producto'=> $request->fk_id_tipo_producto,
        'descripcion'=> $request->descripcion,
        'stock'=>$request->stock,
        'precio'=>$request->precio
    ]);

    if($request->hasFile('imagen')){
        $extension = $request->file('imagen')->getClientOriginalExtension();
        $nombreArchivo = $producto->id.'.'.$extension;
        $request->file('imagen')->storeAs('productos', $nombreArchivo, 'public');
        $producto->imagen = $nombreArchivo;
        $producto->save();
    }

    // ✅ Enviar mensaje flash y redirigir
    return redirect()
        ->route('dashboard_vendedor')
        ->with('success', 'Producto registrado correctamente')
        ->with('nuevo_producto', $producto);
}

}
