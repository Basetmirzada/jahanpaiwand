<?php
/**
 * JahanPaiwand (جهان پیوند) — Health Check Endpoint
 * 
 * Returns JSON with system status for monitoring services.
 * Access: /health.php
 */

declare(strict_types=1);

// Define full health check constant
define('HEALTH_CHECK', true);

require_once __DIR__ . '/includes/db.php';

header('Content-Type: application/json; charset=utf-8');

$startTime = microtime(true);
$status = 'ok';
$checks = [];
$httpCode = 200;

// ── Database Check ──
try {
    $pdo->query('SELECT 1');
    $checks['database'] = [
        'status' => 'ok',
        'message' => 'Database connection successful',
    ];
} catch (Exception $e) {
    $checks['database'] = [
        'status' => 'error',
        'message' => 'Database connection failed: ' . $e->getMessage(),
    ];
    $status = 'degraded';
    $httpCode = 503;
}

// ── Upload Directory Check ──
$uploadDir = __DIR__ . '/uploads';
$checks['uploads'] = [
    'status' => is_dir($uploadDir) && is_writable($uploadDir) ? 'ok' : 'error',
    'message' => is_dir($uploadDir) 
        ? (is_writable($uploadDir) ? 'Upload directory exists and is writable' : 'Upload directory is not writable')
        : 'Upload directory does not exist',
];
if ($checks['uploads']['status'] !== 'ok') {
    $status = 'degraded';
}

// ── Storage Directory Check ──
$logDir = __DIR__ . '/storage/logs';
$checks['storage'] = [
    'status' => is_dir($logDir) && is_writable($logDir) ? 'ok' : 'warning',
    'message' => is_dir($logDir) 
        ? (is_writable($logDir) ? 'Storage directory exists and is writable' : 'Storage directory is not writable') 
        : 'Storage directory does not exist (will be created on first access)',
];

// ── PHP Version Check ──
$phpVersion = PHP_VERSION;
$checks['php'] = [
    'status' => version_compare($phpVersion, '8.0.0', '>=') ? 'ok' : 'warning',
    'message' => "PHP version: $phpVersion",
];

// ── Required Extensions ──
$requiredExts = ['pdo', 'pdo_mysql', 'mbstring', 'json', 'session', 'fileinfo'];
$missingExts = [];
foreach ($requiredExts as $ext) {
    if (!extension_loaded($ext)) {
        $missingExts[] = $ext;
    }
}
$checks['extensions'] = [
    'status' => empty($missingExts) ? 'ok' : 'error',
    'message' => empty($missingExts) 
        ? 'All required PHP extensions are loaded' 
        : 'Missing extensions: ' . implode(', ', $missingExts),
];
if (!empty($missingExts)) {
    $status = 'degraded';
    $httpCode = 503;
}

// ── .env File Check ──
$envPath = __DIR__ . '/.env';
$checks['env'] = [
    'status' => file_exists($envPath) ? 'ok' : 'warning',
    'message' => file_exists($envPath) 
        ? '.env file exists' 
        : '.env file not found (using defaults or environment variables)',
];

// ── Response Time ──
$responseTime = round((microtime(true) - $startTime) * 1000, 2);

// ── Build Response ──
$response = [
    'status' => $status,
    'timestamp' => date('c'),
    'uptime' => [
        'response_time_ms' => $responseTime,
    ],
    'checks' => $checks,
    'application' => [
        'name' => 'JahanPaiwand Immigration',
        'version' => '3.0',
        'environment' => $env['APP_ENV'] ?? 'production',
    ],
];

http_response_code($httpCode);
echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
