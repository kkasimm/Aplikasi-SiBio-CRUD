<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BiodataController;
use App\Http\Controllers\BerandaController; 

Route::get('/', [BerandaController::class, 'index']);
Route::get('/biodata', [BiodataController::class, 'index']);
Route::get('/biodata/create', [BiodataController::class, 'create']);
Route::post('/biodata', [BiodataController::class, 'store']);
Route::get('/biodata/{id}', [BiodataController::class, 'show']);
Route::get('/biodata/{id}/edit', [BiodataController::class, 'edit']);
Route::put('/biodata/{id}', [BiodataController:: class, 'update']);
Route::delete('/biodata/{id}', [BiodataController::class, 'destroy']);

