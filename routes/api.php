<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\UserController;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/projects', [ProjectController::class, 'index']);
    Route::get('/projects/{project}', [ProjectController::class, 'show']);
    Route::middleware(EnsureAdmin::class)->post('/projects', [ProjectController::class, 'store']);
    Route::middleware(EnsureAdmin::class)->patch('/projects/{project}', [ProjectController::class, 'update']);
    Route::middleware(EnsureAdmin::class)->delete('/projects/{project}', [ProjectController::class, 'destroy']);
    Route::get('/tasks', [TaskController::class, 'index']);
    Route::middleware(EnsureAdmin::class)->get('/users', [UserController::class, 'index']);
    Route::middleware(EnsureAdmin::class)->post('/tasks', [TaskController::class, 'store']);
    Route::middleware(EnsureAdmin::class)->put('/tasks/{task}', [TaskController::class, 'updateDetails']);
    Route::patch('/tasks/{task}', [TaskController::class, 'update']);
    Route::post('/tasks/{task}/timer/start', [TaskController::class, 'startTimer']);
    Route::post('/tasks/{task}/timer/stop', [TaskController::class, 'stopTimer']);
});
