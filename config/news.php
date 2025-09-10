<?php

return [
    'newsapi' => [
        'key' => env('NEWS_API_KEY'),
        'base_url' => env('NEWS_API_BASE_URL'),
    ],
    'nytimes' => [
        'key' => env('NYTIMES_API_KEY'),
        'secret' => env('NYTIMES_API_SECRET'),
        'base_url' => env('NYTIMES_API_BASE_URL'),
    ],
];
