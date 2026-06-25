<?php
require_once 'includes/config.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error']);
    exit();
}

// CSRF check
if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'])) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid token']);
    exit();
}

if (!is_user_logged_in()) {
    echo json_encode(['status' => 'login']);
    exit();
}

$packageId = intval($_POST['package_id'] ?? 0);
if (!$packageId) {
    echo json_encode(['status' => 'error']);
    exit();
}

// Check if already in wishlist
$chk = $pdo->prepare("SELECT id FROM tblwishlist WHERE UserEmail = :e AND PackageId = :pid");
$chk->execute([':e' => $_SESSION['login'], ':pid' => $packageId]);
$existing = $chk->fetch();

if ($existing) {
    // Remove from wishlist
    $del = $pdo->prepare("DELETE FROM tblwishlist WHERE UserEmail = :e AND PackageId = :pid");
    $del->execute([':e' => $_SESSION['login'], ':pid' => $packageId]);
    echo json_encode(['status' => 'removed']);
} else {
    // Add to wishlist
    $ins = $pdo->prepare("INSERT INTO tblwishlist (UserEmail, PackageId) VALUES (:e, :pid)");
    $ins->execute([':e' => $_SESSION['login'], ':pid' => $packageId]);
    echo json_encode(['status' => 'added']);
}
