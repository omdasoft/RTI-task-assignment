<?php
require __DIR__ . '/vendor/autoload.php';

use App\Database;

try {
    $db = Database::getConnection();
    $sql = file_get_contents(__DIR__ . '/migrations/create_tasks.sql');
    $db->exec($sql);
    echo "Migration executed successfully.\n";
} catch (Exception $e) {
    echo "Migration failed: " . $e->getMessage() . "\n";
}
