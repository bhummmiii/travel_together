<?php
// Session already started in config.php (which must be included before this)
$current_page = basename($_SERVER['PHP_SELF']);

// Get wishlist count for logged-in user
$wishlistCount = 0;
if (is_user_logged_in() && isset($pdo)) {
    $ws = $pdo->prepare("SELECT COUNT(*) FROM tblwishlist WHERE UserEmail = :e");
    $ws->execute([':e' => $_SESSION['login']]);
    $wishlistCount = $ws->fetchColumn();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? e($page_title) . ' — ' : '' ?>Incredible India TMS</title>
    <meta name="description" content="Incredible India Tourism Management System — Discover the Soul of India. Book tour packages across Rajasthan, Kerala, Ladakh, Goa and more.">

    <!-- Favicon -->
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🇮🇳</text></svg>">

    <!-- Bootstrap 5 (local) -->
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/vendor/bootstrap/css/bootstrap.min.css">
    <!-- Font Awesome 6 (local) -->
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/vendor/fontawesome/css/all.min.css">
    <!-- Animate.css (local) -->
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/vendor/animate/animate.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= SITE_URL ?>/css/style.css">
</head>
<body>

<!-- ═══ TOP BAR ═══════════════════════════════════════════ -->
<div style="background:var(--india-green); color:#fff; font-size:0.78rem; padding:6px 0;">
    <div class="container d-flex justify-content-between align-items-center">
        <div>
            <i class="fas fa-phone-alt me-1"></i> Toll Free: 1800-11-1363 &nbsp;|&nbsp;
            <i class="fas fa-envelope me-1"></i> info@incredibleindia.com
        </div>
        <div>
            <a href="https://www.facebook.com" target="_blank" class="text-white me-2"><i class="fab fa-facebook-f"></i></a>
            <a href="https://twitter.com" target="_blank" class="text-white me-2"><i class="fab fa-twitter"></i></a>
            <a href="https://instagram.com" target="_blank" class="text-white me-2"><i class="fab fa-instagram"></i></a>
            <a href="https://youtube.com" target="_blank" class="text-white"><i class="fab fa-youtube"></i></a>
        </div>
    </div>
</div>

<!-- ═══ MAIN NAVBAR ═══════════════════════════════════════ -->
<nav class="navbar navbar-expand-lg navbar-india sticky-top">
    <div class="container">
        <a class="navbar-brand" href="<?= SITE_URL ?>/index.php">
            <i class="fas fa-map-marked-alt me-2"></i>Incredible <span>India</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?= $current_page==='index.php'?'active':'' ?>" href="<?= SITE_URL ?>/index.php">
                        <i class="fas fa-home me-1"></i>Home
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        <i class="fas fa-suitcase me-1"></i>Packages
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?= SITE_URL ?>/package-list.php">All Packages</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="<?= SITE_URL ?>/package-list.php?region=North"><i class="fas fa-mountain me-2 text-saffron"></i>North India</a></li>
                        <li><a class="dropdown-item" href="<?= SITE_URL ?>/package-list.php?region=South"><i class="fas fa-umbrella-beach me-2 text-saffron"></i>South India</a></li>
                        <li><a class="dropdown-item" href="<?= SITE_URL ?>/package-list.php?region=East"><i class="fas fa-tree me-2 text-saffron"></i>East India</a></li>
                        <li><a class="dropdown-item" href="<?= SITE_URL ?>/package-list.php?region=West"><i class="fas fa-sun me-2 text-saffron"></i>West India</a></li>
                        <li><a class="dropdown-item" href="<?= SITE_URL ?>/package-list.php?region=Northeast"><i class="fas fa-leaf me-2 text-saffron"></i>Northeast India</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $current_page==='enquiry.php'?'active':'' ?>" href="<?= SITE_URL ?>/enquiry.php">
                        <i class="fas fa-headset me-1"></i>Enquiry
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= SITE_URL ?>/page.php?type=aboutus">
                        <i class="fas fa-info-circle me-1"></i>About
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= SITE_URL ?>/page.php?type=contact">
                        <i class="fas fa-map-marker-alt me-1"></i>Contact
                    </a>
                </li>
            </ul>

            <!-- Right side nav -->
            <ul class="navbar-nav ms-auto align-items-center gap-1">
                <?php if (is_user_logged_in()): ?>
                    <!-- Wishlist icon -->
                    <li class="nav-item">
                        <a class="nav-link position-relative" href="<?= SITE_URL ?>/wishlist.php" title="My Wishlist">
                            <i class="fas fa-heart"></i>
                            <?php if ($wishlistCount > 0): ?>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:0.65rem;"><?= $wishlistCount ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <!-- User dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
                            <span class="d-none d-md-inline"><?= e($_SESSION['user_name'] ?? 'My Account') ?></span>
                            <span class="d-md-none"><i class="fas fa-user-circle fa-lg"></i></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li class="dropdown-header fw-600"><?= e($_SESSION['user_name'] ?? '') ?></li>
                            <li><a class="dropdown-item" href="<?= SITE_URL ?>/tour-history.php"><i class="fas fa-history me-2 text-saffron"></i>My Bookings</a></li>
                            <li><a class="dropdown-item" href="<?= SITE_URL ?>/wishlist.php"><i class="fas fa-heart me-2 text-saffron"></i>Wishlist</a></li>
                            <li><a class="dropdown-item" href="<?= SITE_URL ?>/issuetickets.php"><i class="fas fa-ticket-alt me-2 text-saffron"></i>Support</a></li>
                            <li><a class="dropdown-item" href="<?= SITE_URL ?>/profile.php"><i class="fas fa-user-cog me-2 text-saffron"></i>Profile</a></li>
                            <li><a class="dropdown-item" href="<?= SITE_URL ?>/change-password.php"><i class="fas fa-key me-2 text-saffron"></i>Change Password</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="<?= SITE_URL ?>/logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#signinModal">
                            <i class="fas fa-sign-in-alt me-1"></i>Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-white ms-2 py-1 px-3" href="#" data-bs-toggle="modal" data-bs-target="#signupModal">
                            Register
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<?php include_once __DIR__ . '/signin.php'; ?>
<?php include_once __DIR__ . '/signup.php'; ?>
