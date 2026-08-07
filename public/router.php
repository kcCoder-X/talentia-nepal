<?php
// Router for PHP's built-in server:
//   php -S localhost:8000 -t public public/router.php
// Serves static files (including /uploads/*) directly, otherwise hands
// the request to the front controller.

$uri  = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
$file = __DIR__ . $uri;

if ($uri !== '/' && file_exists($file) && !is_dir($file)) {
    return false; // let the built-in server serve the static file
}

require __DIR__ . '/index.php';
