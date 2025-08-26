<?php 
use App\Config;

Config::load();

return [
    'url' => Config::get("APP_URL", "http://localhost")
];