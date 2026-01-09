<?php
// config.php

// Base URL for the application
if (!defined('BASE_URL')) {
    define('BASE_URL', '/Pagelinksphp/');
}

// File system paths
if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(__FILE__) . DIRECTORY_SEPARATOR);
}

if (!defined('VIEWS_PATH')) {
    define('VIEWS_PATH', ROOT_PATH . 'views' . DIRECTORY_SEPARATOR);
}

if (!defined('PARTIALS_PATH')) {
    define('PARTIALS_PATH', VIEWS_PATH . 'partials' . DIRECTORY_SEPARATOR);
}

if (!defined('CORE_PATH')) {
    define('CORE_PATH', ROOT_PATH . 'core' . DIRECTORY_SEPARATOR);
}

if (!defined('CONTROLLERS_PATH')) {
    define('CONTROLLERS_PATH', ROOT_PATH . 'controllers' . DIRECTORY_SEPARATOR);
}

// Database configuration
$databaseConfig = [
    'host' => 'localhost',
    'port' => 3306,
    'database' => 'myapp',
    'charset' => 'utf8mb4',
];

$databaseUsername = 'root';
$databasePassword = '';

// PDO options
$pdoOptions = [
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_EMULATE_PREPARES => false,
];

if (!defined('CURRENT_USER_ID')) {
    define('CURRENT_USER_ID', 1);
}

$currentUserId = CURRENT_USER_ID;

// ============ AUTOLOADER ============
spl_autoload_register(function ($class) {
    // Convert namespace separators to directory separators
    $class = str_replace('\\', DIRECTORY_SEPARATOR, $class);

    // Try different possible locations
    $paths = [
        ROOT_PATH . "{$class}.php",
        CORE_PATH . "{$class}.php",
        CONTROLLERS_PATH . "{$class}.php",
    ];

    foreach ($paths as $path) {
        if (file_exists($path)) {
            require $path;
            return;
        }
    }

    // If not found, try removing "Controller" suffix
    if (strpos($class, 'Controller') !== false) {
        $simpleClass = str_replace('Controller', '', $class);
        $paths = [
            CONTROLLERS_PATH . "{$simpleClass}.php",
            CONTROLLERS_PATH . strtolower($simpleClass) . ".php",
        ];

        foreach ($paths as $path) {
            if (file_exists($path)) {
                require $path;
                return;
            }
        }
    }
});

// ============ HELPER FUNCTIONS ============
if (!function_exists('basePath')) {
    function basePath($path = '') {
        return ROOT_PATH . ltrim($path, DIRECTORY_SEPARATOR);
    }
}

if (!function_exists('url')) {
    function url($path = '') {
        return BASE_URL . ltrim($path, '/');
    }
}

if (!function_exists('partial')) {
    function partial($partial, $data = []) {
        extract($data);
        require PARTIALS_PATH . $partial . '.php';
    }
}

if (!function_exists('view')) {
    function view($view, $data = []) {
        $viewPath = VIEWS_PATH . $view . '.view.php';

        if (!file_exists($viewPath)) {
            // Try without .view.php extension
            $alternativePath = VIEWS_PATH . $view . '.php';
            if (file_exists($alternativePath)) {
                $viewPath = $alternativePath;
            } else {
                throw new Exception("View '{$view}' not found");
            }
        }

        extract($data);
        require $viewPath;
    }
}

if (!function_exists('abort')) {
    function abort($code = 404, $message = '') {
        http_response_code($code);

        $viewPath = VIEWS_PATH . $code . '.view.php';
        if (file_exists($viewPath)) {
            view($code, [
                'title' => 'Error ' . $code,
                'message' => $message
            ]);
        } else {
            echo "<h1>Error $code</h1>";
            if ($message) {
                echo "<p>$message</p>";
            }
        }

        die();
    }
}

if (!function_exists('authorize')) {
    function authorize($condition, $message = 'You are not authorized to perform this action') {
        if (!$condition) {
            abort(\Core\Response::FORBIDDEN, $message);
        }
    }
}

// Load core helpers
require_once CORE_PATH . 'helpers.php';