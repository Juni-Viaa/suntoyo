<?php

return [
    'driver' => 'local',
    'root' => storage_path('app/public'),
    'url' => env('APP_URL', 'http://localhost') . '/storage',
    'visibility' => 'public',
    'throw' => false,
    'options' => [],
];
