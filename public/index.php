<?php
require __DIR__ . "/../Core/functions.php";
spl_autoload_register(function ($class) {
    // Core\Database
    $class = str_replace('\\', DIRECTORY_SEPARATOR, $class);
    $file = base_path("{$class}.php");
    
    // Fallback: essayer avec le dernier segment en minuscules
    if (!file_exists($file)) {
        $parts = explode(DIRECTORY_SEPARATOR, $class);
        $lastPart = array_pop($parts);
        $parts[] = strtolower($lastPart);
        $class = implode(DIRECTORY_SEPARATOR, $parts);
        $file = base_path("{$class}.php");
    }
    
    if (file_exists($file)) {
        require $file;
    }
});

$routes = require base_path('routes.php');

$uri = parse_url($_SERVER['REQUEST_URI'])['path'];
$method = $_POST['_method'] ?? $_SERVER['REQUEST_METHOD'];

$router->route($uri, $method);