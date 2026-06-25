<?php
require_once 'includes/config.php';
require_admin_login();
$page_title = 'Manage Bookings';

// Handle status update
if (isset($_POST['action']) && $_POST['action'] === 'update_status') {
    verify_csrf();
    $bid    = intval($_POST['booking_id'] ?? 0);
    $status = intval($_POST['status'] ?? 0);
    if ($bid && in_array($status, [0,1,2])) {
        $pdo->prepare("UPDATE tblbooking SET status=:s WHERE BookingId=:id")->execute([':s'=>$status,':id'=>$bid]);
        // Simulate email notification
        $simEmail = '';
        if ($status === 1) {
            $emailStmt = $pdo->prepare("SELECT UserEmail FROM tblbooking WHERE BookingId=:id");
            $emailStmt->execute([':id'=>$bid]);
            $simEmail = $emailStmt->fetchColumn();
            set_flash('success', "Booking #$bid confirmed. Confirmation email simulated to: $simEmail (PHPMailer integration — future scope).");
        } else {
            set_flash('success', "Booking #$bid status updated.");
        }
    }
    header("Location: manage-bookings.php"); exit();
}

// Filters
$filterStatus = isset($_GET['status']) && $_GET['status'] !== '' ? intval($_GET['status']) : null;
$filterPkg    = htmlspecialchars(trim($_GET['pkg'] ?? ''), ENT_QUOTES, 'UTF-8');
$page         = max(1, intval($_GET['page'] ?? 1));
$per          = 15;
$offset       = ($page-1)*$per;

$where  = "WHERE 1=1";
$params = [];
if ($filterStatus !== null) { $where .= " AND b.status=:status"; $params[':status'] = $filterStatus; }
if ($filterPkg)             { $where .= " AND p.PackageName LIKE :pkg"; $params[':pkg'] = "%$filterPkg%"; }

$totalStmt = $pdo->prepare("SELECT COUNT(*) FROM tblbooking b LEFT JOIN tbltourpackages p ON b.PackageId=p.PackageId $where");
$totalStmt->execute($params);
$total = $totalStmt->fetchColumn();
$totalPages = ceil($total/$per);

$stmt = $pdo->prepare("SELECT b.*, p.PackageName, p.PackageLocation, u.FullName 
    FROM tblbooking b 
    LEFT JOIN tbltourpackages p ON b.PackageId=p.PackageId 
    LEFT JOIN tblusers u ON b.UserEmail=u.EmailId 
    $where ORDER BY b.RegDate DESC LIMIT :lim OFFSET :off");
foreach ($params as $k=>$v) $stmt->bindValue($k,$v);
$stmt->bindValue(':lim',$per,PDO::PARAM_INT);
$stmt->bindValue(':off',$offset,PDO::PARAM_INT);
$stmt->execute();
$bookings = $stmt->fetchAll();

include 'includes/header.php';
?>

<?= get_flash() ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0 fw-600"><i class="fas fa-calendar-check me-2 text-saffron"></i>Manage Bookings (<?= $total ?>)</h5>
</div>

<!-- Filter Bar -->
<div class="admin-card mb-4">
    <form method="GET" class="row g-3 align-items-end">
        <div class="col-md-5">
            <input type="text" class="form-control form-control-sm" name="pkg" value="<?= e($filterPkg) ?>" placeholder="Search package name...">
        </div>
        <div class="col-md-4">
            <select class="form-select form-select-sm" name="status">
                <option value="">All Statuses</option>
                <option value="0" <?= $filterStatus===0?'selected':'' ?>>Pending</option>
                <option value="1" <?= $filterStatus===1?'selected':'' ?>>Confirmed</option>
                <option value="2" <?= $filterStatus===2?'selected':'' ?>>Cancelled</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-saffron btn-sm w-100"><i class="fas fa-search me-1"></i>Filter</button>
            <a href="manage-bookings.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-times"></i></a>
        </div>
    </form>
</div>

<div class="admin-card">
    <div class="table-responsive">
        <table class="table table-admin table-hover align-middle">
            <thead><tr>
                <th>#</th><th>User</th><th>Package</th><th>Dates</th><th>Persons</th>
                <th>Amount</th><th>Booked On</th><th>Status</th>
            </tr></thead>
            <tbody>
                <?php foreach ($bookings as $b): ?>
                <tr>
                    <td class="fw-600">#<?= $b['BookingId'] ?></td>
                    <td>
                        <div style="font-size:0.82rem;"><?= e($b['FullName'] ?? 'Unknown') ?></div>
                        <div style="font-size:0.75rem; color:var(--text-light);"><?= e($b['UserEmail']) ?></div>
                    </td>
                    <td>
                        <div style="font-size:0.82rem;" class="fw-600"><?= e($b['PackageName'] ?? '—') ?></div>
                        <div style="font-size:0.75rem; color:var(--text-light);"><i class="fas fa-map-marker-alt me-1 text-saffron"></i><?= e($b['PackageLocation'] ?? '') ?></div>
                    </td>
                    <td style="font-size:0.78rem;">
                        <i class="fas fa-calendar me-1 text-saffron"></i><?= e($b['FromDate']) ?><br>
                        <i class="fas fa-calendar-check me-1 text-saffron"></i><?= e($b['ToDate']) ?>
                    </td>
                    <td class="text-center"><?= (int)$b['NumberOfPersons'] ?></td>
                    <td class="fw-600" style="color:var(--india-saffron);">₹<?= number_format($b['TotalAmount']) ?></td>
                    <td style="font-size:0.78rem;"><?= date('d M Y', strtotime($b['RegDate'])) ?></td>
                    <td>
                        <form method="POST" class="d-flex align-items-center gap-2">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="update_status">
                            <input type="hidden" name="booking_id" value="<?= $b['BookingId'] ?>">
                            <select class="form-select form-select-sm" name="status" style="min-width:120px;" onchange="this.form.submit()">
                                <option value="0" <?= $b['status']==0?'selected':'' ?>>Pending</option>
                                <option value="1" <?= $b['status']==1?'selected':'' ?>>Confirmed</option>
                                <option value="2" <?= $b['status']==2?'selected':'' ?>>Cancelled</option>
                            </select>
                        </form>
                        <?php if ($b['CancelledBy']): ?>
                        <small class="text-muted d-block mt-1">Cancelled by: <?= e($b['CancelledBy']) ?></small>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php if ($totalPages > 1): ?>
    <nav class="mt-3 d-flex justify-content-center">
        <ul class="pagination pagination-sm">
            <?php for ($pg=1; $pg<=$totalPages; $pg++): ?>
            <li class="page-item <?= $pg===$page?'active':'' ?>">
                <a class="page-link" href="?<?= http_build_query(array_merge($_GET,['page'=>$pg])) ?>"><?= $pg ?></a>
            </li>
            <?php endfor; ?>
        </ul>
    </nav>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
