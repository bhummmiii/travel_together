<?php
require_once 'includes/config.php';
require_user_login();
$page_title = 'Change Password';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $current  = $_POST['current_password'] ?? '';
    $new      = $_POST['new_password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';
    $error    = '';

    if (empty($current) || empty($new) || empty($confirm)) { $error = 'All fields are required.'; }
    elseif (strlen($new) < 8) { $error = 'New password must be at least 8 characters.'; }
    elseif ($new !== $confirm) { $error = 'New passwords do not match.'; }
    else {
        $stmt = $pdo->prepare("SELECT Password FROM tblusers WHERE id = :id");
        $stmt->execute([':id' => $_SESSION['user_id']]);
        $user = $stmt->fetch();
        if (!$user || !password_verify($current, $user['Password'])) {
            $error = 'Current password is incorrect.';
        } else {
            $hashed = password_hash($new, PASSWORD_DEFAULT);
            $pdo->prepare("UPDATE tblusers SET Password=:pwd WHERE id=:id")->execute([':pwd'=>$hashed, ':id'=>$_SESSION['user_id']]);
            set_flash('success', 'Password changed successfully!');
            header("Location: change-password.php"); exit();
        }
    }
    if ($error) set_flash('danger', $error);
}

include 'includes/header.php';
?>
<div class="breadcrumb-india">
    <div class="container">
        <h1><i class="fas fa-key me-2"></i>Change Password</h1>
        <nav><ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="profile.php">Profile</a></li>
            <li class="breadcrumb-item active">Change Password</li>
        </ol></nav>
    </div>
</div>
<section class="section-pad">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 wow fadeInUp">
                <?= get_flash() ?>
                <div class="admin-card">
                    <div class="card-header-title"><i class="fas fa-lock"></i>Update Your Password</div>
                    <form method="POST">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label class="form-label">Current Password *</label>
                            <input type="password" class="form-control" name="current_password" required autocomplete="current-password">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">New Password * <small class="text-muted">(min 8 chars)</small></label>
                            <input type="password" class="form-control" name="new_password" id="newPwd" required minlength="8" autocomplete="new-password">
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Confirm New Password *</label>
                            <input type="password" class="form-control" name="confirm_password" id="confirmPwd" required autocomplete="new-password">
                        </div>
                        <!-- Password strength indicator -->
                        <div class="mb-3" id="strengthBar" style="display:none;">
                            <div class="progress" style="height:6px;">
                                <div class="progress-bar" id="strengthProgress" role="progressbar"></div>
                            </div>
                            <small id="strengthLabel" class="text-muted"></small>
                        </div>
                        <button type="submit" class="btn btn-saffron w-100">
                            <i class="fas fa-save me-2"></i>Update Password
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<?php
$extra_scripts = <<<SCRIPTS
<script>
document.getElementById('newPwd').addEventListener('input', function() {
    const val = this.value;
    const bar = document.getElementById('strengthBar');
    const progress = document.getElementById('strengthProgress');
    const label = document.getElementById('strengthLabel');
    if (!val) { bar.style.display='none'; return; }
    bar.style.display = 'block';
    let score = 0;
    if (val.length >= 8) score++;
    if (/[A-Z]/.test(val)) score++;
    if (/[0-9]/.test(val)) score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;
    const levels = [
        {pct:'25%',color:'#dc3545',text:'Weak'},
        {pct:'50%',color:'#ffc107',text:'Fair'},
        {pct:'75%',color:'#0dcaf0',text:'Good'},
        {pct:'100%',color:'#198754',text:'Strong'}
    ];
    const l = levels[score-1] || levels[0];
    progress.style.width = l.pct;
    progress.style.background = l.color;
    label.textContent = 'Strength: ' + l.text;
});
</script>
SCRIPTS;
include 'includes/footer.php'; ?>
