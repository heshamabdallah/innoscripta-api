<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\UserNewsPreferencesController;
use Illuminate\Support\Facades\Route;

Route::post('/login', LoginController::class);
Route::post('/register', RegisterController::class);

Route::middleware('auth:sanctum')->prefix('/user')->group(function () {
    Route::prefix('/news')->group(function () {
        Route::post('/preferences', UserNewsPreferencesController::class);
    });
});
