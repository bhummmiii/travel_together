<?php
require_once 'includes/config.php';
require_user_login();
$page_title = 'My Wishlist';

$stmt = $pdo->prepare("
    SELECT p.*, w.AddedDate
    FROM tblwishlist w
    JOIN tbltourpackages p ON w.PackageId = p.PackageId
    WHERE w.UserEmail = :email AND p.IsActive = 1
    ORDER BY w.AddedDate DESC
");
$stmt->execute([':email' => $_SESSION['login']]);
$wishlist = $stmt->fetchAll();

include 'includes/header.php';
?>
<div class="breadcrumb-india">
    <div class="container">
        <h1><i class="fas fa-heart me-2"></i>My Wishlist</h1>
        <nav><ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active">Wishlist</li>
        </ol></nav>
    </div>
</div>

<section class="section-pad">
    <div class="container">
        <?php if (empty($wishlist)): ?>
        <div class="text-center py-5">
            <i class="fas fa-heart fa-3x text-muted mb-3"></i>
            <h4 class="text-muted">Your wishlist is empty</h4>
            <p class="text-muted mb-4">Browse packages and heart the ones you love!</p>
            <a href="package-list.php" class="btn btn-saffron">Browse Packages</a>
        </div>
        <?php else: ?>
        <div class="row g-4">
            <?php foreach ($wishlist as $pkg): ?>
            <div class="col-lg-3 col-md-6 wow fadeInUp">
                <div class="package-card card h-100">
                    <div class="img-wrapper">
                        <img src="<?= get_destination_image($pkg['PackageLocation'], 400, 250, $pkg['PackageId']) ?>"
                             class="card-img-top" alt="<?= e($pkg['PackageName']) ?>">
                        <span class="type-badge"><?= e($pkg['PackageType']) ?></span>
                        <button class="wishlist-btn active" onclick="toggleWishlist(this, <?= $pkg['PackageId'] ?>)" title="Remove from Wishlist">
                            <i class="fas fa-heart"></i>
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="location"><i class="fas fa-map-marker-alt"></i><?= e($pkg['PackageLocation']) ?></div>
                        <h5 class="card-title"><?= e($pkg['PackageName']) ?></h5>
                        <div class="meta">
                            <span><i class="fas fa-clock"></i><?= e($pkg['PackageDuration']) ?></span>
                        </div>
                        <div class="price-row">
                            <span class="price">₹<?= number_format($pkg['DiscountedPrice'] ?? $pkg['PackagePrice']) ?></span>
                            <?php if ($pkg['DiscountedPrice']): ?>
                            <span class="price-original">₹<?= number_format($pkg['PackagePrice']) ?></span>
                            <?php endif; ?>
                        </div>
                        <small class="text-muted">Saved on <?= date('d M Y', strtotime($pkg['AddedDate'])) ?></small>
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
        <?php endif; ?>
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
            if (res.status === 'removed') {
                $(btn).closest('.col-lg-3, .col-md-6').fadeOut(400, function() { $(this).remove(); });
            }
        }
    });
}
</script>
SCRIPTS;
include 'includes/footer.php'; ?>
