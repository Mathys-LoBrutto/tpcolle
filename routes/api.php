<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::get('/project/{id}', [ProjectController::class, 'show']);

    Route::patch('/tasks', [TaskController::class, 'updateStatus']);
    Route::put('/tasks', [TaskController::class, 'updateStatus']);

    Route::post('/user/logout', [AuthController::class, 'logout']);
});
