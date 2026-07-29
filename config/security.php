<?php
/**
 * JahanPaiwand (جهان پیوند) — Security & Production Helpers
 * 
 * Centralized security functions: CSRF, rate limiting, input validation,
 * output sanitization, session hardening, and security headers.
 */

declare(strict_types=1);

// ──────────────────────────────────────────────────────────
// CSRF PROTECTION
// ──────────────────────────────────────────────────────────

/**
 * Generate a CSRF token and store it in the session.
 * Uses base64-encoded random bytes for strong entropy.
 */
function csrf_token(): string {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (empty($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf_token'];
}

/**
 * Render a hidden CSRF input field.
 */
function csrf_field(): string {
    return '<input type="hidden" name="_csrf_token" value="' . csrf_token() . '">';
}

/**
 * Validate a CSRF token from the request (POST/GET).
 * Destroys session and returns 403 on failure.
 */
function csrf_verify(): bool {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $token = $_POST['_csrf_token'] ?? $_GET['_csrf_token'] ?? '';
    if (empty($token) || empty($_SESSION['_csrf_token'])) {
        http_response_code(403);
        die('Security violation: missing CSRF token.');
    }
    if (!hash_equals($_SESSION['_csrf_token'], $token)) {
        http_response_code(403);
        die('Security violation: invalid CSRF token.');
    }
    // Regenerate token after successful verification to prevent replay attacks
    unset($_SESSION['_csrf_token']);
    csrf_token(); // generate new one
    return true;
}

// ──────────────────────────────────────────────────────────
// RATE LIMITING
// ──────────────────────────────────────────────────────────

/**
 * Rate limit a specific action by IP address.
 * 
 * @param string $action  Unique action name (e.g., 'login', 'contact')
 * @param int    $max     Max attempts allowed
 * @param int    $window  Time window in seconds
 * @return bool           True if allowed, false if rate limited
 */
function rate_limit_check(string $action, int $max = 5, int $window = 300): bool {
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $key = '_rl_' . $action . '_' . md5($ip);
    
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    $now = time();
    $attempts = $_SESSION[$key] ?? [];
    
    // Remove expired attempts
    $attempts = array_filter($attempts, fn(int $t): bool => $t > ($now - $window));
    
    if (count($attempts) >= $max) {
        return false;
    }
    
    $attempts[] = $now;
    $_SESSION[$key] = $attempts;
    return true;
}

/**
 * Get remaining attempts for a rate-limited action.
 */
function rate_limit_remaining(string $action, int $max = 5, int $window = 300): int {
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $key = '_rl_' . $action . '_' . md5($ip);
    
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    $now = time();
    $attempts = $_SESSION[$key] ?? [];
    $attempts = array_filter($attempts, fn(int $t): bool => $t > ($now - $window));
    
    return max(0, $max - count($attempts));
}

// ──────────────────────────────────────────────────────────
// INPUT VALIDATION & SANITIZATION
// ──────────────────────────────────────────────────────────

/**
 * Validate and sanitize a string input.
 */
function sanitize_input(string $input, int $maxLength = 1000): string {
    $input = trim($input);
    $input = strip_tags($input);
    $input = htmlspecialchars($input, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    return mb_substr($input, 0, $maxLength);
}

/**
 * Validate email address.
 */
function validate_email(string $email): bool {
    $email = trim($email);
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false
        && mb_strlen($email) <= 254;
}

/**
 * Validate a URL.
 */
function validate_url(string $url, array $allowedSchemes = ['http', 'https']): bool {
    $url = trim($url);
    $parsed = parse_url($url);
    if ($parsed === false || !isset($parsed['scheme'])) {
        return false;
    }
    return in_array(strtolower($parsed['scheme']), $allowedSchemes, true);
}

/**
 * Sanitize a filename to prevent path traversal.
 */
function sanitize_filename(string $filename): string {
    // Remove path components
    $filename = basename($filename);
    // Remove special characters
    $filename = preg_replace('/[^\w\-\.]/u', '_', $filename);
    // Limit length
    return mb_substr($filename, 0, 200);
}

// ──────────────────────────────────────────────────────────
// SESSION HARDENING
// ──────────────────────────────────────────────────────────

/**
 * Initialize secure session settings.
 * Call this before session_start() in each entry point.
 */
function secure_session_init(): void {
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    
    // Use secure session cookie settings
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');
    ini_set('session.use_trans_sid', '0');
    ini_set('session.entropy_file', '/dev/urandom');
    ini_set('session.hash_function', 'sha256');
    ini_set('session.sid_length', '48');
    ini_set('session.sid_bits_per_character', '6');
    
    // Set secure cookie if HTTPS
    if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        ini_set('session.cookie_secure', '1');
    }
    
    // Set cookie lifetime (default 2 hours)
    $lifetime = (int)($GLOBALS['env']['SESSION_LIFETIME'] ?? 7200);
    ini_set('session.gc_maxlifetime', (string)$lifetime);
    ini_set('session.cookie_lifetime', (string)$lifetime);
}

/**
 * Regenerate session ID to prevent session fixation.
 * Call after login/login and periodically.
 */
function session_regenerate(): void {
    if (session_status() === PHP_SESSION_ACTIVE) {
        // Keep session data but get a new ID
        session_regenerate_id(true);
    }
}

/**
 * Destroy session securely.
 */
function secure_session_destroy(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    // Clear all session variables
    $_SESSION = [];
    
    // Delete session cookie
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'] ?? false,
            $params['httponly'] ?? true
        );
    }
    
    session_destroy();
}

