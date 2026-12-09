<?php

return [
    'default' => env('X_API_CONNECTION', 'jetinno'),
    'connections' => [
        'jetinno' => [
            'enabled' => (bool) env('JETINNO_ENABLED', false),
            'driver' => 'jetinno',
            'username' => env('JETINNO_USERNAME'),
            'api_key' => env('JETINNO_API_KEY'),
            'allowed_notify_hosts' => array_filter(explode(',', (string) env('JETINNO_ALLOWED_NOTIFY_HOSTS', ''))),
        ],
    ],
];
