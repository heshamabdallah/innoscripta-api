<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn() => [
    'message' => 'Welcome to Innoscripta API',
]);
