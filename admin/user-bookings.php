<?php
require_once 'includes/config.php';
require_admin_login();
$page_title = 'User Bookings';

$uid = intval($_GET['uid'] ?? 0);
if (!$uid) { header("Location: manage-users.php"); exit(); }

$user = $pdo->prepare("SELECT * FROM tblusers WHERE id=:id");
$user->execute([':id'=>$uid]);
$user = $user->fetch();
if (!$user) { header("Location: manage-users.php"); exit(); }

$bookings = $pdo->prepare("
    SELECT b.*, p.PackageName, p.PackageLocation
    FROM tblbooking b
    LEFT JOIN tbltourpackages p ON b.PackageId=p.PackageId
    WHERE b.UserEmail=:email
    ORDER BY b.RegDate DESC
");
$bookings->execute([':email'=>$user['EmailId']]);
$bookings = $bookings->fetchAll();

include 'includes/header.php';
?>

<?= get_flash() ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0 fw-600"><i class="fas fa-user me-2 text-saffron"></i>Bookings: <?= e($user['FullName']) ?></h5>
    <a href="manage-users.php" class="btn btn-sm btn-outline-saffron"><i class="fas fa-arrow-left me-1"></i>Back</a>
</div>

<!-- User Info Card -->
<div class="admin-card mb-4">
    <div class="row g-3 align-items-center">
        <div class="col-auto">
            <img src="https://ui-avatars.com/api/?name=<?= urlencode($user['FullName']) ?>&background=FF6B00&color=fff&size=64"
                 style="width:64px;height:64px;border-radius:50%;" alt="">
        </div>
        <div class="col">
            <h6 class="mb-0"><?= e($user['FullName']) ?></h6>
            <div style="font-size:0.82rem; color:var(--text-light);"><i class="fas fa-envelope me-1 text-saffron"></i><?= e($user['EmailId']) ?></div>
            <div style="font-size:0.82rem; color:var(--text-light);"><i class="fas fa-phone me-1 text-saffron"></i><?= e($user['MobileNumber']) ?></div>
        </div>
        <div class="col-auto">
            <div class="text-center">
                <div class="fw-700" style="font-size:1.5rem; color:var(--india-saffron);"><?= count($bookings) ?></div>
                <div style="font-size:0.75rem; color:var(--text-light);">Total Bookings</div>
            </div>
        </div>
    </div>
</div>

<div class="admin-card">
    <?php if (empty($bookings)): ?>
    <p class="text-muted text-center py-4">No bookings found for this user.</p>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table table-admin table-hover align-middle">
            <thead><tr><th>#</th><th>Package</th><th>Dates</th><th>Persons</th><th>Amount</th><th>Status</th><th>Booked On</th></tr></thead>
            <tbody>
                <?php foreach ($bookings as $b): ?>
                <?php $labels=[0=>'Pending',1=>'Confirmed',2=>'Cancelled']; $badges=[0=>'badge-pending',1=>'badge-confirmed',2=>'badge-cancelled']; ?>
                <tr>
                    <td>#<?= $b['BookingId'] ?></td>
                    <td><div class="fw-600 mb-1" style="font-size:0.85rem;"><?= e($b['PackageName']??'—') ?></div>
                        <div style="font-size:0.75rem; color:var(--text-light);"><?= e($b['PackageLocation']??'') ?></div></td>
                    <td style="font-size:0.8rem;"><?= e($b['FromDate']) ?> → <?= e($b['ToDate']) ?></td>
                    <td><?= (int)$b['NumberOfPersons'] ?></td>
                    <td class="fw-600" style="color:var(--india-saffron);">₹<?= number_format($b['TotalAmount']) ?></td>
                    <td><span class="badge <?= $badges[$b['status']]??'bg-secondary' ?> px-2"><?= $labels[$b['status']]??'?' ?></span></td>
                    <td style="font-size:0.78rem;"><?= date('d M Y', strtotime($b['RegDate'])) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
