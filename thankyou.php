<?php
require_once 'includes/config.php';
require_user_login();
$page_title = 'Booking Confirmed';

$bid = intval($_GET['bid'] ?? 0);
$booking = null;
if ($bid) {
    $stmt = $pdo->prepare("SELECT b.*, p.PackageName, p.PackageLocation, p.PackageDuration, p.PackageImage
        FROM tblbooking b
        LEFT JOIN tbltourpackages p ON b.PackageId = p.PackageId
        WHERE b.BookingId = :bid AND b.UserEmail = :email");
    $stmt->execute([':bid' => $bid, ':email' => $_SESSION['login']]);
    $booking = $stmt->fetch();
}

include 'includes/header.php';
?>
<div class="breadcrumb-india">
    <div class="container">
        <h1>Booking Confirmed!</h1>
        <nav><ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active">Thank You</li>
        </ol></nav>
    </div>
</div>

<section class="section-pad">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="text-center mb-5 wow fadeInDown">
                    <div style="width:90px; height:90px; background:linear-gradient(135deg, var(--india-green), #1aad0a); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 20px; font-size:2.5rem; color:#fff;">
                        <i class="fas fa-check"></i>
                    </div>
                    <h2 style="color:var(--india-green);">Booking Confirmed!</h2>
                    <p class="text-muted">Thank you for booking with Incredible India TMS. Your adventure awaits!</p>
                </div>

                <?php if ($booking): ?>
                <div class="admin-card wow fadeInUp">
                    <div class="card-header-title"><i class="fas fa-receipt"></i>Booking Summary</div>
                    <table class="table" style="font-size:0.9rem;">
                        <tr><td class="text-muted" style="width:45%;">Booking ID</td><td class="fw-600">#<?= $booking['BookingId'] ?></td></tr>
                        <tr><td class="text-muted">Package</td><td class="fw-600"><?= e($booking['PackageName']) ?></td></tr>
                        <tr><td class="text-muted">Destination</td><td><?= e($booking['PackageLocation'] ?? '') ?></td></tr>
                        <tr><td class="text-muted">Duration</td><td><?= e($booking['PackageDuration'] ?? '') ?></td></tr>
                        <tr><td class="text-muted">Check-in</td><td><?= e($booking['FromDate']) ?></td></tr>
                        <tr><td class="text-muted">Check-out</td><td><?= e($booking['ToDate']) ?></td></tr>
                        <tr><td class="text-muted">Persons</td><td><?= (int)$booking['NumberOfPersons'] ?></td></tr>
                        <tr>
                            <td class="text-muted">Total Amount</td>
                            <td class="fw-700" style="font-size:1.1rem; color:var(--india-saffron);">₹<?= number_format($booking['TotalAmount']) ?></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Status</td>
                            <td><span class="badge badge-pending px-3 py-2">Pending Confirmation</span></td>
                        </tr>
                    </table>
                    <div class="alert alert-info mt-3" style="font-size:0.85rem;">
                        <i class="fas fa-info-circle me-2"></i>
                        Our team will confirm your booking within 24 hours. A confirmation will be sent to <strong><?= e($_SESSION['login']) ?></strong>.
                    </div>
                </div>
                <?php endif; ?>

                <div class="d-flex gap-3 justify-content-center mt-4 flex-wrap wow fadeInUp">
                    <a href="tour-history.php" class="btn btn-saffron">
                        <i class="fas fa-history me-2"></i>View My Bookings
                    </a>
                    <a href="package-list.php" class="btn btn-outline-saffron">
                        <i class="fas fa-search me-2"></i>Browse More Packages
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
