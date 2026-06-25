<?php
require_once 'includes/config.php';
require_admin_login();
$page_title = 'Manage Users';

// Handle delete
if (isset($_GET['delete'])) {
    $uid = intval($_GET['delete']);
    verify_csrf();
    // Check active bookings
    $active = $pdo->prepare("SELECT COUNT(*) FROM tblbooking WHERE UserEmail=(SELECT EmailId FROM tblusers WHERE id=:id) AND status IN (0,1)");
    $active->execute([':id'=>$uid]);
    if ($active->fetchColumn() > 0) {
        set_flash('danger','Cannot delete user with active/pending bookings.');
    } else {
        $pdo->prepare("DELETE FROM tblusers WHERE id=:id")->execute([':id'=>$uid]);
        set_flash('success','User deleted successfully.');
    }
    header("Location: manage-users.php"); exit();
}

$q      = htmlspecialchars(trim($_GET['q'] ?? ''), ENT_QUOTES, 'UTF-8');
$page   = max(1, intval($_GET['page'] ?? 1));
$per    = 15;
$offset = ($page-1)*$per;

$where = "WHERE 1=1";
$params = [];
if ($q) { $where .= " AND (FullName LIKE :q OR EmailId LIKE :q2)"; $params[':q']="%$q%"; $params[':q2']="%$q%"; }

$total = $pdo->prepare("SELECT COUNT(*) FROM tblusers $where");
$total->execute($params);
$total = $total->fetchColumn();
$totalPages = ceil($total/$per);

$stmt = $pdo->prepare("
    SELECT u.*, (SELECT COUNT(*) FROM tblbooking b WHERE b.UserEmail=u.EmailId) AS totalBookings
    FROM tblusers u $where ORDER BY u.RegDate DESC LIMIT :lim OFFSET :off
");
foreach ($params as $k=>$v) $stmt->bindValue($k,$v);
$stmt->bindValue(':lim',$per,PDO::PARAM_INT);
$stmt->bindValue(':off',$offset,PDO::PARAM_INT);
$stmt->execute();
$users = $stmt->fetchAll();

include 'includes/header.php';
?>

<?= get_flash() ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0 fw-600"><i class="fas fa-users me-2 text-saffron"></i>Manage Users (<?= $total ?>)</h5>
</div>

<div class="admin-card mb-4">
    <form method="GET" class="row g-3 align-items-end">
        <div class="col-md-8">
            <input type="text" class="form-control form-control-sm" name="q" value="<?= e($q) ?>" placeholder="Search by name or email...">
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-saffron btn-sm w-100"><i class="fas fa-search me-1"></i>Search</button>
            <a href="manage-users.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-times"></i></a>
        </div>
    </form>
</div>

<div class="admin-card">
    <div class="table-responsive">
        <table class="table table-admin table-hover align-middle">
            <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Mobile</th><th>Bookings</th><th>Registered</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= $u['id'] ?></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <img src="https://ui-avatars.com/api/?name=<?= urlencode($u['FullName']) ?>&background=FF6B00&color=fff&size=36"
                                 style="width:36px; height:36px; border-radius:50%;" alt="">
                            <div class="fw-600" style="font-size:0.88rem;"><?= e($u['FullName']) ?></div>
                        </div>
                    </td>
                    <td style="font-size:0.82rem;"><?= e($u['EmailId']) ?></td>
                    <td><?= e($u['MobileNumber']) ?></td>
                    <td>
                        <a href="user-bookings.php?uid=<?= $u['id'] ?>" class="badge bg-primary text-decoration-none">
                            <?= $u['totalBookings'] ?> bookings
                        </a>
                    </td>
                    <td style="font-size:0.8rem;"><?= date('d M Y', strtotime($u['RegDate'])) ?></td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="user-bookings.php?uid=<?= $u['id'] ?>" class="btn btn-sm btn-outline-saffron" title="View Bookings"><i class="fas fa-list"></i></a>
                            <a href="?delete=<?= $u['id'] ?>&csrf_token=<?= csrf_token() ?>"
                               class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Delete user <?= e(addslashes($u['FullName'])) ?>? This cannot be undone.')"
                               title="Delete"><i class="fas fa-trash"></i></a>
                        </div>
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
