<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Productos;
use App\Models\Vendedores;
use App\Models\Tipo_Producto;
use App\Models\Venta;
use App\Models\Movimientos;

class AuthController extends Controller
{
    public function show(){
        return view('login');
    }
    public function login(Request $request){
    $crendentials = $request->validate([
        'email'=>'required','password'=>'required']);
    if(Auth::attempt($crendentials)){
        $user = Auth::user();
        if($user->rol== 'cliente'){return redirect()->route('dashboard_cliente');}elseif($user->rol == 'vendedor'){
            return redirect()->route('dashboard_vendedor');
        }
    }
     return back()->withErrors(['email'=>'credenciales incorrectas']);
    }
    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
    public function dashboard_clientes(){
        $cliente = Auth::user()->clientes;
        $categorias = Tipo_Producto::get();
        $Disponibilidad = Productos::with('vendedores.user')->where('estado','activo')->where('stock','>',0) ->get();
        return view('dashboard_cliente',['tipos'=>$categorias,'productos'=>$Disponibilidad]);
    }
    public function dashboard_vendedor(){
        $vendedor = Auth::user()->vendedores;
        $control = Venta::with(['detalle_venta.clientes.user','detalle_venta.productos'])->whereHas('detalle_venta.productos',function($query) use ($vendedor){$query->where('fk_id_vendedor',$vendedor->id); })->get();
        $informe = Movimientos::with(['productos','productos.vendedores'])->wherehas('productos',function($query) use ($vendedor){$query->where('fk_id_vendedor',$vendedor->id);})->get();
        $productos = Productos::where('fk_id_vendedor',$vendedor->id)->where('estado','activo')->get();
     return view('dashboard_vendedor',['producto'=>$productos,'venta'=>$control,'movimiento'=>$informe]);   
    }
}
