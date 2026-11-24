<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AlgorithmController;
use App\Http\Controllers\Api\ProgressController;
use App\Http\Controllers\Api\SavedVisualizationController;

Route::get('/health', fn () => response()->json(['status' => 'ok', 'service' => 'DSA Visualizer API']));
Route::get('/algorithms', [AlgorithmController::class, 'index']);
Route::get('/algorithms/{slug}', [AlgorithmController::class, 'show']);
Route::get('/progress', [ProgressController::class, 'index']);
Route::post('/progress', [ProgressController::class, 'store']);

// Saved tree and graph structures (demo user_id; add auth before production).
Route::get('/visualizations', [SavedVisualizationController::class, 'index']);
Route::post('/visualizations', [SavedVisualizationController::class, 'store']);
Route::get('/visualizations/{id}', [SavedVisualizationController::class, 'show']);
Route::delete('/visualizations/{id}', [SavedVisualizationController::class, 'destroy']);
