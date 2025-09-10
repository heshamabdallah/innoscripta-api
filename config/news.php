<?php

return [
    'newsapi_ai' => [
        'key' => env('NEWSAPI_AI_API_KEY'),
        'base_url' => env('NEWSAPI_AI_API_BASE_URL'),
    ],
    'newsapi_org' => [
        'key' => env('NEWSAPI_ORG_API_KEY'),
        'base_url' => env('NEWSAPI_ORG_API_BASE_URL'),
    ],
    'nytimes' => [
        'key' => env('NYTIMES_API_KEY'),
        'secret' => env('NYTIMES_API_SECRET'),
        'base_url' => env('NYTIMES_API_BASE_URL'),
    ],
];
