<?php

use App\Http\Controllers\AsistenciaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CursoController;
use App\Http\Controllers\PendientesController;   // <- AGREGAR
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::prefix('auth')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });

    Route::get('/cursos', [CursoController::class, 'index']);
    Route::get('/cursos/{cursoId}/alumnos', [CursoController::class, 'alumnos']);

    Route::post('/asistencia/clase', [AsistenciaController::class, 'guardarClase']);
    Route::get('/asistencia', [AsistenciaController::class, 'obtener']);

    // ✅ Pendientes endpoints (protegidos)
    Route::get('/pendientes/test', [PendientesController::class, 'test']);
    Route::get('/pendientes/resumen', [PendientesController::class, 'resumen']);

    Route::middleware('admin')->group(function () {
        Route::apiResource('users', UserController::class);
    });
});