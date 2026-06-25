<?php
// Login POST is handled in index.php BEFORE any HTML output.
// This file only renders the modal HTML.
$loginError = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
?>

<!-- ═══ SIGN IN MODAL ════════════════════════════════════ -->
<div class="modal fade" id="signinModal" tabindex="-1" aria-labelledby="signinModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-india border-0">
            <div class="modal-header">
                <h5 class="modal-title" id="signinModalLabel">
                    <i class="fas fa-sign-in-alt me-2"></i>Welcome Back
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <?php if (!empty($loginError)): ?>
                    <div class="alert alert-danger alert-dismissible fade show py-2">
                        <i class="fas fa-exclamation-circle me-1"></i><?= e($loginError) ?>
                        <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                <form method="POST" action="<?= SITE_URL ?>/index.php" novalidate>
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="login">
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-envelope text-saffron"></i></span>
                            <input type="email" class="form-control" name="email" placeholder="you@example.com" required autocomplete="email">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label d-flex justify-content-between">
                            Password
                            <a href="<?= SITE_URL ?>/forgot-password.php" class="text-saffron" style="font-size:0.82rem;">Forgot password?</a>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-lock text-saffron"></i></span>
                            <input type="password" class="form-control" name="password" id="signinPwd" placeholder="Enter password" required autocomplete="current-password">
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePwd('signinPwd', this)">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-saffron w-100">
                        <i class="fas fa-sign-in-alt me-2"></i>Login
                    </button>
                </form>
                <div class="auth-divider mt-3"><span>Don't have an account?</span></div>
                <button class="btn btn-outline-saffron w-100" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#signupModal">
                    Create Account
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function togglePwd(id, btn) {
    const inp = document.getElementById(id);
    if (inp.type === 'password') {
        inp.type = 'text';
        btn.innerHTML = '<i class="fas fa-eye-slash"></i>';
    } else {
        inp.type = 'password';
        btn.innerHTML = '<i class="fas fa-eye"></i>';
    }
}
<?php if (isset($_GET['login'])): ?>
document.addEventListener('DOMContentLoaded', function() {
    new bootstrap.Modal(document.getElementById('signinModal')).show();
});
<?php endif; ?>
</script>
