<?php
require_once 'includes/config.php';
require_admin_login();
$page_title = 'Create Package';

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

    // Handle image upload
    $imageName = 'default.jpg';
    if (!empty($_FILES['PackageImage']['name'])) {
        $allowed = ['image/jpeg','image/png','image/webp'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $_FILES['PackageImage']['tmp_name']);
        finfo_close($finfo);
        if (!in_array($mime, $allowed)) {
            $error = 'Only JPG, PNG, WEBP images allowed.';
        } elseif ($_FILES['PackageImage']['size'] > 2 * 1024 * 1024) {
            $error = 'Image must be under 2MB.';
        } else {
            $ext = pathinfo($_FILES['PackageImage']['name'], PATHINFO_EXTENSION);
            $imageName = bin2hex(random_bytes(8)) . '.' . strtolower($ext);
            $uploadDir = __DIR__ . '/packageimages/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            if (!move_uploaded_file($_FILES['PackageImage']['tmp_name'], $uploadDir . $imageName)) {
                $error = 'Failed to upload image.';
            }
        }
    }

    if (!$error) {
        $stmt = $pdo->prepare("INSERT INTO tbltourpackages 
            (PackageName, PackageType, PackageLocation, PackageRegion, PackagePrice, DiscountedPrice, PackageDuration, PackageFeatures, PackageDetails, PackageImage, MaxPersons) 
            VALUES (:name, :type, :loc, :region, :price, :disc, :dur, :feat, :det, :img, :maxp)");
        $stmt->execute([
            ':name' => $name, ':type' => $type, ':loc' => $location, ':region' => $region,
            ':price' => $price, ':disc' => $discount, ':dur' => $duration,
            ':feat' => $features, ':det' => $details, ':img' => $imageName, ':maxp' => $maxp,
        ]);
        set_flash('success', 'Package "' . $name . '" created successfully!');
        header("Location: " . ADMIN_URL . "/manage-packages.php"); exit();
    } else {
        set_flash('danger', $error);
    }
}

include 'includes/header.php';
?>

<?= get_flash() ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0 fw-600"><i class="fas fa-plus-circle me-2 text-saffron"></i>Create New Package</h5>
    <a href="manage-packages.php" class="btn btn-sm btn-outline-saffron"><i class="fas fa-arrow-left me-1"></i>Back</a>
</div>

<form method="POST" enctype="multipart/form-data" id="pkgForm">
    <?= csrf_field() ?>
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="admin-card">
                <div class="card-header-title"><i class="fas fa-info-circle"></i>Package Information</div>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Package Name *</label>
                        <input type="text" class="form-control" name="PackageName" placeholder="e.g. Golden Triangle Classic" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Package Type *</label>
                        <select class="form-select" name="PackageType" required>
                            <option value="">-- Select Type --</option>
                            <?php foreach (['Cultural','Adventure','Family','Couple','Pilgrimage','Beach','Wildlife','Nature','Honeymoon','International'] as $t): ?>
                            <option><?= $t ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Region *</label>
                        <select class="form-select" name="PackageRegion" required>
                            <option value="">-- Select Region --</option>
                            <?php foreach (['North','South','East','West','Northeast'] as $r): ?>
                            <option><?= $r ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Location / Destination *</label>
                        <input type="text" class="form-control" name="PackageLocation" placeholder="e.g. Delhi, Agra, Jaipur" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Duration *</label>
                        <input type="text" class="form-control" name="PackageDuration" placeholder="e.g. 5 Nights / 6 Days" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Price (₹) *</label>
                        <input type="number" class="form-control" name="PackagePrice" placeholder="25000" min="0" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Discounted Price (₹) <small class="text-muted">optional</small></label>
                        <input type="number" class="form-control" name="DiscountedPrice" placeholder="Leave blank if no discount" min="0">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Max Persons</label>
                        <input type="number" class="form-control" name="MaxPersons" value="20" min="1" max="100">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Package Features <small class="text-muted">(comma-separated)</small></label>
                        <input type="text" class="form-control" name="PackageFeatures" placeholder="Hotel Stay, All Meals, AC Transport, Expert Guide">
                    </div>
                </div>
            </div>

            <!-- Quill Editor for Details -->
            <div class="admin-card mt-4">
                <div class="card-header-title"><i class="fas fa-map-marked-alt"></i>Package Details & Itinerary</div>
                <div id="quillEditor" style="min-height:280px;"></div>
                <input type="hidden" name="PackageDetails" id="PackageDetails">
            </div>
        </div>

        <div class="col-lg-4">
            <div class="admin-card">
                <div class="card-header-title"><i class="fas fa-image"></i>Package Image</div>
                <div class="mb-3">
                    <label class="form-label">Upload Image</label>
                    <input type="file" class="form-control" name="PackageImage" accept="image/jpeg,image/png,image/webp" id="pkgImage" onchange="previewImage(this)">
                    <div class="form-text">JPG, PNG or WEBP. Max 2MB.</div>
                </div>
                <div id="imgPreview" style="display:none;">
                    <img id="previewImg" src="" alt="Preview" style="width:100%; border-radius:8px; max-height:200px; object-fit:cover;">
                </div>
            </div>

            <div class="admin-card mt-4">
                <div class="card-header-title"><i class="fas fa-save"></i>Publish</div>
                <button type="submit" class="btn btn-saffron w-100 btn-lg">
                    <i class="fas fa-plus-circle me-2"></i>Create Package
                </button>
                <a href="manage-packages.php" class="btn btn-outline-secondary w-100 mt-2">Cancel</a>
            </div>
        </div>
    </div>
</form>

<?php
$extra_scripts = <<<SCRIPTS
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('previewImg').src = e.target.result;
            document.getElementById('imgPreview').style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
SCRIPTS;
include 'includes/footer.php'; ?>
