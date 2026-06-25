<?php
require_once 'includes/config.php';

// If already logged in, go to dashboard
if (!empty($_SESSION['alogin'])) {
    header("Location: " . ADMIN_URL . "/dashboard.php");
    exit();
}

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim(htmlspecialchars($_POST['username'] ?? '', ENT_QUOTES, 'UTF-8'));
    $password = $_POST['password'] ?? '';
    $error    = '';

    if (empty($username) || empty($password)) {
        $error = 'Please enter username and password.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM admin WHERE UserName = :un LIMIT 1");
        $stmt->execute([':un' => $username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['Password'])) {
            session_regenerate_id(true);
            $_SESSION['alogin']     = $admin['UserName'];
            $_SESSION['admin_id']   = $admin['id'];
            $_SESSION['admin_name'] = $admin['Name'];
            $_SESSION['last_activity'] = time();
            header("Location: " . ADMIN_URL . "/dashboard.php");
            exit();
        } else {
            $error = 'Invalid username or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — Incredible India TMS</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🇮🇳</text></svg>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/vendor/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
</head>
<body class="admin-login-page">
    <div class="admin-login-card">
        <div class="logo-text">🇮🇳 Incredible <span style="color:var(--india-green)">India</span></div>
        <h5>Admin Control Panel</h5>

        <?php if (!empty($error)): ?>
        <div class="alert alert-danger py-2 mb-3" style="font-size:0.85rem;">
            <i class="fas fa-exclamation-circle me-1"></i><?= e($error) ?>
        </div>
        <?php endif; ?>

        <form method="POST">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label fw-600" style="font-size:0.85rem;">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-user text-saffron"></i></span>
                    <input type="text" class="form-control" name="username" placeholder="Enter username" required autocomplete="username">
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label fw-600" style="font-size:0.85rem;">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock text-saffron"></i></span>
                    <input type="password" class="form-control" name="password" id="adminPwd" placeholder="Enter password" required autocomplete="current-password">
                    <button class="btn btn-outline-secondary" type="button" onclick="togglePwd('adminPwd', this)">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>
            <button type="submit" class="btn btn-saffron w-100">
                <i class="fas fa-sign-in-alt me-2"></i>Login to Admin
            </button>
        </form>
        <div class="text-center mt-3">
            <a href="<?= SITE_URL ?>/index.php" class="text-muted" style="font-size:0.82rem;">
                <i class="fas fa-arrow-left me-1"></i>Back to Main Site
            </a>
        </div>
        <div class="text-center mt-3 p-2 rounded" style="background:#f8f9fa; font-size:0.75rem; color:var(--text-light);">
            <strong>Demo:</strong> Username: <code>admin</code> | Password: <code>Admin@1234</code>
        </div>
    </div>
<script src="<?= SITE_URL ?>/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script>
function togglePwd(id, btn) {
    const inp = document.getElementById(id);
    inp.type = inp.type === 'password' ? 'text' : 'password';
    btn.innerHTML = inp.type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
}
</script>
</body>
</html>
