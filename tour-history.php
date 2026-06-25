<?php
require_once 'includes/config.php';
require_user_login();
$page_title = 'My Bookings';

// Handle cancellation
if (isset($_POST['action']) && $_POST['action'] === 'cancel') {
    verify_csrf();
    $bid = intval($_POST['booking_id'] ?? 0);
    if ($bid) {
        // Only cancel if it's the user's booking and status is Pending
        $stmt = $pdo->prepare("UPDATE tblbooking SET status=2, CancelledBy='User' WHERE BookingId=:bid AND UserEmail=:email AND status=0");
        $stmt->execute([':bid' => $bid, ':email' => $_SESSION['login']]);
        set_flash('success', 'Booking #' . $bid . ' has been cancelled successfully.');
    }
    header("Location: tour-history.php");
    exit();
}

// Fetch user bookings
$stmt = $pdo->prepare("
    SELECT b.*, p.PackageName, p.PackageLocation, p.PackageDuration, p.PackageType
    FROM tblbooking b
    LEFT JOIN tbltourpackages p ON b.PackageId = p.PackageId
    WHERE b.UserEmail = :email
    ORDER BY b.RegDate DESC
");
$stmt->execute([':email' => $_SESSION['login']]);
$bookings = $stmt->fetchAll();

// Stats
$stats = ['total' => 0, 'confirmed' => 0, 'pending' => 0, 'cancelled' => 0];
foreach ($bookings as $b) {
    $stats['total']++;
    if ($b['status'] == 1) $stats['confirmed']++;
    elseif ($b['status'] == 0) $stats['pending']++;
    else $stats['cancelled']++;
}

include 'includes/header.php';
?>
<div class="breadcrumb-india">
    <div class="container">
        <h1><i class="fas fa-history me-2"></i>My Bookings</h1>
        <nav><ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active">My Bookings</li>
        </ol></nav>
    </div>
</div>

<section class="section-pad">
    <div class="container">
        <?= get_flash() ?>

        <!-- Stats Cards -->
        <div class="row g-3 mb-4">
            <?php $scards = [
                ['Total Bookings', $stats['total'], 'fas fa-suitcase', '#FF6B00'],
                ['Confirmed', $stats['confirmed'], 'fas fa-check-circle', '#138808'],
                ['Pending', $stats['pending'], 'fas fa-clock', '#ffc107'],
                ['Cancelled', $stats['cancelled'], 'fas fa-times-circle', '#dc3545'],
            ];
            foreach ($scards as $sc): ?>
            <div class="col-md-3 col-6 wow fadeInUp">
                <div class="stat-card" style="border-left-color:<?= $sc[3] ?>;">
                    <div class="icon" style="background:<?= $sc[3] ?>;"><i class="<?= $sc[1] > 0 ? $sc[2] : $sc[2] ?>"></i></div>
                    <div><div class="stat-val"><?= $sc[1] ?></div><div class="stat-lbl"><?= $sc[0] ?></div></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Bookings Table -->
        <div class="admin-card wow fadeInUp">
            <div class="card-header-title">
                <i class="fas fa-list"></i>Your Travel History
                <a href="package-list.php" class="btn btn-saffron btn-sm ms-auto">
                    <i class="fas fa-plus me-1"></i>Book New Package
                </a>
            </div>

            <?php if (empty($bookings)): ?>
            <div class="text-center py-5">
                <i class="fas fa-suitcase fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No bookings yet</h5>
                <p class="text-muted mb-4">Start your incredible India journey today!</p>
                <a href="package-list.php" class="btn btn-saffron">Browse Packages</a>
            </div>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-admin table-hover align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Package</th>
                            <th>Destination</th>
                            <th>Travel Dates</th>
                            <th>Persons</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Booked On</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $b): ?>
                        <tr>
                            <td class="fw-600">#<?= $b['BookingId'] ?></td>
                            <td>
                                <a href="package-details.php?id=<?= $b['PackageId'] ?>" class="fw-600 text-dark text-decoration-none">
                                    <?= e($b['PackageName'] ?? 'Deleted Package') ?>
                                </a>
                                <div style="font-size:0.75rem; color:var(--text-light);"><?= e($b['PackageType'] ?? '') ?></div>
                            </td>
                            <td><i class="fas fa-map-marker-alt text-saffron me-1"></i><?= e($b['PackageLocation'] ?? '') ?></td>
                            <td>
                                <div style="font-size:0.82rem;"><?= e($b['FromDate']) ?></div>
                                <div style="font-size:0.75rem; color:var(--text-light);">to <?= e($b['ToDate']) ?></div>
                            </td>
                            <td><i class="fas fa-users text-muted me-1"></i><?= (int)$b['NumberOfPersons'] ?></td>
                            <td class="fw-600" style="color:var(--india-saffron);">₹<?= number_format($b['TotalAmount']) ?></td>
                            <td>
                                <?php
                                $statusMap = [0 => ['Pending','badge-pending'], 1 => ['Confirmed','badge-confirmed'], 2 => ['Cancelled','badge-cancelled']];
                                [$sLabel, $sBadge] = $statusMap[$b['status']] ?? ['Unknown','bg-secondary'];
                                ?>
                                <span class="badge <?= $sBadge ?> px-3 py-2"><?= $sLabel ?></span>
                                <?php if ($b['CancelledBy']): ?>
                                <div style="font-size:0.72rem; color:var(--text-light);">by <?= e($b['CancelledBy']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td style="font-size:0.8rem;"><?= date('d M Y', strtotime($b['RegDate'])) ?></td>
                            <td>
                                <?php if ($b['status'] == 0): ?>
                                <form method="POST" onsubmit="return confirm('Cancel booking #<?= $b['BookingId'] ?>? This cannot be undone.');">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="cancel">
                                    <input type="hidden" name="booking_id" value="<?= $b['BookingId'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Cancel Booking">
                                        <i class="fas fa-times"></i> Cancel
                                    </button>
                                </form>
                                <?php else: ?>
                                <span class="text-muted" style="font-size:0.8rem;">—</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
