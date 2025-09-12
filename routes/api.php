<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\NewsAuthorsController;
use App\Http\Controllers\NewsCategoriesController;
use App\Http\Controllers\NewsSourcesController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\UserNewsArticlesFeedController;
use App\Http\Controllers\UserNewsPreferencesController;
use App\Http\Controllers\UserWhoAmIController;
use Illuminate\Support\Facades\Route;

Route::post('/login', LoginController::class);
Route::post('/register', RegisterController::class);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', LogoutController::class);

    Route::prefix('/user')->group(function () {
        Route::get('/whoami', UserWhoAmIController::class);

        Route::prefix('/news')->group(function () {
            Route::get('/preferences', [UserNewsPreferencesController::class, 'index']);
            Route::post('/preferences', [UserNewsPreferencesController::class, 'store']);

            Route::get('/articles', UserNewsArticlesFeedController::class);
        });
    });

    Route::prefix('/news')->group(function () {
        Route::get('/sources', NewsSourcesController::class);
        Route::get('/categories', NewsCategoriesController::class);
        Route::get('/authors', NewsAuthorsController::class);
    });
});
