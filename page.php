<?php
require_once 'includes/config.php';
$type = htmlspecialchars(trim($_GET['type'] ?? 'aboutus'), ENT_QUOTES, 'UTF-8');
$allowed_types = ['aboutus', 'privacy', 'terms', 'contact'];
if (!in_array($type, $allowed_types)) { header("Location: index.php"); exit(); }

$stmt = $pdo->prepare("SELECT * FROM tblpages WHERE type = :type LIMIT 1");
$stmt->execute([':type' => $type]);
$page_data = $stmt->fetch();

$titleMap = ['aboutus'=>'About Us','privacy'=>'Privacy Policy','terms'=>'Terms of Use','contact'=>'Contact Us'];
$page_title = $titleMap[$type] ?? 'Page';

include 'includes/header.php';
?>
<div class="breadcrumb-india">
    <div class="container">
        <h1><?= e($page_title) ?></h1>
        <nav><ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active"><?= e($page_title) ?></li>
        </ol></nav>
    </div>
</div>

<section class="section-pad">
    <div class="container">
        <?php if ($type === 'contact'): ?>
        <!-- Google Maps for Contact Page -->
        <div class="row g-4 mb-4">
            <div class="col-12">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3502.0!2d77.2167!3d28.6315!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390cfd2b8e54d7f1%3A0x8d5f7e0b7e20b254!2sConnaught%20Place%2C%20New%20Delhi!5e0!3m2!1sen!2sin!4v1700000000"
                    width="100%" height="320" style="border:0; border-radius:var(--border-radius);" allowfullscreen loading="lazy"></iframe>
            </div>
        </div>
        <?php endif; ?>

        <div class="row justify-content-center">
            <div class="col-lg-9 wow fadeInUp">
                <div class="admin-card" style="font-size:0.95rem; line-height:1.9; color:var(--text-light);">
                    <?php if ($page_data): ?>
                        <?= html_entity_decode($page_data['detail'], ENT_QUOTES, 'UTF-8') ?>
                    <?php else: ?>
                        <p>Content coming soon.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php include 'includes/footer.php'; ?>
