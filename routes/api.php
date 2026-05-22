<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\VeterinariaController;

// Endpoint público para obtener el Token
Route::post('/login', [VeterinariaController::class, 'login']);

// Endpoints REST protegidos
Route::middleware('auth:sanctum')->group(function () {
    
    // 1. INDEX (GET) - Obtener todas
    Route::get('/mascotas', [VeterinariaController::class, 'index']);
    
    // 2. SHOW (GET) - Obtener una por ID
    Route::get('/mascotas/{id}', [VeterinariaController::class, 'show']);
    
    // 3. STORE (POST) - Crear una nueva
    Route::post('/mascotas', [VeterinariaController::class, 'store']);
    
});