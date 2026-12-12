<?php
// Database credentials can be overridden with environment variables.
return [
    'app' => [
        'name' => 'Everlace Bridal',
    ],
    'db' => [
        'host'    => getenv('DB_HOST') ?: '127.0.0.1',
        'port'    => getenv('DB_PORT') ?: '3306',
        'name'    => getenv('DB_NAME') ?: 'bridal_shop',
        'user'    => getenv('DB_USER') ?: 'bridal_user',
        'pass'    => getenv('DB_PASS') !== false ? getenv('DB_PASS') : 'bridal_pass',
        'charset' => 'utf8mb4',
    ],
];
