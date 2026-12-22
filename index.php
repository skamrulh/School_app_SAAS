<?php
/**
 * One School Gateway — Front Controller
 * Single entry point for all web requests.
 */

declare(strict_types=1);

require __DIR__ . '/config.php';
require __DIR__ . '/core/Auth.php';
require __DIR__ . '/core/Session.php';
require __DIR__ . '/core/Request.php';
require __DIR__ . '/core/Response.php';
require __DIR__ . '/modules/users/User.php';
require __DIR__ . '/modules/users/UsersController.php';

use school_app\core\Auth;
use school_app\core\Session;

use school_app\core\Auth;
use school_app\core\Session;

// Start session
Session::start();

// Autoloader for namespaced classes
spl_autoload_register(function ($class) {
    $class = ltrim($class, '\\');
    $prefixes = [
        'school_app\\' => __DIR__ . '/',
        'modules\\'    => __DIR__ . '/modules',
    ];
    foreach ($prefixes as $prefix => $baseDir) {
        if (str_starts_with($class, $prefix)) {
            $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
            $file = $baseDir . $relative . '.php';
            if (file_exists($file)) {
                require $file;
                return;
            }
        }
    }
});

// Simple router - maps URL path to controller action
$route = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// Route definitions
$routes = [
    'GET'    => [
        '/'            => ['controller' => 'UsersController',   'action' => 'dashboard'],
        '/users/login' => ['controller' => 'UsersController',   'action' => 'login'],
        '/users/logout'=> ['controller' => 'UsersController',   'action' => 'logout'],
        '/users/dashboard' => ['controller' => 'UsersController',   'action' => 'dashboard'],
    ],
    'POST'   => [
        '/users/login' => ['controller' => 'UsersController',   'action' => 'login'],
    ],
];

$matched = $routes[$method][$route] ?? null;

if ($matched === null) {
    header("HTTP/1.1 404 Not Found");
    echo "<h1>404 Not Found</h1>";
    echo "<p>Route not defined: {$route}</p>";
    exit;
}

$controllerName = '\\school_app\\modules\\users\\' . $matched['controller'];
$action = $matched['action'];

// Root route: landing page for guests, app dashboard for logged-in users
if ($route === '/' && $action === 'dashboard') {
    $user = Auth::user();
    if (!$user) {
        header('Location: /users/login');
        exit;
    }
    require __DIR__ . '/modules/users/views/dashboard.php';
    exit;
}

// Check authentication except for login routes
if ($route !== '/users/login' && $route !== '/users/logout') {
    if (!Auth::user()) {
        header('Location: /users/login');
        exit;
    }
}

// Render dashboard shell for logged-in users
if ($route === '/users/dashboard') {
    $user = Auth::user();
    require __DIR__ . '/modules/users/views/landing.php';
    exit;
}

// Instantiate controller and call action
$controller = new $controllerName();
if (method_exists($controller, $action)) {
    $controller->$action();
} else {
    header("HTTP/1.1 404 Not Found");
    echo "<h1>404 Not Found</h1>";
    echo "<p>Controller action not found: {$action}</p>";
    exit;
}