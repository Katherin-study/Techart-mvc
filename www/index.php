<?php
require_once __DIR__ . '/vendor/autoload.php';

use App\Core\Config;

$requestUri = ($_SERVER['REQUEST_URI']);
$path = parse_url($requestUri, PHP_URL_PATH);

$controllerName = null;
$method = null;
$args = [];

$routesConfig = Config::load('routes');

foreach (array_keys($routesConfig) as $configPath) {
    if (str_starts_with($configPath, '#')) {
        if (preg_match($configPath, $path, $matches)) {
            $controllerName = $routesConfig[$configPath]['controllerName'];
            $method = $routesConfig[$configPath]['method'];
            foreach ($routesConfig[$configPath]['args'] as $configArg) {
                if (str_starts_with($configArg, '{')) {
                    $args[] = $matches[trim($configArg, '{}')];
                }
                else {
                    $args[] = $configArg; 
                }
            }
        }
    }
    elseif ($configPath === $path) {
        $controllerName = $routesConfig[$configPath]['controllerName'];
        $method = $routesConfig[$configPath]['method'];
        $args = $routesConfig[$configPath]['args'];
    }
}

if ($method) {
    $controller = new $controllerName;
    call_user_func_array([$controller, $method], $args);
}
else {
    http_response_code(404);
    $controller = new App\Controllers\Controller;
    $controller->error();
}