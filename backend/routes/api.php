<?php

use App\\Http\\Controllers\\Api\\AuthController;
use App\\Http\\Controllers\\Api\\ChatController;
use App\\Http\\Controllers\\Api\\DashboardController;
use App\\Http\\Controllers\\Api\\ExerciseController;
use App\\Http\\Controllers\\Api\\ProfileController;
use Illuminate\\Support\\Facades\\Route;

Route::prefix('v1')->group(function () {
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/profile', [ProfileController::class, 'show']);
        Route::put('/profile', [ProfileController::class, 'update']);
        Route::get('/dashboard', [DashboardController::class, 'show']);
        Route::post('/exercises/generate', [ExerciseController::class, 'generate'])->middleware('throttle:30,1');
        Route::post('/practices/complete', [ExerciseController::class, 'complete']);
        Route::get('/chat/conversations', [ChatController::class, 'index']);
        Route::post('/chat/conversations', [ChatController::class, 'store']);
        Route::get('/chat/conversations/{conversation}/messages', [ChatController::class, 'messages']);
        Route::post('/chat/conversations/{conversation}/messages', [ChatController::class, 'send'])->middleware('throttle:20,1');
    });
});
