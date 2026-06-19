<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'raham_db');

// Auto-detect base URL — works on XAMPP, Laragon, any subfolder
function base_url($path = '') {
    static $base = null;
    if ($base === null) {
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host     = $_SERVER['HTTP_HOST'];
        // Get the script path relative to doc root, strip known sub-paths
        $uri = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
        $uri = preg_replace('#/(admin|includes)(/.*)?$#', '', $uri);
        $uri = preg_replace('#/[^/]+\.php$#', '', $uri);
        $base = $protocol . '://' . $host . rtrim($uri, '/');
    }
    return $base . '/' . ltrim($path, '/');
}

function asset($path) {
    return base_url('assets/' . ltrim($path, '/'));
}

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (PDOException $e) {
    die('<div style="font-family:sans-serif;padding:40px;background:#f8d7da;color:#721c24;border-radius:8px;margin:40px auto;max-width:600px"><h2>Database Connection Error</h2><p>Could not connect to MySQL. Please check your credentials in <code>includes/db.php</code> and make sure the database <strong>' . DB_NAME . '</strong> exists.</p><p><small>' . $e->getMessage() . '</small></p></div>');
}
