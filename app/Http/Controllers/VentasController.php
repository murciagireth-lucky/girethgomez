<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Productos;
use App\Models\Detalle_Venta;
use App\Models\Venta;

class VentasController extends Controller
{
    public function pasarelas($id){
        $pagos = Detalle_Venta::where('id',$id)->first();
        return view('pasarelas',['detalle'=>$pagos]);
    }
      
    public function info_producto($id){
        $info = Productos::where('id',$id)->first();
        return view('info_producto',['id'=>$info]);
    }

public function show_historial(){
    $cliente = Auth::user()->clientes;
    $compras = Venta::with('detalle_venta','detalle_venta.productos')->whereHas('detalle_venta',function($query) use ($cliente){ $query->where('fk_id_cliente',$cliente->id);})->get();
    return view('historial_compras',['compra'=>$compras]);
}
 public function registrar_ventas(Request $request, $id_detalle)
{
    $request->validate(['Metodo_Pago' => 'required|string','total' => 'required']);
    $detalle = Detalle_Venta::findOrFail($id_detalle);
    $venta = $detalle->ventas()->create(['Metodo_Pago' => $request->Metodo_Pago,'total' => $request->total]);

    return redirect()->route('dashboard_cliente');
}

}

