<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;

/*
 * Public: register/login
 */
Route::post('/register', [AuthController::class,'register']);
Route::post('/login', [AuthController::class,'login']);

/*
 * Protected routes
 */
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class,'logout']);

    // Projects - read open to any authenticated user
    Route::get('/projects', [ProjectController::class,'index']);
    Route::get('/projects/{id}', [ProjectController::class,'show']);
    Route::get('/projects/{project_id}/tasks', [ProjectController::class,'tasks']);

    // Tasks listing (you can extend to list all tasks)
    // Task create/update/delete
    Route::post('/tasks', [TaskController::class,'store'])->middleware('admin'); // Admin only
    Route::put('/tasks/{id}', [TaskController::class,'update']); // Admin or assigned member
    Route::delete('/tasks/{id}', [TaskController::class,'destroy'])->middleware('admin'); // Admin only

    // Projects create/update/delete - admin only
    Route::post('/projects', [ProjectController::class,'store'])->middleware('admin');
    Route::put('/projects/{id}', [ProjectController::class,'update'])->middleware('admin');
    Route::delete('/projects/{id}', [ProjectController::class,'destroy'])->middleware('admin');
});
