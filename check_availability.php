<?php
require_once 'includes/config.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['available' => false]);
    exit();
}

// CSRF validation
if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'])) {
    echo json_encode(['available' => false, 'error' => 'Invalid token']);
    exit();
}

$packageId = intval($_POST['package_id'] ?? 0);
$fromDate  = trim($_POST['from_date'] ?? '');
$toDate    = trim($_POST['to_date'] ?? '');

if (!$packageId || empty($fromDate) || empty($toDate)) {
    echo json_encode(['available' => false]);
    exit();
}

// Validate date format
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fromDate) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $toDate)) {
    echo json_encode(['available' => false]);
    exit();
}

// Check for overlapping confirmed bookings (status = 1)
$stmt = $pdo->prepare("
    SELECT COUNT(*) FROM tblbooking
    WHERE PackageId = :pid
      AND status = 1
      AND NOT (ToDate < :from OR FromDate > :to)
");
$stmt->execute([
    ':pid'  => $packageId,
    ':from' => $fromDate,
    ':to'   => $toDate,
]);
$conflicts = $stmt->fetchColumn();

// Also check max persons: sum confirmed bookings for overlapping dates
$sumStmt = $pdo->prepare("
    SELECT COALESCE(SUM(NumberOfPersons), 0) FROM tblbooking
    WHERE PackageId = :pid
      AND status = 1
      AND NOT (ToDate < :from OR FromDate > :to)
");
$sumStmt->execute([':pid' => $packageId, ':from' => $fromDate, ':to' => $toDate]);
$bookedPersons = (int)$sumStmt->fetchColumn();

// Get max capacity
$cap = $pdo->prepare("SELECT MaxPersons FROM tbltourpackages WHERE PackageId = :pid");
$cap->execute([':pid' => $packageId]);
$maxPersons = (int)($cap->fetchColumn() ?: 20);

$available = ($bookedPersons < $maxPersons);

echo json_encode([
    'available' => $available,
    'booked'    => $bookedPersons,
    'capacity'  => $maxPersons,
]);
