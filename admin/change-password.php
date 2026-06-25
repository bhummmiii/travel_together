<?php
require_once 'includes/config.php';
require_admin_login();
$page_title = 'Change Password';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $current = $_POST['current_password'] ?? '';
    $new     = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (empty($current) || empty($new) || empty($confirm)) { set_flash('danger','All fields required.'); }
    elseif (strlen($new) < 8) { set_flash('danger','Min 8 characters.'); }
    elseif ($new !== $confirm) { set_flash('danger','Passwords do not match.'); }
    else {
        $stmt = $pdo->prepare("SELECT Password FROM admin WHERE id=:id");
        $stmt->execute([':id'=>$_SESSION['admin_id']]);
        $admin = $stmt->fetch();
        if (!$admin || !password_verify($current, $admin['Password'])) {
            set_flash('danger','Current password is incorrect.');
        } else {
            $pdo->prepare("UPDATE admin SET Password=:p WHERE id=:id")
                ->execute([':p'=>password_hash($new, PASSWORD_DEFAULT), ':id'=>$_SESSION['admin_id']]);
            set_flash('success','Password changed successfully!');
        }
    }
    header("Location: change-password.php"); exit();
}

include 'includes/header.php';
?>
<?= get_flash() ?>
<div class="row justify-content-center">
    <div class="col-lg-5">
        <div class="admin-card">
            <div class="card-header-title"><i class="fas fa-lock"></i>Change Admin Password</div>
            <form method="POST">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label">Current Password *</label>
                    <input type="password" class="form-control" name="current_password" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">New Password * <small class="text-muted">(min 8)</small></label>
                    <input type="password" class="form-control" name="new_password" required minlength="8">
                </div>
                <div class="mb-4">
                    <label class="form-label">Confirm New Password *</label>
                    <input type="password" class="form-control" name="confirm_password" required>
                </div>
                <button type="submit" class="btn btn-saffron w-100"><i class="fas fa-save me-2"></i>Update Password</button>
            </form>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
