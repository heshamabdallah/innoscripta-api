<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn(): array => [
    'message' => 'Welcome to Innoscripta API',
]);
