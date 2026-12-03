<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\StudentController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function (): void {
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::post('/logout-all', [AuthController::class, 'logoutAll']);
    });
});

Route::middleware('auth:sanctum')->group(function (): void {
    Route::get('/students', [StudentController::class, 'index'])
        ->middleware('ability:students:read,students:read-own');
    Route::get('/students/{student}', [StudentController::class, 'show'])
        ->middleware('ability:students:read,students:read-own');
    Route::post('/students', [StudentController::class, 'store'])
        ->middleware('ability:students:create');
    Route::match(['put', 'patch'], '/students/{student}', [StudentController::class, 'update'])
        ->middleware('ability:students:update');
    Route::delete('/students/{student}', [StudentController::class, 'destroy'])
        ->middleware('ability:students:delete');
});
