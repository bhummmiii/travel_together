<?php
// ============================================================
// Admin Config — Incredible India TMS
// ============================================================
session_start();

// Session timeout: 30 minutes
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > 1800) {
    session_unset();
    session_destroy();
    header("Location: /incredible-india-tms/admin/index.php");
    exit();
}
$_SESSION['last_activity'] = time();

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'incredible_india_tms');
define('SITE_URL', 'http://localhost/incredible-india-tms');
define('ADMIN_URL', SITE_URL . '/admin');

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER, DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    error_log("DB Error: " . $e->getMessage());
    die("Database unavailable.");
}

// ─── Admin Auth ───────────────────────────────────────────────
function require_admin_login(): void {
    if (empty($_SESSION['alogin'])) {
        header("Location: " . ADMIN_URL . "/index.php");
        exit();
    }
}

// ─── CSRF ────────────────────────────────────────────────────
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
        die("Invalid CSRF token.");
    }
}

// ─── Flash Messages ──────────────────────────────────────────
function set_flash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}
function get_flash(): string {
    if (!isset($_SESSION['flash'])) return '';
    $f = $_SESSION['flash'];
    unset($_SESSION['flash']);
    $class = match($f['type']) {
        'success' => 'alert-success',
        'warning' => 'alert-warning',
        default   => 'alert-danger',
    };
    return '<div class="alert ' . $class . ' alert-dismissible fade show py-2">
        ' . htmlspecialchars($f['message'], ENT_QUOTES, 'UTF-8') . '
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>';
}

function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// Load image helper
if (file_exists(__DIR__ . '/../../includes/image_helper.php')) {
    require_once __DIR__ . '/../../includes/image_helper.php';
}
