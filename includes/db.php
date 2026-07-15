<?php
/* ============================================================
   JahanPaiwand (جهان پیوند) — Database Connection
   Edit credentials below to match your environment.
   ============================================================ */
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'raham_db');

/**
 * Auto-detect base URL — works on XAMPP, Laragon, any subfolder.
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

/* ── PDO Connection ── */
try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die('<div style="font-family:system-ui,sans-serif;padding:48px;background:#fff0f1;color:#991b1b;border-radius:12px;margin:48px auto;max-width:600px;border-left:5px solid #BD031A">
        <h2 style="margin-bottom:12px">&#9888; Database Connection Error</h2>
        <p>Could not connect to MySQL. Check your credentials in <code>includes/db.php</code> and ensure the database <strong>' . DB_NAME . '</strong> exists.</p>
        <p style="margin-top:12px;font-size:.85rem;opacity:.7">' . htmlspecialchars($e->getMessage()) . '</p>
    </div>');
}
