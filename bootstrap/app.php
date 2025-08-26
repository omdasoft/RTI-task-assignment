<?php
// Autoload
require __DIR__ . '/../vendor/autoload.php';

use App\Config;

// Load .env variables
Config::load();

// Define base paths
define("BASE_PATH", dirname(__DIR__));         // project root
define("VIEW_PATH", BASE_PATH . "/frontend");  // global frontend path
