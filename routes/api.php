<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ActivoController;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/activos', [ActivoController::class, 'index']);
    Route::post('/activos', [ActivoController::class, 'store']);
    Route::put('/activos/{id}', [ActivoController::class, 'update']);
    Route::delete('/activos/{id}', [ActivoController::class, 'destroy']);
});

