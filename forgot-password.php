<?php
require_once 'includes/config.php';
$page_title = 'Forgot Password';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email    = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $newpwd   = $_POST['new_password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';
    $error    = '';
    $success  = '';

    if (!$email) { $error = 'Please enter a valid email address.'; }
    elseif (strlen($newpwd) < 8) { $error = 'Password must be at least 8 characters.'; }
    elseif ($newpwd !== $confirm) { $error = 'Passwords do not match.'; }
    else {
        $stmt = $pdo->prepare("SELECT id FROM tblusers WHERE EmailId = :email");
        $stmt->execute([':email' => $email]);
        if (!$stmt->fetch()) {
            $error = 'No account found with this email address.';
        } else {
            $hashed = password_hash($newpwd, PASSWORD_DEFAULT);
            $pdo->prepare("UPDATE tblusers SET Password=:pwd WHERE EmailId=:email")->execute([':pwd'=>$hashed, ':email'=>$email]);
            set_flash('success', 'Password reset successfully! You can now login with your new password.');
            header("Location: index.php?login=1"); exit();
        }
    }
    if ($error) set_flash('danger', $error);
}

include 'includes/header.php';
?>
<div class="breadcrumb-india">
    <div class="container">
        <h1><i class="fas fa-unlock-alt me-2"></i>Reset Password</h1>
        <nav><ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active">Forgot Password</li>
        </ol></nav>
    </div>
</div>
<section class="section-pad">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 wow fadeInUp">
                <?= get_flash() ?>
                <div class="admin-card">
                    <div class="card-header-title"><i class="fas fa-unlock-alt"></i>Reset Your Password</div>
                    <p class="text-muted mb-4" style="font-size:0.88rem;">Enter your registered email and set a new password.</p>
                    <form method="POST">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label class="form-label">Registered Email *</label>
                            <input type="email" class="form-control" name="email" placeholder="you@example.com" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">New Password *</label>
                            <input type="password" class="form-control" name="new_password" placeholder="Min 8 characters" required minlength="8">
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Confirm New Password *</label>
                            <input type="password" class="form-control" name="confirm_password" required>
                        </div>
                        <button type="submit" class="btn btn-saffron w-100"><i class="fas fa-save me-2"></i>Reset Password</button>
                    </form>
                    <div class="text-center mt-3">
                        <a href="#" data-bs-toggle="modal" data-bs-target="#signinModal" class="text-saffron" style="font-size:0.88rem;">Back to Login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php include 'includes/footer.php'; ?>
