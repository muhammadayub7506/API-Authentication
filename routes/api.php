<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\InteractionController;
use App\Http\Controllers\Api\SessionController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/interactions/stats', [InteractionController::class, 'stats']);
    Route::get('/interactions', [InteractionController::class, 'index']);
    Route::post('/interactions', [InteractionController::class, 'store']);

    Route::get('/sessions', [SessionController::class, 'index']);
});
