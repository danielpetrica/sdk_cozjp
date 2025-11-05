<?php

return [
    // Base API URL. For local testing you may override via env.
    'base_uri' => env('COZ_BASE_URI', 'https://coz.jp/api'),

    // Personal access token obtained from your Coz.jp profile.
    'token' => env('COZ_TOKEN'),

    // HTTP client options
    'timeout' => env('COZ_TIMEOUT', 10), // seconds
    'retry' => [
        'times' => env('COZ_RETRY_TIMES', 0),
        'sleep_ms' => env('COZ_RETRY_SLEEP_MS', 100),
    ],
];