// ──────────────────────────────────────────────────────────
// FILE UPLOAD SECURITY
// ──────────────────────────────────────────────────────────

/**
 * Validated allowed MIME types for uploads.
 */
const ALLOWED_IMAGE_TYPES = [
    'image/jpeg'      => 'jpg',
    'image/png'       => 'png',
    'image/gif'       => 'gif',
    'image/webp'      => 'webp',
    'image/svg+xml'   => 'svg',
];

const MAX_UPLOAD_SIZE = 5 * 1024 * 1024; // 5 MB

/**
 * Validate and handle a file upload securely.
 * 
 * @param array  $file     $_FILES element
 * @param string $prefix   Prefix for generated filename
 * @param string $uploadDir  Absolute path to upload directory
 * @return string|array    Filename on success, or ['error' => 'msg'] on failure
 */
function secure_upload(array $file, string $prefix, string $uploadDir) {
    if (empty($file['name'])) {
        return '';
    }
    
    // Validate upload error code
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors = [
            UPLOAD_ERR_INI_SIZE   => 'File exceeds server size limit.',
            UPLOAD_ERR_FORM_SIZE  => 'File exceeds form size limit.',
            UPLOAD_ERR_PARTIAL    => 'File was only partially uploaded.',
            UPLOAD_ERR_NO_FILE    => 'No file was uploaded.',
            UPLOAD_ERR_NO_TMP_DIR => 'Server configuration error: missing temp directory.',
            UPLOAD_ERR_CANT_WRITE => 'Server error: failed to write file.',
        ];
        return ['error' => $errors[$file['error']] ?? 'Unknown upload error.'];
    }
    
    // Validate MIME type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!array_key_exists($mime, ALLOWED_IMAGE_TYPES)) {
        return ['error' => 'Invalid file type. Allowed: JPG, PNG, GIF, WEBP, SVG.'];
    }
    
    // Validate file extension matches MIME
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $expectedExt = ALLOWED_IMAGE_TYPES[$mime];
    if ($ext !== $expectedExt && $mime !== 'image/svg+xml') {
        // Allow mismatch for SVG since extension varies
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'], true)) {
            return ['error' => 'File extension does not match file type.'];
        }
    }
    
    // Validate file size
    if ($file['size'] > MAX_UPLOAD_SIZE) {
        return ['error' => 'File too large (max 5 MB).'];
    }
    
    // Validate image size/reality (skip SVG)
    if ($mime !== 'image/svg+xml') {
        $imgInfo = getimagesize($file['tmp_name']);
        if ($imgInfo === false) {
            return ['error' => 'File is not a valid image.'];
        }
    }
    
    // Generate secure random filename
    $ext = $expectedExt;
    if ($mime === 'image/svg+xml') {
        $ext = $ext ?: 'svg';
    }
    if ($mime === 'image/jpeg') {
        $ext = 'jpg'; // normalize
    }
    $filename = $prefix . '_' . time() . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
    
    // Ensure upload directory exists
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    // Move file
    $destPath = rtrim($uploadDir, '/\\') . DIRECTORY_SEPARATOR . $filename;
    if (!move_uploaded_file($file['tmp_name'], $destPath)) {
        return ['error' => 'Upload failed. Check folder permissions.'];
    }
    
    return $filename;
}

