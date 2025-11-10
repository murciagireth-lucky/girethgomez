<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ProductosController;
use App\Http\Controllers\VentasController;
use App\Http\Controllers\Detalle_Venta_Controller;
use App\Http\Controllers\AuthController;
Route::get('/', function () {
    return view('welcome');
});
Route::get('/registro',
[RegisterController::class,'showRegistro'])
->name('Registro');
Route::post('/registropost',
[RegisterController::class,'registro'])
->name('registroPost');
Route::get('/login',
[AuthController::class,'show'])
->name('login');
Route::post('/loginPost',
    [AuthController::class,'login'])
    ->name('loginpost');
Route::middleware(['auth','nocache'])->group(function (){
    Route::get('/Cliente/dashboard',
    [AuthController::class,'dashboard_clientes'])
        ->name('dashboard_cliente')
        ->middleware('rol:cliente');
    Route::get('/Vendedor/dashboard',
    [AuthController::class,'dashboard_vendedor'])
    ->name('dashboard_vendedor')
    ->middleware('rol:vendedor');
});
Route::post('/logout',
    [AuthController::class,'logout'])
        ->name('logout');
Route::get('/registrar_producto',
    [ProductosController::class,'show'])
        ->name('form_productos');
Route::post('/productoregistrado',
    [ProductosController::class,'registro'])
        ->name('post_productos');
Route::post('/actualizar/{id}',
    [ProductosController::class,'formulario_update'])
    ->name('actualizar_producto');
Route::put('/actualizar/{id}',
    [ProductosController::class,'update'])
->name('producto.update');
Route::get('/info_producto/{id}',
    [VentasController::class,'info_producto'])
    ->name('info_producto');
Route::get('/carrito_productos',
    [Detalle_Venta_Controller::class,'carrito'])
    ->name('carrito');
Route::post('/enviar_carrito/{id}',
    [Detalle_Venta_Controller::class,'agregar_productos'])
    ->name('carritopost');
Route::post('/Pasarela_de_Pago/{id}',
    [VentasController::class,'pasarelas'])
    ->name("show_pasarela");
Route::post('/Venta/{id}',
    [VentasController::class,'registrar_ventas'])
    ->name("ventaspost");
Route::put('/producto/{id}',
    [ProductosController::class,'block'])
    ->name("producto.block");
Route::put('/detalle/delete/{id}',
    [Detalle_Venta_Controller::class,'delete'])
    ->name("detalle.block");
Route::get('/compras/historial',
    [VentasController::class,'show_historial'])
    ->name('compras');

