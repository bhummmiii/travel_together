<?php
require_once 'includes/config.php';
$page_title = 'Tour Packages';

// ─── Filter inputs (sanitized) ───────────────────────────────
$q       = trim(htmlspecialchars($_GET['q'] ?? '', ENT_QUOTES, 'UTF-8'));
$type    = trim(htmlspecialchars($_GET['type'] ?? '', ENT_QUOTES, 'UTF-8'));
$region  = trim(htmlspecialchars($_GET['region'] ?? '', ENT_QUOTES, 'UTF-8'));
$min     = max(0, intval($_GET['min'] ?? 0));
$max     = max(0, intval($_GET['max'] ?? 200000));
$sort    = in_array($_GET['sort'] ?? '', ['price_asc','price_desc','newest']) ? $_GET['sort'] : 'newest';
$page    = max(1, intval($_GET['page'] ?? 1));
$per_page = 6;
$offset  = ($page - 1) * $per_page;

// ─── Build WHERE clause ──────────────────────────────────────
$where  = "WHERE IsActive = 1";
$params = [];
if ($q) { $where .= " AND (PackageName LIKE :q OR PackageLocation LIKE :q2)"; $params[':q'] = "%$q%"; $params[':q2'] = "%$q%"; }
if ($type)   { $where .= " AND PackageType = :type";     $params[':type'] = $type; }
if ($region) { $where .= " AND PackageRegion = :region"; $params[':region'] = $region; }
if ($max > 0) { $where .= " AND PackagePrice BETWEEN :min AND :max"; $params[':min'] = $min; $params[':max'] = $max; }

$order = match($sort) {
    'price_asc'  => 'ORDER BY PackagePrice ASC',
    'price_desc' => 'ORDER BY PackagePrice DESC',
    default      => 'ORDER BY CreationDate DESC',
};

// Count total
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM tbltourpackages $where");
$countStmt->execute($params);
$totalPackages = $countStmt->fetchColumn();
$totalPages = ceil($totalPackages / $per_page);

// Fetch packages
$pkgStmt = $pdo->prepare("SELECT * FROM tbltourpackages $where $order LIMIT :limit OFFSET :offset");
foreach ($params as $k => $v) $pkgStmt->bindValue($k, $v);
$pkgStmt->bindValue(':limit', $per_page, PDO::PARAM_INT);
$pkgStmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$pkgStmt->execute();
$packages = $pkgStmt->fetchAll();

// Wishlist for user
$userWishlist = [];
if (is_user_logged_in()) {
    $ws = $pdo->prepare("SELECT PackageId FROM tblwishlist WHERE UserEmail = :e");
    $ws->execute([':e' => $_SESSION['login']]);
    $userWishlist = array_column($ws->fetchAll(), 'PackageId');
}

// All types & regions for filter dropdowns
$types   = $pdo->query("SELECT DISTINCT PackageType FROM tbltourpackages WHERE IsActive=1 ORDER BY PackageType")->fetchAll(PDO::FETCH_COLUMN);
$regions = $pdo->query("SELECT DISTINCT PackageRegion FROM tbltourpackages WHERE IsActive=1 ORDER BY PackageRegion")->fetchAll(PDO::FETCH_COLUMN);

include 'includes/header.php';
?>

<!-- Breadcrumb -->
<div class="breadcrumb-india">
    <div class="container">
        <h1><i class="fas fa-suitcase me-2"></i>Tour Packages</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active">Packages</li>
            </ol>
        </nav>
    </div>
</div>

