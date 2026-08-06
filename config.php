<?php
declare(strict_types=1);

// native autoloader
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/App/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

// API Constants
define('API_TOKEN', 'ba67df6a-a17c-476f-8e95-bcdb75ed3958');
define('CRM_BASE_URL', 'https://crm.belmar.pro/api/v1/');

// Get real user IP (with fallback for local dev)
function getUserIP(): string {
    $ipSources = [
        'HTTP_CLIENT_IP',
        'HTTP_X_FORWARDED_FOR',
        'HTTP_X_REAL_IP',
        'REMOTE_ADDR'
    ];

    foreach ($ipSources as $source) {
        if (!empty($_SERVER[$source])) {
            $ipList = explode(',', $_SERVER[$source]);
            $ip = trim($ipList[0]);
            if (filter_var($ip, FILTER_VALIDATE_IP)) {
                if ($ip === '127.0.0.1' || $ip === '::1') {
                    return '8.8.8.8';
                }
                return $ip;
            }
        }
    }

    return '8.8.8.8';
}

// Get landing URL from current request
function getLandingUrl(): string {
    $scheme = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http';
    $host   = $_SERVER['HTTP_HOST'] ?? 'localhost';

    return $scheme . '://' . $host;
}