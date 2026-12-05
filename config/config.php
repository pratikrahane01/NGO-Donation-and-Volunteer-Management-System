<?php
/**
 * Purpose: Global application configurations
 */

// Load .env values if available (without overriding pre-set server env vars)
if (!function_exists('load_env')) {
    function load_env($filePath) {
        if (!file_exists($filePath)) {
            return;
        }
        $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || strpos($trimmed, '#') === 0 || strpos($trimmed, '=') === false) {
                continue;
            }
            list($name, $value) = explode('=', $line, 2);
            $name = trim($name);
            $value = trim($value);
            if ((substr($value, 0, 1) === '"' && substr($value, -1) === '"') ||
                (substr($value, 0, 1) === "'" && substr($value, -1) === "'")) {
                $value = substr($value, 1, -1);
            }
            if (!array_key_exists($name, $_SERVER) && !array_key_exists($name, $_ENV)) {
                putenv(sprintf('%s=%s', $name, $value));
                $_ENV[$name] = $value;
                $_SERVER[$name] = $value;
            }
        }
    }
}
load_env(__DIR__ . '/../.env');

// Dynamically resolve APP_URL for the current host and folder (unless explicitly set in .env)
$envAppUrl = trim((string)(getenv('APP_URL') ?: ($_ENV['APP_URL'] ?? '')));
if ($envAppUrl !== '') {
    $resolvedAppUrl = rtrim($envAppUrl, '/');
} else {
    $baseUri = '';
    $docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : false;
    $appRoot = realpath(dirname(__DIR__));
    if ($docRoot && $appRoot) {
        $docRootNorm = rtrim(str_replace('\\', '/', $docRoot), '/');
        $appRootNorm = rtrim(str_replace('\\', '/', $appRoot), '/');
        if (stripos($appRootNorm, $docRootNorm) === 0) {
            $baseUri = substr($appRootNorm, strlen($docRootNorm));
        }
    }
    $baseUri = rtrim($baseUri, '/');
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
        || (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443);
    $scheme = $isHttps ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $resolvedAppUrl = $scheme . '://' . $host . $baseUri;
}

define('APP_NAME', getenv('APP_NAME') ?: 'Arohan Foundation');
define('APP_URL', $resolvedAppUrl);
define('APP_SECRET', getenv('APP_SECRET') ?: 'ArohanSecretKey_2026_!@#Secure'); // Used for HMAC signed cookies
define('APP_LOGO_PATH', 'assets/images/logo/arohan-logo.jpeg'); // Centralized logo path

// Currency Settings
define('APP_CURRENCY', getenv('APP_CURRENCY') ?: 'INR');
define('APP_CURRENCY_SYMBOL', getenv('APP_CURRENCY_SYMBOL') ?: '₹');

// DB Settings
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('DB_PORT') ?: '3307');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');
define('DB_NAME', getenv('DB_NAME') ?: 'ngo_management');
