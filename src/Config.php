<?php

namespace App;

use Dotenv\Dotenv;

class Config
{
    private static array $config;

    public static function load(): void
    {
        $dotenv = \Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
        $dotenv->load();
        self::$config = $_ENV;
    }

    public static function get(string $key, $default = null)
    {
        return self::$config[$key] ?? $default;
    }
}
