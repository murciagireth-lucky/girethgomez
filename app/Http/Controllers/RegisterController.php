<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Clientes;
use App\Models\Vendedores;



class RegisterController extends Controller
{
    public function showRegistro(){
        return view('register');
    }
    public function registro(Request $request){
        $validated = $request->validate([
            'name'=>'required|string',
            'email'=>'required|string|email|unique:users,email',
            'telefono'=>'required|string',
            'password'=>'required|string',
            'Direccion_local'=>'nullable|string',
            'Nombre_local'=>'nullable|string',
            'rol'=>'required|string'
        ],[
        'email.unique' => 'Ese correo ya existe, prueba con otro.',
        'email.required' => 'El correo es obligatorio.',
        'email.email' => 'Debes ingresar un correo válido.',
    ]
    );
        $user = User::create([
        'name'=>$request->name,
        'email'=>$request->email,
        'telefono'=>$request->telefono,
        'password'=>$request->password,
        'rol'=>$request->rol
        ]);
        if($request->rol == "cliente"){
            $user->clientes()->create([]);
             return view('login');
        }else if($request->rol=="vendedor"){
            $user->vendedores()->create([   'direccion_local' => $request->Direccion_local,
        'nombre_local' => $request->Nombre_local]);
            return view('login');
        }
       
    }
      
}
