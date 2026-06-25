<?php
require_once 'includes/config.php';
require_admin_login();
$page_title = 'Manage Reviews';

// Handle approve/delete
if (isset($_GET['approve'])) {
    $id = intval($_GET['approve']);
    verify_csrf();
    $pdo->prepare("UPDATE tblreviews SET IsApproved=1 WHERE id=:id")->execute([':id'=>$id]);
    set_flash('success','Review approved and published.');
    header("Location: manage-reviews.php"); exit();
}
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    verify_csrf();
    $pdo->prepare("DELETE FROM tblreviews WHERE id=:id")->execute([':id'=>$id]);
    set_flash('success','Review deleted.');
    header("Location: manage-reviews.php"); exit();
}

$stmt = $pdo->query("SELECT r.*, p.PackageName, u.FullName FROM tblreviews r LEFT JOIN tbltourpackages p ON r.PackageId=p.PackageId LEFT JOIN tblusers u ON r.UserEmail=u.EmailId ORDER BY r.PostingDate DESC");
$reviews = $stmt->fetchAll();

include 'includes/header.php';
?>

<?= get_flash() ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0 fw-600"><i class="fas fa-star me-2 text-saffron"></i>Manage Reviews (<?= count($reviews) ?>)</h5>
</div>

<div class="admin-card">
    <?php if (empty($reviews)): ?>
    <p class="text-muted text-center py-4">No reviews yet.</p>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table table-admin table-hover align-middle">
            <thead><tr><th>#</th><th>User</th><th>Package</th><th>Rating</th><th>Review</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($reviews as $r): ?>
                <tr>
                    <td><?= $r['id'] ?></td>
                    <td style="font-size:0.82rem;">
                        <div class="fw-600"><?= e($r['FullName']??'User') ?></div>
                        <div style="font-size:0.72rem; color:var(--text-light);"><?= e($r['UserEmail']) ?></div>
                    </td>
                    <td style="font-size:0.82rem;"><?= e($r['PackageName']??'—') ?></td>
                    <td>
                        <?php for ($s=1;$s<=5;$s++) echo '<i class="' . ($s<=$r['Rating']?'fas':'far') . ' fa-star" style="color:#ffc107; font-size:0.75rem;"></i>'; ?>
                        <div style="font-size:0.75rem;"><?= $r['Rating'] ?>/5</div>
                    </td>
                    <td style="font-size:0.82rem; max-width:200px;">
                        <div style="overflow:hidden; text-overflow:ellipsis; white-space:nowrap;" title="<?= e($r['ReviewText']) ?>">
                            <?= e(substr($r['ReviewText'],0,80)) ?><?= strlen($r['ReviewText'])>80?'...':'' ?>
                        </div>
                    </td>
                    <td style="font-size:0.78rem;"><?= date('d M Y', strtotime($r['PostingDate'])) ?></td>
                    <td>
                        <span class="badge <?= $r['IsApproved']?'bg-success':'bg-warning text-dark' ?>">
                            <?= $r['IsApproved']?'Published':'Pending' ?>
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <?php if (!$r['IsApproved']): ?>
                            <a href="?approve=<?= $r['id'] ?>&csrf_token=<?= csrf_token() ?>"
                               class="btn btn-sm btn-outline-success" title="Approve"><i class="fas fa-check"></i></a>
                            <?php endif; ?>
                            <a href="?delete=<?= $r['id'] ?>&csrf_token=<?= csrf_token() ?>"
                               class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this review?')"><i class="fas fa-trash"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
