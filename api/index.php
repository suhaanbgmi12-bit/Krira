<?php
/**
 * Vercel Serverless Function Entry Point & Security Router for PHP
 */

if (!ob_get_level()) {
    ob_start();
}

$rootDir = realpath(dirname(__DIR__)) ?: dirname(__DIR__);
chdir($rootDir);

$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$uriPath = (string) parse_url($requestUri, PHP_URL_PATH);
$path = trim(str_replace('\\', '/', $uriPath), '/');

// Block access to internal config/data/source directories and dotfiles
if ($path !== '' && preg_match('#^(?:config|data|includes|api)(?:/|$)|^\.|\.env|Dockerfile|render\.yaml|vercel\.json|composer\.json#i', $path)) {
    http_response_code(403);
    exit('Access denied.');
}

// Root homepage
if ($path === '' || $path === 'index.php') {
    require $rootDir . '/index.php';
    exit;
}

// Resolve target safely inside project root
$rootPrefix = rtrim($rootDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
$candidate = $rootDir . DIRECTORY_SEPARATOR . $path;
$resolved = realpath($candidate);
$resolvedPhp = realpath($candidate . '.php');

if ($resolved && strpos($resolved, $rootPrefix) === 0 && is_file($resolved)) {
    $ext = strtolower(pathinfo($resolved, PATHINFO_EXTENSION));
    if ($ext === 'php') {
        require $resolved;
        exit;
    }

    $mimes = [
        'css'  => 'text/css; charset=utf-8',
        'js'   => 'application/javascript; charset=utf-8',
        'svg'  => 'image/svg+xml',
        'png'  => 'image/png',
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'webp' => 'image/webp',
        'json' => 'application/json; charset=utf-8',
    ];
    if (isset($mimes[$ext])) {
        header('Content-Type: ' . $mimes[$ext]);
    }
    readfile($resolved);
    exit;
}

// Clean extensionless PHP routes (e.g. /product, /cart, /checkout, /login)
if ($resolvedPhp && strpos($resolvedPhp, $rootPrefix) === 0 && is_file($resolvedPhp)) {
    require $resolvedPhp;
    exit;
}

// Default fallback to homepage
require $rootDir . '/index.php';
