<?php
// index.php - Main router file

require_once 'config.php';

// Get requested path
$request_path = $_SERVER['REQUEST_URI'] ?? '/';

// Remove base URL from request
if (strpos($request_path, BASE_URL) === 0) {
    $request_path = substr($request_path, strlen(BASE_URL));
}

// Remove query string
$request_path = parse_url($request_path, PHP_URL_PATH) ?? '/';

// Remove trailing slash
$request_path = rtrim($request_path, '/');

// Load routes
$routes = require 'routes.php';

// Route the request
if (array_key_exists($request_path, $routes)) {
    $controller_info = $routes[$request_path];

    // Handle both old format ('notes/index.php') and new format ('notes.IndexController')
    if (strpos($controller_info, '.') !== false) {
        // New format: 'notes.IndexController'
        list($namespace, $controller) = explode('.', $controller_info);
        $controller_class = "controllers\\{$namespace}\\{$controller}";
    } else {
        // Old format: 'notes/index.php' - convert to new format
        $controller_file = 'controllers/' . $controller_info;
        if (file_exists($controller_file)) {
            require $controller_file;
            exit;
        } else {
            abort(\core\Response::NOT_FOUND, 'Controller not found');
        }
    }

    try {
        $controller_instance = new $controller_class();

        // Determine which method to call based on route
        if (strpos($request_path, 'notes/create') !== false) {
            $controller_instance->create();
        } elseif (strpos($request_path, 'note') !== false && isset($_GET['id'])) {
            $controller_instance->show();
        } else {
            $controller_instance->index();
        }

    } catch (Exception $e) {
        abort(\core\Response::INTERNAL_SERVER_ERROR, $e->getMessage());
    }
} else {
    abort(\core\Response::NOT_FOUND, 'Page not found');
}