<?php
/**
 * Krira - General Application Configuration
 */

// Include guard to prevent duplicate loading and constant warnings
if (defined('KRIRA_APP_CONFIG_LOADED')) {
    return;
}
define('KRIRA_APP_CONFIG_LOADED', true);

// Production error handling first (prevents PHP warnings leaking before headers/HTML)
@ini_set('display_errors', '0');
@ini_set('log_errors', '1');
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING & ~E_DEPRECATED);

// Buffer output to prevent accidental early header/session warnings
if (!ob_get_level()) {
    ob_start();
}

// Start session safely (falling back to writable temp path on serverless hosts)
if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
    $savePath = session_save_path();
    if (empty($savePath) || !@is_writable($savePath)) {
        @session_save_path(sys_get_temp_dir());
    }
    @session_start();
}

// Application branding & store identifiers
define('APP_NAME', 'Krira');
define('APP_FULL_NAME', 'Krira Couture');
define('APP_TAGLINE', 'Luxury Bridal Lehengas & Designer Gowns');

// Dynamic application base URL
$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
$protocol = $isHttps ? 'https://' : 'http://';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost:8000';
define('APP_URL', getenv('APP_URL') ?: ($protocol . $host));

// Currency & store contact constants
define('CURRENCY_SYMBOL', '₹');
define('CURRENCY_CODE', 'INR');
define('STORE_PHONE', '+91 98765 43210');
define('STORE_EMAIL', 'support@krira.com');
define('STORE_ADDRESS', '42, Heritage Silk Street, Chandni Chowk, New Delhi, India 110006');
define('ADMIN_ORDER_EMAIL', 'singhchandini843@gmail.com');

// Ensure writable data directory exists for fallback storage
$dataDir = __DIR__ . '/../data';
if (!is_dir($dataDir)) {
    @mkdir($dataDir, 0775, true);
}
