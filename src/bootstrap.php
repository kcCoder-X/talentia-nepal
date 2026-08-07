<?php
declare(strict_types=1);

// ---------- Config ----------
if (!file_exists(__DIR__ . '/config.php')) {
    if (file_exists(__DIR__ . '/config.example.php')) {
        // First-run convenience: load example so the app boots
        $GLOBALS['__config'] = require __DIR__ . '/config.example.php';
    } else {
        http_response_code(500);
        exit('Missing src/config.php — copy src/config.example.php and edit.');
    }
} else {
    $GLOBALS['__config'] = require __DIR__ . '/config.php';
}

// ---------- Errors ----------
$env = $GLOBALS['__config']['env'] ?? 'production';
if ($env === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
    ini_set('display_errors', '0');
}

// ---------- PSR-4-ish autoloader for Talentia\ ----------
spl_autoload_register(function (string $class): void {
    $prefix = 'Talentia\\';
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return;
    }
    $relative = substr($class, strlen($prefix));
    $path = __DIR__ . '/' . str_replace('\\', '/', $relative) . '.php';
    if (file_exists($path)) {
        require $path;
    }
});

// ---------- Sessions ----------
$sess = $GLOBALS['__config']['session'];
session_name($sess['name']);
session_set_cookie_params([
    'lifetime' => $sess['lifetime'],
    'path'     => '/',
    'secure'   => $sess['secure'],
    'httponly' => true,
    'samesite' => $sess['samesite'],
]);
session_start();

// ---------- Helpers ----------
function config(string $dot, $default = null) {
    $parts = explode('.', $dot);
    $v = $GLOBALS['__config'];
    foreach ($parts as $p) {
        if (!is_array($v) || !array_key_exists($p, $v)) return $default;
        $v = $v[$p];
    }
    return $v;
}

function e(?string $s): string {
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = '/'): string {
    $base = rtrim((string)config('app_url'), '/');
    return $base . '/' . ltrim($path, '/');
}

function redirect(string $path): void {
    header('Location: ' . $path);
    exit;
}

function old(string $key, $default = ''): string {
    return e($_SESSION['__old'][$key] ?? (string)$default);
}

function flash(?string $type = null, ?string $msg = null) {
    if ($type !== null && $msg !== null) {
        $_SESSION['__flash'][] = ['type' => $type, 'msg' => $msg];
        return null;
    }
    $f = $_SESSION['__flash'] ?? [];
    unset($_SESSION['__flash']);
    return $f;
}

function current_user(): ?array {
    return $_SESSION['user'] ?? null;
}

function view(string $template, array $data = []): void {
    extract($data, EXTR_SKIP);
    $__template = $template;
    $__viewsDir = __DIR__ . '/../views';
    $contentFile = $__viewsDir . '/' . $template . '.php';
    if (!file_exists($contentFile)) {
        http_response_code(500);
        exit('View not found: ' . e($template));
    }
    ob_start();
    require $contentFile;
    $__content = ob_get_clean();
    require $__viewsDir . '/layouts/main.php';
}

function view_admin(string $template, array $data = []): void {
    extract($data, EXTR_SKIP);
    $__viewsDir = __DIR__ . '/../views';
    ob_start();
    require $__viewsDir . '/' . $template . '.php';
    $__content = ob_get_clean();
    require $__viewsDir . '/layouts/admin.php';
}

// ---------- Remember-me cookie ----------
\Talentia\Auth::tryRememberMe();
