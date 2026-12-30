<?php
/**
 * Front controller: maps clean URLs (no .php) to files in /pages.
 * Example: /Performance-marketing  ->  pages/Performance-marketing.php
 */

$routes = [
    ''                                     => 'home.php',
    'point-99-mba-prep-coaching'           => 'point-99-mba-prep-coaching.php',
    'little-dolly-kids-wear-manufacturer'  => 'little-dolly-kids-wear-manufacturer.php',
    'ceramic-academy-government-exam-prep' => 'ceramic-academy-government-exam-prep.php',
    'mpf-gym-fitness-and-wellness'           => 'mpf-gym-fitness-and-wellness.php',
    'pylon-jewellery-fashion-accessories'  => 'pylon-jewellery-fashion-accessories.php',
    'home-rahi-real-estate-technology'     => 'home-rahi-real-estate-technology.php',
    'websites-and-digital-products'          => 'websites-and-digital-products.php',
    'Performance-marketing'                => 'Performance-marketing.php',
    'Video-production-and-edits'             => 'Video-production-and-edits.php',
];

// Old URLs, redirected (301) so existing links keep working.
$redirects = [
    'work-overview'  => 'point-99-mba-prep-coaching',
    'work-overview2' => 'little-dolly-kids-wear-manufacturer',
    'work-overview3' => 'ceramic-academy-government-exam-prep',
    'work-overview4' => 'mpf-gym-fitness-and-wellness',
    'work-overview5' => 'pylon-jewellery-fashion-accessories',
    'work-overview6' => 'home-rahi-real-estate-technology',
    'home-services1' => 'websites-and-digital-products',
    'home-services2' => 'Performance-marketing',
    'home-services3' => 'Video-production-and-edits',
    'mpf-gym-fitness-&-wellness' => 'mpf-gym-fitness-and-wellness',
    'websites-&-digital-products' => 'websites-and-digital-products',
    'video-production-&-edits' => 'Video-production-and-edits',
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

// Old names, or a new name typed in different upper/lower case, go to the right URL.
if (!isset($routes[$route])) {
    $target = $redirects[strtolower($route)] ?? null;
    foreach (array_keys($routes) as $name) {
        if ($name !== '' && strcasecmp($name, $route) === 0) {
            $target = $name;
        }
    }
    if ($target !== null) {
        header('Location: ' . $basePath . '/' . $target, true, 301);
        exit;
    }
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
