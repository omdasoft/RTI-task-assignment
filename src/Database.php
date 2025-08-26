<?php
namespace App;

use PDO;
use PDOException;

class Database {
    private static ?PDO $instance = null;

    public static function getConnection(): PDO {
        if (!self::$instance) {
            Config::load();

            // Load config array
            $config = require __DIR__ . '/../config/database.php';
            
            $connection = $config['connections'][$config['default']];

            $dsn = "{$connection['driver']}:host={$connection['host']};port={$connection['port']};dbname={$connection['database']};charset={$connection['charset']}";

            try {
                self::$instance = new PDO($dsn, $connection['username'], $connection['password'], [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]);
            } catch (PDOException $e) {
                die("DB Connection failed: " . $e->getMessage());
            }
        }
        return self::$instance;
    }
}
