<?php

use App\Http\Controllers\Api\V1\AlumnoController;
use App\Http\Controllers\Api\V1\EscuelaController;
use App\Http\Controllers\Api\V1\TrayectoriaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public routes
Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
});

// Protected routes (require authentication)
Route::middleware('auth:sanctum')->group(function () {
    // Auth routes
    Route::prefix('auth')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });

    // Admin-only routes (equipo_directivo)
    Route::middleware('admin')->group(function () {
        Route::apiResource('users', UserController::class);
    });
});

// V1 API Routes for School System
Route::prefix('v1')->group(function () {
    // Escuelas CRUD
    Route::apiResource('escuelas', EscuelaController::class);

    // Alumnos CRUD
    Route::apiResource('alumnos', AlumnoController::class);

    // Trayectorias CRUD
    Route::apiResource('trayectorias', TrayectoriaController::class);
});
