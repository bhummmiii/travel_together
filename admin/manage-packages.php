<?php
require_once 'includes/config.php';
require_admin_login();
$page_title = 'Manage Packages';

// Handle delete (soft delete)
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    verify_csrf();
    $pdo->prepare("UPDATE tbltourpackages SET IsActive=0 WHERE PackageId=:id")->execute([':id'=>$id]);
    set_flash('success', 'Package deactivated successfully.');
    header("Location: manage-packages.php"); exit();
}

// Handle toggle active
if (isset($_GET['toggle'])) {
    $id = intval($_GET['toggle']);
    verify_csrf();
    $pdo->prepare("UPDATE tbltourpackages SET IsActive = 1 - IsActive WHERE PackageId=:id")->execute([':id'=>$id]);
    header("Location: manage-packages.php"); exit();
}

// Filters
$q      = htmlspecialchars(trim($_GET['q'] ?? ''), ENT_QUOTES, 'UTF-8');
$type   = htmlspecialchars(trim($_GET['type'] ?? ''), ENT_QUOTES, 'UTF-8');
$region = htmlspecialchars(trim($_GET['region'] ?? ''), ENT_QUOTES, 'UTF-8');
$page   = max(1, intval($_GET['page'] ?? 1));
$per    = 10;
$offset = ($page-1)*$per;

$where  = "WHERE 1=1";
$params = [];
if ($q)      { $where .= " AND (PackageName LIKE :q OR PackageLocation LIKE :q2)"; $params[':q']="%$q%"; $params[':q2']="%$q%"; }
if ($type)   { $where .= " AND PackageType=:type"; $params[':type']=$type; }
if ($region) { $where .= " AND PackageRegion=:region"; $params[':region']=$region; }

$total = $pdo->prepare("SELECT COUNT(*) FROM tbltourpackages $where");
$total->execute($params);
$total = $total->fetchColumn();
$totalPages = ceil($total/$per);

$pkgStmt = $pdo->prepare("SELECT * FROM tbltourpackages $where ORDER BY CreationDate DESC LIMIT :lim OFFSET :off");
foreach ($params as $k=>$v) $pkgStmt->bindValue($k,$v);
$pkgStmt->bindValue(':lim',$per,PDO::PARAM_INT);
$pkgStmt->bindValue(':off',$offset,PDO::PARAM_INT);
$pkgStmt->execute();
$packages = $pkgStmt->fetchAll();

$types   = $pdo->query("SELECT DISTINCT PackageType FROM tbltourpackages ORDER BY PackageType")->fetchAll(PDO::FETCH_COLUMN);
$regions = $pdo->query("SELECT DISTINCT PackageRegion FROM tbltourpackages ORDER BY PackageRegion")->fetchAll(PDO::FETCH_COLUMN);

include 'includes/header.php';
?>

<?= get_flash() ?>
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <h5 class="mb-0 fw-600"><i class="fas fa-suitcase me-2 text-saffron"></i>Manage Packages (<?= $total ?>)</h5>
    <a href="create-package.php" class="btn btn-saffron btn-sm"><i class="fas fa-plus me-1"></i>Add New</a>
</div>

<!-- Filters -->
<div class="admin-card mb-4">
    <form method="GET" class="row g-3 align-items-end">
        <div class="col-md-4">
            <input type="text" class="form-control form-control-sm" name="q" value="<?= e($q) ?>" placeholder="Search name or location...">
        </div>
        <div class="col-md-3">
            <select class="form-select form-select-sm" name="type">
                <option value="">All Types</option>
                <?php foreach ($types as $t): ?><option value="<?= e($t) ?>" <?= $type===$t?'selected':'' ?>><?= e($t) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <select class="form-select form-select-sm" name="region">
                <option value="">All Regions</option>
                <?php foreach ($regions as $r): ?><option value="<?= e($r) ?>" <?= $region===$r?'selected':'' ?>><?= e($r) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-saffron btn-sm w-100"><i class="fas fa-search"></i></button>
            <a href="manage-packages.php" class="btn btn-outline-secondary btn-sm w-100"><i class="fas fa-times"></i></a>
        </div>
    </form>
</div>

<div class="admin-card">
    <div class="table-responsive">
        <table class="table table-admin table-hover align-middle">
            <thead><tr>
                <th>#</th><th>Image</th><th>Package Name</th><th>Type</th><th>Location</th>
                <th>Price</th><th>Status</th><th>Created</th><th style="min-width:160px;">Actions</th>
            </tr></thead>
            <tbody>
                <?php foreach ($packages as $p): ?>
                <tr>
                    <td>#<?= $p['PackageId'] ?></td>
                    <td>
                        <img src="<?= get_destination_image($p['PackageLocation'], 80, 60, $p['PackageId']) ?>"
                             style="width:70px; height:50px; object-fit:cover; border-radius:6px;" alt="">
                    </td>
                    <td>
                        <div class="fw-600" style="font-size:0.88rem;"><?= e($p['PackageName']) ?></div>
                        <div style="font-size:0.75rem; color:var(--text-light);"><?= e($p['PackageDuration']) ?></div>
                    </td>
                    <td><span class="badge" style="background:var(--bg-light); color:var(--india-saffron); font-size:0.75rem;"><?= e($p['PackageType']) ?></span></td>
                    <td style="font-size:0.82rem;"><i class="fas fa-map-marker-alt text-saffron me-1"></i><?= e($p['PackageLocation']) ?></td>
                    <td>
                        <span style="color:var(--india-saffron); font-weight:600;">₹<?= number_format($p['DiscountedPrice'] ?? $p['PackagePrice']) ?></span>
                        <?php if ($p['DiscountedPrice']): ?><del class="text-muted" style="font-size:0.75rem; display:block;">₹<?= number_format($p['PackagePrice']) ?></del><?php endif; ?>
                    </td>
                    <td>
                        <a href="?toggle=<?= $p['PackageId'] ?>&csrf_token=<?= csrf_token() ?>"
                           class="badge <?= $p['IsActive'] ? 'bg-success' : 'bg-danger' ?> text-decoration-none"
                           onclick="return confirm('Toggle status?')"
                           title="Click to toggle">
                            <?= $p['IsActive'] ? 'Active' : 'Inactive' ?>
                        </a>
                    </td>
                    <td style="font-size:0.78rem;"><?= date('d M Y', strtotime($p['CreationDate'])) ?></td>
                    <td>
                        <div class="d-flex gap-1 flex-wrap">
                            <a href="<?= SITE_URL ?>/package-details.php?id=<?= $p['PackageId'] ?>" target="_blank" class="btn btn-sm btn-outline-secondary" title="View"><i class="fas fa-eye"></i></a>
                            <a href="update-package.php?id=<?= $p['PackageId'] ?>" class="btn btn-sm btn-outline-saffron" title="Edit"><i class="fas fa-edit"></i></a>
                            <a href="?delete=<?= $p['PackageId'] ?>&csrf_token=<?= csrf_token() ?>"
                               class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Deactivate this package?')"
                               title="Deactivate"><i class="fas fa-trash"></i></a>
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
