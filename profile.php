<?php
require_once 'includes/config.php';
require_user_login();
$page_title = 'My Profile';

// Fetch user
$stmt = $pdo->prepare("SELECT * FROM tblusers WHERE id = :id");
$stmt->execute([':id' => $_SESSION['user_id']]);
$user = $stmt->fetch();

// Handle profile update
if (isset($_POST['action']) && $_POST['action'] === 'update_profile') {
    verify_csrf();
    $fullname = htmlspecialchars(trim($_POST['fullname'] ?? ''), ENT_QUOTES, 'UTF-8');
    $mobile   = trim($_POST['mobile'] ?? '');
    $error = '';
    if (empty($fullname)) { $error = 'Name is required.'; }
    elseif (!preg_match('/^\d{10}$/', $mobile)) { $error = 'Mobile must be 10 digits.'; }

    if (!$error) {
        // Handle profile image upload
        $imageName = $user['ProfileImage'];
        if (!empty($_FILES['profile_image']['name'])) {
            $allowed = ['image/jpeg','image/png','image/webp','image/gif'];
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $_FILES['profile_image']['tmp_name']);
            finfo_close($finfo);
            if (!in_array($mime, $allowed)) {
                $error = 'Invalid image type. Only JPG, PNG, WEBP allowed.';
            } elseif ($_FILES['profile_image']['size'] > 2 * 1024 * 1024) {
                $error = 'Image must be under 2MB.';
            } else {
                $ext = pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION);
                $imageName = bin2hex(random_bytes(8)) . '.' . strtolower($ext);
                $uploadDir = __DIR__ . '/uploads/userprofile/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
                move_uploaded_file($_FILES['profile_image']['tmp_name'], $uploadDir . $imageName);
            }
        }
        if (!$error) {
            $upd = $pdo->prepare("UPDATE tblusers SET FullName=:fn, MobileNumber=:mob, ProfileImage=:img WHERE id=:id");
            $upd->execute([':fn' => $fullname, ':mob' => $mobile, ':img' => $imageName, ':id' => $_SESSION['user_id']]);
            $_SESSION['user_name'] = $fullname;
            set_flash('success', 'Profile updated successfully!');
            header("Location: profile.php"); exit();
        }
    }
    if ($error) set_flash('danger', $error);
}

// Booking stats
$statsStmt = $pdo->prepare("SELECT status, COUNT(*) as cnt FROM tblbooking WHERE UserEmail=:e GROUP BY status");
$statsStmt->execute([':e' => $_SESSION['login']]);
$bStats = ['total'=>0,'confirmed'=>0,'pending'=>0];
foreach ($statsStmt->fetchAll() as $r) {
    $bStats['total'] += $r['cnt'];
    if ($r['status']==1) $bStats['confirmed'] = $r['cnt'];
    if ($r['status']==0) $bStats['pending'] = $r['cnt'];
}

include 'includes/header.php';
?>
<div class="breadcrumb-india">
    <div class="container">
        <h1><i class="fas fa-user-circle me-2"></i>My Profile</h1>
        <nav><ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active">Profile</li>
        </ol></nav>
    </div>
</div>

<section class="section-pad">
    <div class="container">
        <?= get_flash() ?>
        <div class="row g-4">
            <!-- Profile Card -->
            <div class="col-lg-4 wow fadeInLeft">
                <div class="admin-card text-center">
                    <?php
                    $imgPath = '/uploads/userprofile/' . ($user['ProfileImage'] ?? 'default.png');
                    ?>
                    <img src="<?= e($imgPath) ?>" alt="Profile"
                         onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($user['FullName']) ?>&background=FF6B00&color=fff&size=120'"
                         style="width:120px; height:120px; border-radius:50%; object-fit:cover; border:4px solid var(--india-saffron); margin-bottom:14px;">
                    <h5 class="mb-1"><?= e($user['FullName']) ?></h5>
                    <p class="text-muted" style="font-size:0.85rem;"><?= e($user['EmailId']) ?></p>
                    <p class="text-muted" style="font-size:0.85rem;"><i class="fas fa-phone me-1 text-saffron"></i><?= e($user['MobileNumber']) ?></p>
                    <hr>
                    <div class="row text-center g-2">
                        <div class="col-4">
                            <div class="fw-700 text-saffron" style="font-size:1.3rem;"><?= $bStats['total'] ?></div>
                            <div style="font-size:0.72rem; color:var(--text-light);">Total</div>
                        </div>
                        <div class="col-4">
                            <div class="fw-700 text-success" style="font-size:1.3rem;"><?= $bStats['confirmed'] ?></div>
                            <div style="font-size:0.72rem; color:var(--text-light);">Confirmed</div>
                        </div>
                        <div class="col-4">
                            <div class="fw-700 text-warning" style="font-size:1.3rem;"><?= $bStats['pending'] ?></div>
                            <div style="font-size:0.72rem; color:var(--text-light);">Pending</div>
                        </div>
                    </div>
                    <hr>
                    <div class="d-grid gap-2">
                        <a href="tour-history.php" class="btn btn-outline-saffron btn-sm"><i class="fas fa-history me-1"></i>My Bookings</a>
                        <a href="change-password.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-key me-1"></i>Change Password</a>
                    </div>
                </div>
            </div>

            <!-- Edit Form -->
            <div class="col-lg-8 wow fadeInRight">
                <div class="admin-card">
                    <div class="card-header-title"><i class="fas fa-edit"></i>Edit Profile</div>
                    <form method="POST" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="update_profile">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Full Name *</label>
                                <input type="text" class="form-control" name="fullname" value="<?= e($user['FullName']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Mobile Number *</label>
                                <input type="tel" class="form-control" name="mobile" value="<?= e($user['MobileNumber']) ?>" maxlength="10" pattern="\d{10}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email Address</label>
                                <input type="email" class="form-control bg-light" value="<?= e($user['EmailId']) ?>" disabled>
                                <div class="form-text">Email cannot be changed.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Member Since</label>
                                <input type="text" class="form-control bg-light" value="<?= date('d M Y', strtotime($user['RegDate'])) ?>" disabled>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Profile Photo</label>
                                <input type="file" class="form-control" name="profile_image" accept="image/jpeg,image/png,image/webp" id="profileImg">
                                <div class="form-text">JPG, PNG or WEBP. Max 2MB.</div>
                                <img id="previewImg" src="" alt="" style="display:none; width:80px; height:80px; border-radius:50%; object-fit:cover; margin-top:8px; border:2px solid var(--india-saffron);">
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-saffron">
                                    <i class="fas fa-save me-2"></i>Save Changes
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<?php
$extra_scripts = <<<SCRIPTS
<script>
document.getElementById('profileImg').addEventListener('change', function() {
    const file = this.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = e => {
            const img = document.getElementById('previewImg');
            img.src = e.target.result;
            img.style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
});
</script>
SCRIPTS;
include 'includes/footer.php';
?>
