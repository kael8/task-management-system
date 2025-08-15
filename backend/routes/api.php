<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\AdminController;
use App\Http\Middleware\CheckAdmin;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::apiResource('tasks', TaskController::class);
    Route::post('tasks/{task_id}/update', [TaskController::class, 'update']);
    Route::post('tasks/reorder', [TaskController::class, 'reorder']);


    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->middleware(CheckAdmin::class);
});