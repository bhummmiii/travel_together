<?php
require_once 'includes/config.php';
require_admin_login();
$page_title = 'Edit Package';

$id = intval($_GET['id'] ?? 0);
if (!$id) { header("Location: manage-packages.php"); exit(); }

$stmt = $pdo->prepare("SELECT * FROM tbltourpackages WHERE PackageId=:id");
$stmt->execute([':id'=>$id]);
$pkg = $stmt->fetch();
if (!$pkg) { set_flash('danger','Package not found.'); header("Location: manage-packages.php"); exit(); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name     = htmlspecialchars(trim($_POST['PackageName'] ?? ''), ENT_QUOTES, 'UTF-8');
    $type     = htmlspecialchars(trim($_POST['PackageType'] ?? ''), ENT_QUOTES, 'UTF-8');
    $location = htmlspecialchars(trim($_POST['PackageLocation'] ?? ''), ENT_QUOTES, 'UTF-8');
    $region   = htmlspecialchars(trim($_POST['PackageRegion'] ?? ''), ENT_QUOTES, 'UTF-8');
    $duration = htmlspecialchars(trim($_POST['PackageDuration'] ?? ''), ENT_QUOTES, 'UTF-8');
    $price    = intval($_POST['PackagePrice'] ?? 0);
    $discount = !empty($_POST['DiscountedPrice']) ? intval($_POST['DiscountedPrice']) : null;
    $maxp     = intval($_POST['MaxPersons'] ?? 20);
    $features = htmlspecialchars(trim($_POST['PackageFeatures'] ?? ''), ENT_QUOTES, 'UTF-8');
    $details  = trim($_POST['PackageDetails'] ?? '');
    $error    = '';

    if (!$name || !$type || !$location || !$region || !$duration || !$price) {
        $error = 'Please fill all required fields.';
    }

    $imageName = $pkg['PackageImage'];
    if (!empty($_FILES['PackageImage']['name'])) {
        $allowed = ['image/jpeg','image/png','image/webp'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $_FILES['PackageImage']['tmp_name']);
        finfo_close($finfo);
        if (!in_array($mime, $allowed)) { $error = 'Only JPG, PNG, WEBP images allowed.'; }
        elseif ($_FILES['PackageImage']['size'] > 2*1024*1024) { $error = 'Image under 2MB required.'; }
        else {
            $ext = pathinfo($_FILES['PackageImage']['name'], PATHINFO_EXTENSION);
            $imageName = bin2hex(random_bytes(8)) . '.' . strtolower($ext);
            $uploadDir = __DIR__ . '/packageimages/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            move_uploaded_file($_FILES['PackageImage']['tmp_name'], $uploadDir . $imageName);
        }
    }

    if (!$error) {
        $upd = $pdo->prepare("UPDATE tbltourpackages SET
            PackageName=:name, PackageType=:type, PackageLocation=:loc, PackageRegion=:region,
            PackagePrice=:price, DiscountedPrice=:disc, PackageDuration=:dur,
            PackageFeatures=:feat, PackageDetails=:det, PackageImage=:img, MaxPersons=:maxp
            WHERE PackageId=:id");
        $upd->execute([
            ':name'=>$name, ':type'=>$type, ':loc'=>$location, ':region'=>$region,
            ':price'=>$price, ':disc'=>$discount, ':dur'=>$duration,
            ':feat'=>$features, ':det'=>$details, ':img'=>$imageName, ':maxp'=>$maxp, ':id'=>$id,
        ]);
        set_flash('success', 'Package updated successfully!');
        header("Location: manage-packages.php"); exit();
    } else {
        set_flash('danger', $error);
    }
}

include 'includes/header.php';
?>

<?= get_flash() ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0 fw-600"><i class="fas fa-edit me-2 text-saffron"></i>Edit Package #<?= $id ?></h5>
    <a href="manage-packages.php" class="btn btn-sm btn-outline-saffron"><i class="fas fa-arrow-left me-1"></i>Back</a>
</div>

<form method="POST" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="admin-card">
                <div class="card-header-title"><i class="fas fa-info-circle"></i>Package Information</div>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Package Name *</label>
                        <input type="text" class="form-control" name="PackageName" value="<?= e($pkg['PackageName']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Package Type *</label>
                        <select class="form-select" name="PackageType" required>
                            <?php foreach (['Cultural','Adventure','Family','Couple','Pilgrimage','Beach','Wildlife','Nature','Honeymoon','International'] as $t): ?>
                            <option <?= $pkg['PackageType']===$t?'selected':'' ?>><?= $t ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Region *</label>
                        <select class="form-select" name="PackageRegion" required>
                            <?php foreach (['North','South','East','West','Northeast'] as $r): ?>
                            <option <?= $pkg['PackageRegion']===$r?'selected':'' ?>><?= $r ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Location *</label>
                        <input type="text" class="form-control" name="PackageLocation" value="<?= e($pkg['PackageLocation']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Duration *</label>
                        <input type="text" class="form-control" name="PackageDuration" value="<?= e($pkg['PackageDuration']) ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Price (₹) *</label>
                        <input type="number" class="form-control" name="PackagePrice" value="<?= (int)$pkg['PackagePrice'] ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Discounted Price</label>
                        <input type="number" class="form-control" name="DiscountedPrice" value="<?= $pkg['DiscountedPrice'] ?? '' ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Max Persons</label>
                        <input type="number" class="form-control" name="MaxPersons" value="<?= (int)$pkg['MaxPersons'] ?>">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Features (comma-separated)</label>
                        <input type="text" class="form-control" name="PackageFeatures" value="<?= e($pkg['PackageFeatures'] ?? '') ?>">
                    </div>
                </div>
            </div>
            <div class="admin-card mt-4">
                <div class="card-header-title"><i class="fas fa-map-marked-alt"></i>Package Details & Itinerary</div>
                <div id="quillEditor" style="min-height:280px;"></div>
                <input type="hidden" name="PackageDetails" id="PackageDetails" value="<?= htmlspecialchars($pkg['PackageDetails'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </div>
        </div>
        <div class="col-lg-4">
            <div class="admin-card">
                <div class="card-header-title"><i class="fas fa-image"></i>Package Image</div>
                <?php if ($pkg['PackageImage'] && $pkg['PackageImage'] !== 'default.jpg'): ?>
                <div class="mb-3">
                    <img src="<?= ADMIN_URL ?>/packageimages/<?= e($pkg['PackageImage']) ?>"
                         onerror="this.src='<?= get_destination_image($pkg['PackageLocation'], 200, 120, $pkg['PackageId']) ?>'"
                         style="width:100%; max-height:160px; object-fit:cover; border-radius:8px;" alt="Current image">
                    <small class="text-muted d-block mt-1">Current image</small>
                </div>
                <?php endif; ?>
                <input type="file" class="form-control" name="PackageImage" accept="image/jpeg,image/png,image/webp">
                <div class="form-text">Upload new image to replace. Max 2MB.</div>
            </div>
            <div class="admin-card mt-4">
                <button type="submit" class="btn btn-saffron w-100 btn-lg"><i class="fas fa-save me-2"></i>Save Changes</button>
                <a href="manage-packages.php" class="btn btn-outline-secondary w-100 mt-2">Cancel</a>
            </div>
        </div>
    </div>
</form>

<?php include 'includes/footer.php'; ?>
