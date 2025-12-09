<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ConcentradoAutoevaluacionController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Rutas de API para Autoevaluación
Route::apiResource('concentra', ConcentradoAutoevaluacionController::class);