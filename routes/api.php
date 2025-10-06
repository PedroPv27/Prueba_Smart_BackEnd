<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TareasController;

// Ruta de prueba para la API
Route::get('/', function () {
    return response()->json(['message' => 'API funcionando correctamente']);
});

Route::get('/data', [TareasController::class, 'getData']);

Route::post('/data', [TareasController::class, 'store']);

Route::put('/data/{id}', [TareasController::class, 'update']);

Route::delete('/data/{id}', [TareasController::class, 'destroy']);
