<?php
/* ============================================================
   JahanPaiwand (جهان پیوند) — Database Connection
   Now uses environment variables via .env file.
   ============================================================ */

// Load environment and production helpers
require_once __DIR__ . '/../config/security.php';
$env = load_environment();
$GLOBALS['env'] = $env;
register_production_handlers();

// Secure session initialization
secure_session_init();

// Send security headers on every page
send_security_headers();

/**
 * Auto-detect base URL — works on any environment.
 * Strips /admin and /includes from the path automatically.
 */
function base_url($path = '') {
    static $base = null;
    if ($base === null) {
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host     = $_SERVER['HTTP_HOST'];
        $uri      = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
        $uri      = preg_replace('#/(admin|includes)(/.*)?$#', '', $uri);
        $uri      = preg_replace('#/[^/]+\.php$#', '', $uri);
        $base     = $protocol . '://' . $host . rtrim($uri, '/');
    }
    return $base . '/' . ltrim($path, '/');
}

/**
 * Shorthand for asset URLs.
 */
function asset($path) {
    return base_url('assets/' . ltrim($path, '/'));
}

/* ── Database Configuration from Environment ── */
$dbHost = $env['DB_HOST'] ?? 'localhost';
$dbPort = $env['DB_PORT'] ?? '3306';
$dbName = $env['DB_NAME'] ?? 'raham_db';
$dbUser = $env['DB_USER'] ?? 'root';
$dbPass = $env['DB_PASS'] ?? '';

/* ── PDO Connection ── */
try {
    $pdo = new PDO(
        'mysql:host=' . $dbHost . ';port=' . $dbPort . ';dbname=' . $dbName . ';charset=utf8mb4',
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    // In production, log error and show generic message
    if (($env['APP_ENV'] ?? 'production') === 'development') {
        die('<div style="font-family:system-ui,sans-serif;padding:48px;background:#fff0f1;color:#991b1b;border-radius:12px;margin:48px auto;max-width:600px;border-left:5px solid #BD031A">
            <h2 style="margin-bottom:12px">&#9888; Database Connection Error</h2>
            <p>Could not connect to MySQL. Check your database credentials in the <code>.env</code> file and ensure the database exists.</p>
            <p style="margin-top:12px;font-size:.85rem;opacity:.7">' . htmlspecialchars($e->getMessage()) . '</p>
        </div>');
    }
    // Production: log to file, show generic message
    $logDir = __DIR__ . '/../storage/logs';
    if (!is_dir($logDir)) { mkdir($logDir, 0755, true); }
    error_log(date('Y-m-d H:i:s') . ' DB ERROR: ' . $e->getMessage() . PHP_EOL, 3, $logDir . '/error.log');
    http_response_code(500);
    die('<div style="font-family:system-ui,sans-serif;padding:48px;background:#fff0f1;color:#991b1b;border-radius:12px;margin:48px auto;max-width:600px;border-left:5px solid #BD031A">
        <h2 style="margin-bottom:12px">&#9888; Connection Error</h2>
        <p>The website is temporarily unavailable. Please try again later.</p>
    </div>');
}
