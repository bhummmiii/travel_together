<?php
require_once 'includes/config.php';
require_admin_login();
$page_title = 'Reply to Ticket';

$id = intval($_GET['id'] ?? 0);
if (!$id) { header("Location: manageissues.php"); exit(); }

$stmt = $pdo->prepare("SELECT i.*, u.FullName FROM tblissues i LEFT JOIN tblusers u ON i.UserEmail=u.EmailId WHERE i.id=:id");
$stmt->execute([':id'=>$id]);
$ticket = $stmt->fetch();
if (!$ticket) { set_flash('danger','Ticket not found.'); header("Location: manageissues.php"); exit(); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $remark = htmlspecialchars(trim($_POST['admin_remark'] ?? ''), ENT_QUOTES, 'UTF-8');
    $status = htmlspecialchars(trim($_POST['status'] ?? ''), ENT_QUOTES, 'UTF-8');
    if (empty($remark)) { set_flash('danger','Please write a reply.'); header("Location: updateissue.php?id=$id"); exit(); }
    $pdo->prepare("UPDATE tblissues SET AdminRemark=:remark, Status=:status WHERE id=:id")
        ->execute([':remark'=>$remark, ':status'=>$status, ':id'=>$id]);
    set_flash('success','Reply saved and ticket updated.');
    header("Location: manageissues.php"); exit();
}

include 'includes/header.php';
?>

<?= get_flash() ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0 fw-600"><i class="fas fa-reply me-2 text-saffron"></i>Reply to Ticket #<?= $id ?></h5>
    <a href="manageissues.php" class="btn btn-sm btn-outline-saffron"><i class="fas fa-arrow-left me-1"></i>Back</a>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="admin-card">
            <div class="card-header-title"><i class="fas fa-info-circle"></i>Ticket Details</div>
            <table class="table table-sm" style="font-size:0.88rem;">
                <tr><td class="text-muted">Ticket ID</td><td><strong>#<?= $ticket['id'] ?></strong></td></tr>
                <tr><td class="text-muted">User</td><td><?= e($ticket['FullName']??'Unknown') ?></td></tr>
                <tr><td class="text-muted">Email</td><td><?= e($ticket['UserEmail']) ?></td></tr>
                <tr><td class="text-muted">Issue</td><td><?= e($ticket['Issue']) ?></td></tr>
                <tr><td class="text-muted">Submitted</td><td><?= date('d M Y, H:i', strtotime($ticket['PostingDate'])) ?></td></tr>
            </table>
            <div class="p-3 rounded" style="background:var(--bg-light);">
                <strong style="font-size:0.82rem;">Description:</strong>
                <p class="mt-1 mb-0" style="font-size:0.85rem; color:var(--text-light);"><?= e($ticket['Description']) ?></p>
            </div>
            <?php if ($ticket['AdminRemark']): ?>
            <div class="mt-3 p-3 rounded" style="background:#d1e7dd; border-left:3px solid var(--india-green);">
                <strong style="font-size:0.82rem; color:var(--india-green);">Previous Reply:</strong>
                <p class="mt-1 mb-0" style="font-size:0.85rem;"><?= e($ticket['AdminRemark']) ?></p>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="admin-card">
            <div class="card-header-title"><i class="fas fa-reply"></i>Write Reply</div>
            <form method="POST">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label">Admin Reply *</label>
                    <textarea class="form-control" name="admin_remark" rows="6" required placeholder="Write your response to the user..."><?= e($ticket['AdminRemark']??'') ?></textarea>
                </div>
                <div class="mb-4">
                    <label class="form-label">Update Status</label>
                    <select class="form-select" name="status">
                        <?php foreach (['Open','In Progress','Resolved'] as $s): ?>
                        <option value="<?= $s ?>" <?= $ticket['Status']===$s?'selected':'' ?>><?= $s ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-saffron w-100">
                    <i class="fas fa-paper-plane me-2"></i>Save Reply & Update Status
                </button>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
