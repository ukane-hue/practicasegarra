<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PantallaApiController;
use App\Http\Controllers\Api\DiapositivaApiController;

/*
|--------------------------------------------------------------------------
| API Routes - Digital Signage
|--------------------------------------------------------------------------
| Rutes de l'API REST per al sistema de Digital Signage.
| Totes les rutes tenen el prefix /api automàticament.
|
*/

// Pantalles
Route::get('/pantalles', [PantallaApiController::class, 'index']);
Route::get('/pantalles/{id}', [PantallaApiController::class, 'show']);
Route::get('/pantalles/{id}/diapositives', [PantallaApiController::class, 'diapositives']);

// Diapositives
Route::get('/diapositives', [DiapositivaApiController::class, 'index']);
Route::get('/diapositives/{id}', [DiapositivaApiController::class, 'show']);
