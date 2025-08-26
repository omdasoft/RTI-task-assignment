<?php

use App\Config;

Config::load();

$dbName = getenv('APP_ENV') == 'testing' ? 'rti_task_assignment_test' : Config::get('DB_NAME', 'rti_task_assignment');

return [
    'default' => Config::get('DB_CONNECTION', 'mysql'),

    'connections' => [
        'mysql' => [
            'driver'   => 'mysql',
            'host'     => Config::get('DB_HOST', 'localhost'),
            'port'     => Config::get('DB_PORT', '3306'),
            'database' => $dbName,
            'username' => Config::get('DB_USERNAME', 'root'),
            'password' => Config::get('DB_PASSWORD', ''),
            'charset'  => 'utf8mb4',
        ],
    ],
];
