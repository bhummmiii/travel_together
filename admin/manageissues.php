<?php
require_once 'includes/config.php';
require_admin_login();
$page_title = 'Support Tickets';

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    verify_csrf();
    $pdo->prepare("DELETE FROM tblissues WHERE id=:id")->execute([':id'=>$id]);
    set_flash('success','Ticket deleted.');
    header("Location: manageissues.php"); exit();
}

$filterStatus = htmlspecialchars(trim($_GET['status'] ?? ''), ENT_QUOTES, 'UTF-8');
$where = "WHERE 1=1";
$params = [];
if ($filterStatus) { $where .= " AND Status=:s"; $params[':s']=$filterStatus; }

$page = max(1, intval($_GET['page']??1)); $per=15; $offset=($page-1)*$per;
$total = $pdo->prepare("SELECT COUNT(*) FROM tblissues $where");
$total->execute($params); $total = $total->fetchColumn();
$totalPages = ceil($total/$per);

$stmt = $pdo->prepare("SELECT i.*, u.FullName FROM tblissues i LEFT JOIN tblusers u ON i.UserEmail=u.EmailId $where ORDER BY i.PostingDate DESC LIMIT :lim OFFSET :off");
foreach ($params as $k=>$v) $stmt->bindValue($k,$v);
$stmt->bindValue(':lim',$per,PDO::PARAM_INT); $stmt->bindValue(':off',$offset,PDO::PARAM_INT);
$stmt->execute();
$tickets = $stmt->fetchAll();

include 'includes/header.php';
?>

<?= get_flash() ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0 fw-600"><i class="fas fa-ticket-alt me-2 text-saffron"></i>Support Tickets (<?= $total ?>)</h5>
</div>

<div class="admin-card mb-4">
    <form method="GET" class="row g-3 align-items-end">
        <div class="col-md-6">
            <select class="form-select form-select-sm" name="status">
                <option value="">All Statuses</option>
                <?php foreach (['Open','In Progress','Resolved'] as $s): ?>
                <option value="<?= $s ?>" <?= $filterStatus===$s?'selected':'' ?>><?= $s ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-saffron btn-sm w-100"><i class="fas fa-filter me-1"></i>Filter</button>
            <a href="manageissues.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-times"></i></a>
        </div>
    </form>
</div>

<div class="admin-card">
    <div class="table-responsive">
        <table class="table table-admin table-hover align-middle">
            <thead><tr><th>#</th><th>User</th><th>Issue Category</th><th>Status</th><th>Submitted</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($tickets as $t): ?>
                <?php $badgeMap=['Open'=>'badge-open','In Progress'=>'badge-inprogress','Resolved'=>'badge-resolved']; ?>
                <tr>
                    <td>#<?= $t['id'] ?></td>
                    <td>
                        <div style="font-size:0.82rem;" class="fw-600"><?= e($t['FullName']??'Unknown') ?></div>
                        <div style="font-size:0.75rem; color:var(--text-light);"><?= e($t['UserEmail']) ?></div>
                    </td>
                    <td style="font-size:0.85rem;"><?= e($t['Issue']) ?></td>
                    <td><span class="badge <?= $badgeMap[$t['Status']]??'bg-secondary' ?> px-2 py-1"><?= e($t['Status']) ?></span></td>
                    <td style="font-size:0.78rem;"><?= date('d M Y', strtotime($t['PostingDate'])) ?></td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="updateissue.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-outline-saffron" title="Reply"><i class="fas fa-reply"></i></a>
                            <a href="?delete=<?= $t['id'] ?>&csrf_token=<?= csrf_token() ?>"
                               class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete ticket?')"><i class="fas fa-trash"></i></a>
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
        <li class="page-item <?= $pg===$page?'active':'' ?>"><a class="page-link" href="?<?= http_build_query(array_merge($_GET,['page'=>$pg])) ?>"><?= $pg ?></a></li>
        <?php endfor; ?>
    </ul></nav>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
