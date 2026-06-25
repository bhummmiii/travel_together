<?php
// ============================================================
// Incredible India TMS — Database Configuration
// ============================================================
session_start();

// Session timeout: 30 minutes
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > 1800) {
    session_unset();
    session_destroy();
    header("Location: /incredible-india-tms/index.php");
    exit();
}
$_SESSION['last_activity'] = time();

// Database credentials
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'incredible_india_tms');

// Site constants
define('SITE_NAME', 'Incredible India TMS');
define('SITE_URL', 'http://localhost/incredible-india-tms');
define('UPLOAD_PATH', __DIR__ . '/../admin/packageimages/');
define('USER_UPLOAD_PATH', __DIR__ . '/../uploads/userprofile/');

// PDO Connection
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    error_log("DB Connection failed: " . $e->getMessage());
    die("Service temporarily unavailable. Please try again later.");
}

// ─── CSRF Token Helpers ───────────────────────────────────────
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

function verify_csrf(): void {
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'])) {
        http_response_code(403);
        die("Invalid CSRF token. Please go back and try again.");
    }
}

// ─── Flash Message Helpers ────────────────────────────────────
function set_flash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): string {
    if (!isset($_SESSION['flash'])) return '';
    $f = $_SESSION['flash'];
    unset($_SESSION['flash']);
    $class = $f['type'] === 'success' ? 'alert-success' : ($f['type'] === 'warning' ? 'alert-warning' : 'alert-danger');
    return '<div class="alert ' . $class . ' alert-dismissible fade show" role="alert">'
        . htmlspecialchars($f['message'])
        . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
}

// ─── Auth Helpers ─────────────────────────────────────────────
function is_user_logged_in(): bool {
    return isset($_SESSION['login']) && !empty($_SESSION['login']);
}

function require_user_login(): void {
    if (!is_user_logged_in()) {
        header("Location: " . SITE_URL . "/index.php?login=1");
        exit();
    }
}

// ─── Sanitize Output ─────────────────────────────────────────
function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

// Error reporting — set to 0 for production
error_reporting(E_ALL);
ini_set('display_errors', 0); // OFF — no raw errors shown to users
ini_set('log_errors', 1);

// Load image helper
require_once __DIR__ . '/image_helper.php';