/**
 * Delete an uploaded file safely.
 */
function secure_delete_upload(?string $filename, string $uploadDir): void {
    if (empty($filename)) {
        return;
    }
    $path = rtrim($uploadDir, '/\\') . DIRECTORY_SEPARATOR . basename($filename);
    if (file_exists($path)) {
        @unlink($path);
    }
}

// ──────────────────────────────────────────────────────────
// OUTPUT / RESPONSE HELPERS
// ──────────────────────────────────────────────────────────

/**
 * Send standard security headers.
 */
function send_security_headers(): void {
    // Prevent MIME-type sniffing
    header('X-Content-Type-Options: nosniff');
    
    // Prevent clickjacking
    header('X-Frame-Options: SAMEORIGIN');
    
    // Enable XSS filter in older browsers
    header('X-XSS-Protection: 1; mode=block');
    
    // Referrer policy
    header('Referrer-Policy: strict-origin-when-cross-origin');
    
    // Permissions policy
    header('Permissions-Policy: geolocation=(), microphone=(), camera=(), payment=(), usb=(), magnetometer=(), accelerometer=()');
    
    // Content Security Policy
    header("Content-Security-Policy: default-src 'self'; script-src 'self' https://fonts.googleapis.com; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://fonts.gstatic.com; img-src 'self' data:; font-src 'self' https://fonts.gstatic.com; connect-src 'self'; frame-ancestors 'self'; form-action 'self'");
    
    // Strict Transport Security (only on HTTPS)
    if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains; preload');
    }
}

/**
 * JSON response helper.
 */
function json_response(mixed $data, int $statusCode = 200): never {
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    exit;
}

/**
 * Redirect with a flash message.
 */
function safe_redirect(string $url, ?string $flashMessage = null): never {
    if ($flashMessage !== null) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['_flash'] = $flashMessage;
    }
    header('Location: ' . $url);
    exit;
}

// ──────────────────────────────────────────────────────────
// ENVIRONMENT CONFIGURATION
// ──────────────────────────────────────────────────────────

/**
 * Load environment variables from .env file.
 */
function load_environment(string $path = null): array {
    $env = [];
    
    // Default path
    if ($path === null) {
        $path = dirname(__DIR__) . '/.env';
    }
    
    // Try loading from .env
    if (file_exists($path)) {
        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $line = trim($line);
            // Skip comments
            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }
            if (str_contains($line, '=')) {
                [$key, $value] = explode('=', $line, 2);
                $key = trim($key);
                $value = trim($value);
                // Remove surrounding quotes
                if ((str_starts_with($value, '"') && str_ends_with($value, '"')) ||
                    (str_starts_with($value, "'") && str_ends_with($value, "'"))) {
                    $value = substr($value, 1, -1);
                }
                $env[$key] = $value;
            }
        }
    }
    
    // Override with actual environment variables
    // On production, use real env vars instead of .env file
    foreach ($env as $key => $value) {
        $realValue = getenv($key);
        if ($realValue !== false) {
            $env[$key] = $realValue;
        }
    }
    
    return $env;
}

/**
 * Get an environment variable with a default fallback.
 */
function env(string $key, mixed $default = null): mixed {
    global $env;
    $env = $env ?? load_environment();
    return $env[$key] ?? $default;
}
