<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? e($page_title) . ' — ' : '' ?>Admin | Incredible India TMS</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🇮🇳</text></svg>">
    <!-- Bootstrap 5 (local) -->
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/vendor/bootstrap/css/bootstrap.min.css">
    <!-- Font Awesome (local) -->
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/vendor/fontawesome/css/all.min.css">
    <!-- Quill.js (local) -->
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/vendor/quill/css/quill.snow.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= SITE_URL ?>/css/style.css">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@700&display=swap');
        .fw-600 { font-weight: 600; }
    </style>
</head>
<body class="admin-body">

<!-- Sidebar -->
<aside class="sidebar" id="adminSidebar">
    <div class="brand">
        <i class="fas fa-map-marked-alt me-2" style="color:var(--india-saffron)"></i>
        Incredible <span>India</span>
        <div style="font-size:0.65rem; opacity:0.5; font-family:'Poppins',sans-serif; font-weight:400; margin-top:2px;">Admin Panel v1.0</div>
    </div>

    <nav class="mt-2">
        <div class="nav-section">Main</div>
        <a class="nav-link <?= basename($_SERVER['PHP_SELF'])==='dashboard.php'?'active':'' ?>" href="<?= ADMIN_URL ?>/dashboard.php">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>

        <div class="nav-section">Packages</div>
        <a class="nav-link <?= basename($_SERVER['PHP_SELF'])==='create-package.php'?'active':'' ?>" href="<?= ADMIN_URL ?>/create-package.php">
            <i class="fas fa-plus-circle"></i> Create Package
        </a>
        <a class="nav-link <?= basename($_SERVER['PHP_SELF'])==='manage-packages.php'?'active':'' ?>" href="<?= ADMIN_URL ?>/manage-packages.php">
            <i class="fas fa-suitcase"></i> Manage Packages
        </a>

        <div class="nav-section">Users & Bookings</div>
        <a class="nav-link <?= basename($_SERVER['PHP_SELF'])==='manage-users.php'?'active':'' ?>" href="<?= ADMIN_URL ?>/manage-users.php">
            <i class="fas fa-users"></i> Manage Users
        </a>
        <a class="nav-link <?= basename($_SERVER['PHP_SELF'])==='manage-bookings.php'?'active':'' ?>" href="<?= ADMIN_URL ?>/manage-bookings.php">
            <i class="fas fa-calendar-check"></i> Manage Bookings
        </a>

        <div class="nav-section">Support</div>
        <a class="nav-link <?= basename($_SERVER['PHP_SELF'])==='manage-enquiries.php'?'active':'' ?>" href="<?= ADMIN_URL ?>/manage-enquiries.php">
            <i class="fas fa-headset"></i> Enquiries
        </a>
        <a class="nav-link <?= basename($_SERVER['PHP_SELF'])==='manageissues.php'?'active':'' ?>" href="<?= ADMIN_URL ?>/manageissues.php">
            <i class="fas fa-ticket-alt"></i> Support Tickets
        </a>

        <div class="nav-section">Reviews & CMS</div>
        <a class="nav-link <?= basename($_SERVER['PHP_SELF'])==='manage-reviews.php'?'active':'' ?>" href="<?= ADMIN_URL ?>/manage-reviews.php">
            <i class="fas fa-star"></i> Reviews
        </a>
        <a class="nav-link <?= basename($_SERVER['PHP_SELF'])==='manage-pages.php'?'active':'' ?>" href="<?= ADMIN_URL ?>/manage-pages.php">
            <i class="fas fa-file-alt"></i> CMS Pages
        </a>

        <div class="nav-section">Account</div>
        <a class="nav-link <?= basename($_SERVER['PHP_SELF'])==='profile.php'?'active':'' ?>" href="<?= ADMIN_URL ?>/profile.php">
            <i class="fas fa-user-circle"></i> My Profile
        </a>
        <a class="nav-link <?= basename($_SERVER['PHP_SELF'])==='change-password.php'?'active':'' ?>" href="<?= ADMIN_URL ?>/change-password.php">
            <i class="fas fa-key"></i> Change Password
        </a>
        <a class="nav-link text-danger" href="<?= ADMIN_URL ?>/logout.php">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </nav>
</aside>

<!-- Top Bar -->
<div class="admin-topbar">
    <div class="d-flex align-items-center gap-3">
        <button class="btn btn-sm btn-outline-secondary d-lg-none" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
        <h6 class="mb-0 fw-600 d-none d-md-block"><?= isset($page_title) ? e($page_title) : 'Admin Panel' ?></h6>
    </div>
    <div class="d-flex align-items-center gap-3">
        <a href="<?= SITE_URL ?>/index.php" target="_blank" class="btn btn-sm btn-outline-saffron">
            <i class="fas fa-external-link-alt me-1"></i>View Site
        </a>
        <div class="dropdown">
            <button class="btn btn-sm d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['admin_name'] ?? 'Admin') ?>&background=FF6B00&color=fff&size=32"
                     style="width:32px; height:32px; border-radius:50%;" alt="Admin">
                <span class="d-none d-md-inline fw-600" style="font-size:0.85rem;"><?= e($_SESSION['admin_name'] ?? 'Admin') ?></span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="<?= ADMIN_URL ?>/profile.php"><i class="fas fa-user me-2 text-saffron"></i>Profile</a></li>
                <li><a class="dropdown-item" href="<?= ADMIN_URL ?>/change-password.php"><i class="fas fa-key me-2 text-saffron"></i>Change Password</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-danger" href="<?= ADMIN_URL ?>/logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
            </ul>
        </div>
    </div>
</div>

<!-- Main Content -->
<main class="admin-content">
<script>
document.getElementById('sidebarToggle')?.addEventListener('click', function() {
    document.getElementById('adminSidebar').classList.toggle('show');
});
</script>
