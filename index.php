<?php
/**
 * Front controller: maps clean URLs (no .php) to files in /pages.
 * Example: /work-overview  ->  pages/work-overview.php
 */

$routes = [
    ''               => 'home.php',
    'work-overview'  => 'work-overview.php',
    'work-overview2' => 'work-overview2.php',
    'work-overview3' => 'work-overview3.php',
    'work-overview4' => 'work-overview4.php',
    'work-overview5' => 'work-overview5.php',
    'work-overview6' => 'work-overview6.php',
    'home-services1' => 'home-services1.php',
    'home-services2' => 'home-services2.php',
    'home-services3' => 'home-services3.php',
];

// Path of the request relative to this folder (works at / and at /portfolio/).
$path     = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
if ($basePath !== '' && strpos($path, $basePath) === 0) {
    $path = substr($path, strlen($basePath));
}
$route = trim(rawurldecode($path), '/');
if ($route === 'index.php' || $route === 'index') {
    $route = '';
}

if (!isset($routes[$route])) {
    http_response_code(404);
    echo '<!DOCTYPE html><html><head><meta charset="utf-8"><title>404 Not Found</title></head>'
        . '<body style="font-family:sans-serif;text-align:center;padding:80px">'
        . '<h1>404</h1><p>Page not found.</p><p><a href="' . htmlspecialchars($basePath . '/') . '">Go home</a></p>'
        . '</body></html>';
    exit;
}

require __DIR__ . '/pages/' . $routes[$route];
