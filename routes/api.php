<?php

use App\Http\Controllers\ComponentController;
use App\Http\Controllers\StatsController;
use App\Http\Controllers\TestCaseController;
use App\Http\Controllers\TestRunController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Route::get('/components', [ComponentController::class, 'index']);

// Route::post('/components', [ComponentController::class, 'store']);

// Route::get('/components/{$id}', [ComponentController::class, 'show']);

// Route::put('/components/{$id}', [ComponentController::class, 'update']);

// Route::delete('/components/{$id}', [ComponentController::class, 'destroy']);

Route::get('/stats', StatsController::class);

Route::apiResource('components', ComponentController::class);

Route::apiResource('components.test-cases', TestCaseController::class)
    ->shallow()
    ->except(['show']);

Route::apiResource('components.runs', TestRunController::class)
    ->shallow()
    ->only(['index', 'store', 'show']);
