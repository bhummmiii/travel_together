<?php
require_once 'includes/config.php';

if (!empty($_SESSION['alogin'])) { header("Location: dashboard.php"); exit(); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email  = filter_var(trim($_POST['email']??''), FILTER_VALIDATE_EMAIL);
    $newpwd = $_POST['new_password']??'';
    $confirm= $_POST['confirm_password']??'';
    if (!$email || strlen($newpwd)<8 || $newpwd!==$confirm) {
        set_flash('danger','Please fill all fields correctly (password min 8 chars, must match).');
    } else {
        $chk = $pdo->prepare("SELECT id FROM admin WHERE EmailId=:e");
        $chk->execute([':e'=>$email]);
        if ($chk->fetch()) {
            $pdo->prepare("UPDATE admin SET Password=:p WHERE EmailId=:e")
                ->execute([':p'=>password_hash($newpwd,PASSWORD_DEFAULT),':e'=>$email]);
            set_flash('success','Password reset! You can now login.');
            header("Location: index.php"); exit();
        } else {
            set_flash('danger','No admin account found with this email.');
        }
    }
    header("Location: forgot-password.php"); exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin — Reset Password</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/vendor/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/css/style.css">
</head>
<body class="admin-login-page">
<div class="admin-login-card">
    <div class="logo-text">🇮🇳 Admin Password Reset</div>
    <?= get_flash() ?>
    <form method="POST">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label class="form-label fw-600" style="font-size:0.85rem;">Admin Email</label>
            <input type="email" class="form-control" name="email" placeholder="admin@incredibleindia.com" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-600" style="font-size:0.85rem;">New Password</label>
            <input type="password" class="form-control" name="new_password" minlength="8" required>
        </div>
        <div class="mb-4">
            <label class="form-label fw-600" style="font-size:0.85rem;">Confirm Password</label>
            <input type="password" class="form-control" name="confirm_password" required>
        </div>
        <button type="submit" class="btn btn-saffron w-100">Reset Password</button>
    </form>
    <div class="text-center mt-3">
        <a href="index.php" class="text-muted" style="font-size:0.82rem;"><i class="fas fa-arrow-left me-1"></i>Back to Login</a>
    </div>
</div>
<script src="<?= SITE_URL ?>/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
