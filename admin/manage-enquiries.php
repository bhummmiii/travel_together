<?php
require_once 'includes/config.php';
require_admin_login();
$page_title = 'Manage Enquiries';

// Handle mark reviewed
if (isset($_GET['reviewed'])) {
    $id = intval($_GET['reviewed']);
    verify_csrf();
    $pdo->prepare("UPDATE tblenquiry SET Status=1 WHERE id=:id")->execute([':id'=>$id]);
    set_flash('success','Enquiry marked as reviewed.');
    header("Location: manage-enquiries.php"); exit();
}
// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    verify_csrf();
    $pdo->prepare("DELETE FROM tblenquiry WHERE id=:id")->execute([':id'=>$id]);
    set_flash('success','Enquiry deleted.');
    header("Location: manage-enquiries.php"); exit();
}

$page = max(1, intval($_GET['page']??1));
$per = 15; $offset = ($page-1)*$per;
$total = $pdo->query("SELECT COUNT(*) FROM tblenquiry")->fetchColumn();
$totalPages = ceil($total/$per);

$stmt = $pdo->prepare("SELECT * FROM tblenquiry ORDER BY PostingDate DESC LIMIT :lim OFFSET :off");
$stmt->bindValue(':lim',$per,PDO::PARAM_INT); $stmt->bindValue(':off',$offset,PDO::PARAM_INT);
$stmt->execute();
$enquiries = $stmt->fetchAll();

$viewEnq = null;
if (isset($_GET['view'])) {
    $vid = intval($_GET['view']);
    $vs = $pdo->prepare("SELECT * FROM tblenquiry WHERE id=:id");
    $vs->execute([':id'=>$vid]);
    $viewEnq = $vs->fetch();
}

include 'includes/header.php';
?>

<?= get_flash() ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0 fw-600"><i class="fas fa-headset me-2 text-saffron"></i>Enquiries (<?= $total ?>)</h5>
</div>

<?php if ($viewEnq): ?>
<div class="admin-card mb-4" style="border-left:4px solid var(--india-saffron);">
    <div class="card-header-title"><i class="fas fa-eye"></i>Enquiry from <?= e($viewEnq['FullName']) ?></div>
    <div class="row g-2" style="font-size:0.88rem;">
        <div class="col-md-6"><strong>Email:</strong> <?= e($viewEnq['EmailId']) ?></div>
        <div class="col-md-6"><strong>Mobile:</strong> <?= e($viewEnq['MobileNumber']) ?></div>
        <div class="col-md-6"><strong>Subject:</strong> <?= e($viewEnq['Subject']) ?></div>
        <div class="col-md-6"><strong>Date:</strong> <?= date('d M Y, H:i', strtotime($viewEnq['PostingDate'])) ?></div>
        <div class="col-12"><strong>Description:</strong><p class="mt-1 text-muted"><?= e($viewEnq['Description']) ?></p></div>
    </div>
    <a href="manage-enquiries.php" class="btn btn-sm btn-outline-saffron mt-2"><i class="fas fa-arrow-left me-1"></i>Back to List</a>
</div>
<?php endif; ?>

<div class="admin-card">
    <div class="table-responsive">
        <table class="table table-admin table-hover align-middle">
            <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Subject</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($enquiries as $eq): ?>
                <tr>
                    <td><?= $eq['id'] ?></td>
                    <td class="fw-600" style="font-size:0.85rem;"><?= e($eq['FullName']) ?></td>
                    <td style="font-size:0.82rem;"><?= e($eq['EmailId']) ?></td>
                    <td style="font-size:0.82rem;"><?= e($eq['Subject']) ?></td>
                    <td style="font-size:0.78rem;"><?= date('d M Y', strtotime($eq['PostingDate'])) ?></td>
                    <td><span class="badge <?= $eq['Status']?'bg-success':'badge-open' ?>"><?= $eq['Status']?'Reviewed':'New' ?></span></td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="?view=<?= $eq['id'] ?>" class="btn btn-sm btn-outline-secondary" title="View"><i class="fas fa-eye"></i></a>
                            <?php if (!$eq['Status']): ?>
                            <a href="?reviewed=<?= $eq['id'] ?>&csrf_token=<?= csrf_token() ?>" class="btn btn-sm btn-outline-success" title="Mark Reviewed"><i class="fas fa-check"></i></a>
                            <?php endif; ?>
                            <a href="?delete=<?= $eq['id'] ?>&csrf_token=<?= csrf_token() ?>"
                               class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete enquiry?')"><i class="fas fa-trash"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php if ($totalPages > 1): ?>
    <nav class="mt-3 d-flex justify-content-center"><ul class="pagination pagination-sm">
        <?php for ($pg=1; $pg<=$totalPages; $pg++): ?>
        <li class="page-item <?= $pg===$page?'active':'' ?>"><a class="page-link" href="?page=<?= $pg ?>"><?= $pg ?></a></li>
        <?php endfor; ?>
    </ul></nav>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