<section class="section-pad">
    <div class="container">
        <div class="row g-4">
            <!-- ─── Filter Sidebar ─── -->
            <div class="col-lg-3">
                <div class="filter-sidebar">
                    <h5 class="mb-4" style="color:var(--india-saffron);"><i class="fas fa-filter me-2"></i>Filter Packages</h5>
                    <form method="GET" action="package-list.php" id="filterForm">
                        <!-- Keyword Search -->
                        <div class="mb-4">
                            <h6>Search</h6>
                            <input type="text" class="form-control" name="q" value="<?= e($q) ?>" placeholder="Destination or name...">
                        </div>
                        <!-- Package Type -->
                        <div class="mb-4">
                            <h6>Package Type</h6>
                            <select class="form-select" name="type">
                                <option value="">All Types</option>
                                <?php foreach ($types as $t): ?>
                                <option value="<?= e($t) ?>" <?= $type===$t?'selected':'' ?>><?= e($t) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <!-- Region -->
                        <div class="mb-4">
                            <h6>Region</h6>
                            <select class="form-select" name="region">
                                <option value="">All Regions</option>
                                <?php foreach ($regions as $r): ?>
                                <option value="<?= e($r) ?>" <?= $region===$r?'selected':'' ?>><?= e($r) ?> India</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <!-- Price Range -->
                        <div class="mb-4">
                            <h6>Price Range: <span class="price-display">₹<span id="priceDisplay"><?= number_format($max) ?></span></span></h6>
                            <input type="range" class="form-range" name="max" id="priceRange" min="0" max="200000" step="1000" value="<?= $max ?>"
                                oninput="document.getElementById('priceDisplay').textContent = parseInt(this.value).toLocaleString('en-IN')">
                            <div class="d-flex justify-content-between" style="font-size:0.75rem; color:var(--text-light);">
                                <span>₹0</span><span>₹2,00,000</span>
                            </div>
                            <input type="hidden" name="min" value="0">
                        </div>
                        <!-- Sort -->
                        <div class="mb-4">
                            <h6>Sort By</h6>
                            <select class="form-select" name="sort">
                                <option value="newest" <?= $sort==='newest'?'selected':'' ?>>Newest First</option>
                                <option value="price_asc" <?= $sort==='price_asc'?'selected':'' ?>>Price: Low to High</option>
                                <option value="price_desc" <?= $sort==='price_desc'?'selected':'' ?>>Price: High to Low</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-saffron w-100 mb-2"><i class="fas fa-search me-2"></i>Apply Filters</button>
                        <a href="package-list.php" class="btn btn-outline-saffron w-100">Clear Filters</a>
                    </form>
                </div>
            </div>

            <!-- ─── Package Grid ─── -->
            <div class="col-lg-9">
                <!-- Results bar -->
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                    <div>
                        <?php if ($q || $type || $region): ?>
                            <span class="text-muted">
                                Showing <?= $totalPackages ?> result<?= $totalPackages!=1?'s':'' ?> for
                                <?php if ($q) echo '<strong>"' . e($q) . '"</strong> '; ?>
                                <?php if ($type) echo 'in <strong>' . e($type) . '</strong> '; ?>
                                <?php if ($region) echo '— <strong>' . e($region) . ' India</strong>'; ?>
                            </span>
                        <?php else: ?>
                            <span class="text-muted">Showing <strong><?= $totalPackages ?></strong> packages</span>
                        <?php endif; ?>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-sm btn-outline-secondary" id="gridView" title="Grid View"><i class="fas fa-th-large"></i></button>
                        <button class="btn btn-sm btn-outline-secondary" id="listView" title="List View"><i class="fas fa-list"></i></button>
                    </div>
                </div>

                <?php if (empty($packages)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-search fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">No packages found</h4>
                    <p class="text-muted mb-4">Try adjusting your filters or search terms.</p>
                    <a href="package-list.php" class="btn btn-saffron">View All Packages</a>
                </div>
                <?php else: ?>
                <div class="row g-4" id="packageGrid">
                    <?php foreach ($packages as $i => $pkg): ?>
                    <div class="col-md-6 col-xl-4 wow fadeInUp" data-wow-delay="<?= ($i % 3) * 0.1 ?>s">
                        <div class="package-card card h-100">
                            <div class="img-wrapper">
                                <img src="<?= get_destination_image($pkg['PackageLocation'], 400, 250, $pkg['PackageId']) ?>"
                                     class="card-img-top"
                                     alt="<?= e($pkg['PackageName']) ?>"
                                     onerror="this.src='images/default-package.jpg'">
                                <span class="type-badge"><?= e($pkg['PackageType']) ?></span>
                                <?php if (is_user_logged_in()): ?>
                                <button class="wishlist-btn <?= in_array($pkg['PackageId'], $userWishlist)?'active':'' ?>"
                                        onclick="toggleWishlist(this, <?= $pkg['PackageId'] ?>)"
                                        title="Wishlist">
                                    <i class="fas fa-heart"></i>
                                </button>
                                <?php endif; ?>
                            </div>
                            <div class="card-body">
                                <div class="location"><i class="fas fa-map-marker-alt"></i><?= e($pkg['PackageLocation']) ?>
                                    <span class="ms-2 badge" style="background:var(--bg-light); color:var(--india-green); font-size:0.7rem;"><?= e($pkg['PackageRegion']) ?></span>
                                </div>
                                <h5 class="card-title"><?= e($pkg['PackageName']) ?></h5>
                                <div class="meta">
                                    <span><i class="fas fa-clock"></i><?= e($pkg['PackageDuration']) ?></span>
                                    <span><i class="fas fa-users"></i>Max <?= (int)$pkg['MaxPersons'] ?></span>
                                </div>
                                <div class="price-row">
                                    <div>
                                        <span class="price">₹<?= number_format($pkg['DiscountedPrice'] ?? $pkg['PackagePrice']) ?></span>
                                        <?php if ($pkg['DiscountedPrice']): ?>
                                        <span class="price-original">₹<?= number_format($pkg['PackagePrice']) ?></span>
                                        <?php endif; ?>
                                        <small class="text-muted d-block" style="font-size:0.75rem;">per person</small>
                                    </div>
                                    <?php if ($pkg['DiscountedPrice']): ?>
                                    <span class="badge bg-success">
                                        <?= round((($pkg['PackagePrice']-$pkg['DiscountedPrice'])/$pkg['PackagePrice'])*100) ?>% OFF
                                    </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="card-footer">
                                <a href="package-details.php?id=<?= $pkg['PackageId'] ?>" class="btn btn-saffron w-100">
                                    <i class="fas fa-eye me-1"></i>View Details
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                <nav class="mt-5 d-flex justify-content-center">
                    <ul class="pagination">
                        <?php if ($page > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $page-1])) ?>">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                        </li>
                        <?php endif; ?>
                        <?php for ($p = max(1, $page-2); $p <= min($totalPages, $page+2); $p++): ?>
                        <li class="page-item <?= $p===$page?'active':'' ?>">
                            <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $p])) ?>"><?= $p ?></a>
                        </li>
                        <?php endfor; ?>
                        <?php if ($page < $totalPages): ?>
                        <li class="page-item">
                            <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $page+1])) ?>">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        </li>
                        <?php endif; ?>
                    </ul>
                </nav>
                <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php
$extra_scripts = <<<SCRIPTS
<script>
function toggleWishlist(btn, packageId) {
    $.ajax({
        url: 'toggle_wishlist.php',
        method: 'POST',
        data: { package_id: packageId, csrf_token: '<?= csrf_token() ?>' },
        dataType: 'json',
        success: function(res) {
            if (res.status === 'added') $(btn).addClass('active');
            else if (res.status === 'removed') $(btn).removeClass('active');
            else if (res.status === 'login') {
                new bootstrap.Modal(document.getElementById('signinModal')).show();
            }
        }
    });
}
</script>
SCRIPTS;
include 'includes/footer.php';
?>
