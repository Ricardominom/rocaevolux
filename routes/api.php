<?php

use App\Http\Controllers\Api\APIAuthController;
use App\Http\Controllers\Api\CustomersController;
use App\Http\Controllers\Api\ProductsController;
use App\Http\Controllers\Api\WarehousesController;
use App\Http\Controllers\Api\ConfigController;
use App\Http\Controllers\Api\ActivityController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// ruta de login
Route::group(['middleware' => ['cors']], function(){
    Route::post('login', [APIAuthController::class, 'login']);
});

Route::group(['middleware' => ['cors','auth:sanctum']], function(){
    // obtener la información del usuario
    Route::get('getuser', [APIAuthController::class, 'userInfo']);

    // rutas para clientes, facturas y cuentas por pagar
    Route::resource('customers', CustomersController::class)->only(['index', 'show', 'store', 'update']);

    // rutas para productos, con lista de precios e inventario
    Route::resource('products', ProductsController::class)->only(['index', 'show', 'store', 'update']);

    // rutas para almacenes
    Route::resource('warehouses', WarehousesController::class)->only(['index', 'show', 'store', 'update']);

    // rutas para obtener la configuración de la cuenta
    Route::resource('config', ConfigController::class)->only(['index','store']);

    // rutas para guardar la actividad de los dispositivos
    Route::get('activity/testsapb1', [ActivityController::class, 'testSAPB1']);
    Route::resource('activity', ActivityController::class)->only(['store']);
});
/*
//Route::middleware(['cors','auth:sanctum'])->group(function(){
Route::middleware(['cors', 'auth:sanctum'])->group(function(){
    
    // obtener la información del usuario
    Route::get('getuser', [APIAuthController::class, 'userInfo']);

    // rutas para clientes, facturas y cuentas por pagar
    Route::resource('customers', CustomersController::class)->only(['index', 'show', 'store', 'update']);

    // rutas para productos, con lista de precios e inventario
    Route::resource('products', ProductsController::class)->only(['index', 'show', 'store', 'update']);

    // rutas para almacenes
    Route::resource('warehouses', WarehousesController::class)->only(['index', 'show', 'store', 'update']);

    // rutas para obtener la configuración de la cuenta
    Route::resource('config', ConfigController::class)->only(['index','store']);

    // rutas para guardar la actividad de los dispositivos
    Route::resource('activity', ActivityController::class)->only(['store']);
});
*/