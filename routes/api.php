<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrdenController;
use App\Http\Controllers\OrdenAsignacionController;

// Rutas de Órdenes
Route::prefix('ordenes')->group(function () {
    Route::post('/', [OrdenController::class, 'store']);
    Route::get('/', [OrdenController::class, 'index']);
    Route::get('/{id}', [OrdenController::class, 'show']);
    
    // Asignaciones
    Route::post('/{ordenId}/asignaciones', [OrdenAsignacionController::class, 'store']);
    
    // Actualizar estado parcial
    Route::patch('/{ordenId}/areas/{areaId}', [OrdenAsignacionController::class, 'updateEstadoParcial']);
});