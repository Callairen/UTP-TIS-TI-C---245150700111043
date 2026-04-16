<?php
use App\Http\Controllers\ContainerController;
use Illuminate\Support\Facades\Route;

Route::get('/containers/search', [ContainerController::class, 'search']);
Route::get('/containers/{id}/logs', [ContainerController::class, 'getLogs']);
Route::patch('/containers/{id}/archive', [ContainerController::class, 'archive']);
Route::apiResource('containers', ContainerController::class);