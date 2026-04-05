<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskPageController;

Route::get('/', [TaskPageController::class, 'index']);
Route::post('/tasks', [TaskPageController::class, 'store']);
Route::get('/tasks/{id}/edit', [TaskPageController::class, 'edit']);
Route::put('/tasks/{id}', [TaskPageController::class, 'update']);
Route::delete('/tasks/{id}', [TaskPageController::class, 'destroy']);
Route::patch('/tasks/{id}/complete', [TaskPageController::class, 'complete']);

