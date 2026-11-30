<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CategoriaController;
use App\Http\Controllers\Api\V1\ProductoController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\PedidoController;
Route::prefix('v1')->group(function () {

    //Autenticación pública
    Route::post('auth/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
    Route::post('auth/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

    // Catálogo público (menú)
    Route::get('categorias', [CategoriaController::class, 'index']);

    Route::apiResource('productos', ProductoController::class)
        ->only(['index', 'show'])
        ->parameters(['productos' => 'id']);

    //Requieren token
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('auth/me', [AuthController::class, 'me']);
        Route::post('auth/logout', [AuthController::class, 'logout']);
        // Pedidos
        Route::get('pedidos', [PedidoController::class, 'index']);
        Route::get('pedidos/{id}', [PedidoController::class, 'show']);
        Route::post('pedidos', [PedidoController::class, 'store'])->middleware('rol:cliente,admin');
        Route::patch('pedidos/{id}/estado', [PedidoController::class, 'cambiarEstado'])->middleware('rol:admin,cocina');

        // Solo admin administra el menú
        Route::middleware('rol:admin')->group(function () {
            Route::apiResource('productos', ProductoController::class)
                ->only(['store', 'update', 'destroy'])
                ->parameters(['productos' => 'id']);
        });
    });
});
