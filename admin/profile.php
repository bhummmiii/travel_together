<?php
require_once 'includes/config.php';
require_admin_login();
$page_title = 'Admin Profile';

$stmt = $pdo->prepare("SELECT * FROM admin WHERE id=:id");
$stmt->execute([':id'=>$_SESSION['admin_id']]);
$admin = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name   = htmlspecialchars(trim($_POST['Name']??''), ENT_QUOTES, 'UTF-8');
    $email  = filter_var(trim($_POST['EmailId']??''), FILTER_VALIDATE_EMAIL);
    $mobile = trim($_POST['MobileNumber']??'');
    if (!$name || !$email) { set_flash('danger','Name and email required.'); header("Location: profile.php"); exit(); }

    $imgName = $admin['ProfileImage'];
    if (!empty($_FILES['profile_image']['name'])) {
        $allowed = ['image/jpeg','image/png','image/webp'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $_FILES['profile_image']['tmp_name']);
        finfo_close($finfo);
        if (in_array($mime,$allowed) && $_FILES['profile_image']['size'] <= 2*1024*1024) {
            $ext = pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION);
            $imgName = 'admin_' . bin2hex(random_bytes(6)) . '.' . strtolower($ext);
            $dir = __DIR__ . '/profileimages/';
            if (!is_dir($dir)) mkdir($dir, 0755, true);
            move_uploaded_file($_FILES['profile_image']['tmp_name'], $dir . $imgName);
        }
    }

    $pdo->prepare("UPDATE admin SET Name=:n, EmailId=:e, MobileNumber=:m, ProfileImage=:img WHERE id=:id")
        ->execute([':n'=>$name, ':e'=>$email, ':m'=>$mobile, ':img'=>$imgName, ':id'=>$_SESSION['admin_id']]);
    $_SESSION['admin_name'] = $name;
    set_flash('success','Profile updated!');
    header("Location: profile.php"); exit();
}

include 'includes/header.php';
?>

<?= get_flash() ?>
<div class="row g-4 justify-content-center">
    <div class="col-lg-7">
        <div class="admin-card">
            <div class="card-header-title"><i class="fas fa-user-circle"></i>Admin Profile</div>
            <div class="text-center mb-4">
                <img src="https://ui-avatars.com/api/?name=<?= urlencode($admin['Name']) ?>&background=FF6B00&color=fff&size=100"
                     style="width:100px;height:100px;border-radius:50%;border:4px solid var(--india-saffron);" alt="Admin">
                <h5 class="mt-2 mb-0"><?= e($admin['Name']) ?></h5>
                <span class="badge bg-success">Admin</span>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Full Name *</label>
                        <input type="text" class="form-control" name="Name" value="<?= e($admin['Name']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Username</label>
                        <input type="text" class="form-control bg-light" value="<?= e($admin['UserName']) ?>" disabled>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email *</label>
                        <input type="email" class="form-control" name="EmailId" value="<?= e($admin['EmailId']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Mobile</label>
                        <input type="tel" class="form-control" name="MobileNumber" value="<?= e($admin['MobileNumber']??'') ?>">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Profile Image</label>
                        <input type="file" class="form-control" name="profile_image" accept="image/jpeg,image/png,image/webp">
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-saffron"><i class="fas fa-save me-2"></i>Save Profile</button>
                        <a href="change-password.php" class="btn btn-outline-secondary ms-2"><i class="fas fa-key me-1"></i>Change Password</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
