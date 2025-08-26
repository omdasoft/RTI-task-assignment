<?php
require __DIR__ . '/../bootstrap/app.php';

use App\Controllers\SiteController;
use App\Router;
use App\Controllers\TaskController;

// Instantiate router & controller
$router = new Router();

$taskController = new TaskController();
$siteController = new SiteController();

// Task Routes
$router->add("GET",    "/api/tasks",        [$taskController, "index"]);
$router->add("GET",    "/api/tasks/{id}",   [$taskController, "show"]);
$router->add("POST",   "/api/tasks",        [$taskController, "store"]);
$router->add("PUT",    "/api/tasks/{id}",   [$taskController, "update"]);
$router->add("DELETE", "/api/tasks/{id}",   [$taskController, "destroy"]);

//Site controller routes
$router->add("GET", "/", [$siteController, "index"]);

// Dispatch request
$router->dispatch($_SERVER["REQUEST_METHOD"], $_SERVER["REQUEST_URI"]);