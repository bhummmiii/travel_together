<?php
// Register POST is handled in index.php BEFORE any HTML output.
// This file only renders the modal HTML.
$registerError = $_SESSION['register_error'] ?? '';
unset($_SESSION['register_error']);
?>

<!-- ═══ SIGN UP MODAL ════════════════════════════════════ -->
<div class="modal fade" id="signupModal" tabindex="-1" aria-labelledby="signupModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content modal-india border-0">
            <div class="modal-header">
                <h5 class="modal-title" id="signupModalLabel">
                    <i class="fas fa-user-plus me-2"></i>Create Your Account
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <?php if (!empty($registerError)): ?>
                    <div class="alert alert-danger alert-dismissible fade show py-2">
                        <i class="fas fa-exclamation-circle me-1"></i><?= e($registerError) ?>
                        <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                <form method="POST" action="<?= SITE_URL ?>/index.php" novalidate>
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="register">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Full Name *</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-user text-saffron"></i></span>
                                <input type="text" class="form-control" name="fullname" placeholder="Your full name" required minlength="2">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Mobile Number *</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-phone text-saffron"></i></span>
                                <input type="tel" class="form-control" name="mobile" placeholder="10-digit mobile" required pattern="\d{10}" maxlength="10">
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Email Address *</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-envelope text-saffron"></i></span>
                                <input type="email" class="form-control" name="reg_email" placeholder="you@example.com" required autocomplete="email">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Password * <small class="text-muted">(min 8 chars)</small></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-lock text-saffron"></i></span>
                                <input type="password" class="form-control" name="reg_password" id="regPwd" placeholder="Create password" required minlength="8" autocomplete="new-password">
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePwd('regPwd', this)">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Confirm Password *</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-lock text-saffron"></i></span>
                                <input type="password" class="form-control" name="confirm_password" id="confirmPwd" placeholder="Repeat password" required autocomplete="new-password">
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePwd('confirmPwd', this)">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="termsCheck" required>
                                <label class="form-check-label" for="termsCheck" style="font-size:0.85rem;">
                                    I agree to the <a href="<?= SITE_URL ?>/page.php?type=terms" target="_blank" class="text-saffron">Terms of Use</a> and
                                    <a href="<?= SITE_URL ?>/page.php?type=privacy" target="_blank" class="text-saffron">Privacy Policy</a>
                                </label>
                            </div>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-saffron w-100">
                                <i class="fas fa-user-plus me-2"></i>Create Account
                            </button>
                        </div>
                    </div>
                </form>
                <div class="auth-divider mt-3"><span>Already have an account?</span></div>
                <button class="btn btn-outline-saffron w-100" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#signinModal">
                    Login Instead
                </button>
            </div>
        </div>
    </div>
</div>

<script>
<?php if (isset($_GET['register'])): ?>
document.addEventListener('DOMContentLoaded', function() {
    new bootstrap.Modal(document.getElementById('signupModal')).show();
});
<?php endif; ?>
</script>
