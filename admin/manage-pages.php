<?php
require_once 'includes/config.php';
require_admin_login();
$page_title = 'CMS Pages';

$activeTab = in_array($_GET['tab']??'', ['aboutus','privacy','terms','contact']) ? $_GET['tab'] : 'aboutus';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $type    = htmlspecialchars(trim($_POST['page_type']??''), ENT_QUOTES, 'UTF-8');
    $content = trim($_POST['page_content']??'');
    $allowed = ['aboutus','privacy','terms','contact'];
    if (in_array($type, $allowed) && !empty($content)) {
        // Check if exists
        $chk = $pdo->prepare("SELECT id FROM tblpages WHERE type=:t");
        $chk->execute([':t'=>$type]);
        if ($chk->fetch()) {
            $pdo->prepare("UPDATE tblpages SET detail=:d WHERE type=:t")->execute([':d'=>$content,':t'=>$type]);
        } else {
            $pdo->prepare("INSERT INTO tblpages (type,detail) VALUES (:t,:d)")->execute([':t'=>$type,':d'=>$content]);
        }
        set_flash('success', ucfirst($type) . ' page saved successfully!');
    }
    header("Location: manage-pages.php?tab=$type"); exit();
}

$pages = [];
$stmt = $pdo->query("SELECT * FROM tblpages");
foreach ($stmt->fetchAll() as $row) $pages[$row['type']] = $row;

include 'includes/header.php';
?>

<?= get_flash() ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0 fw-600"><i class="fas fa-file-alt me-2 text-saffron"></i>CMS Pages</h5>
</div>

<!-- Tab Navigation -->
<ul class="nav nav-tabs mb-4">
    <?php foreach (['aboutus'=>'About Us','privacy'=>'Privacy Policy','terms'=>'Terms of Use','contact'=>'Contact'] as $tab=>$label): ?>
    <li class="nav-item">
        <a class="nav-link <?= $activeTab===$tab?'active':'' ?>" href="?tab=<?= $tab ?>"><?= $label ?></a>
    </li>
    <?php endforeach; ?>
</ul>

<div class="admin-card">
    <div class="card-header-title"><i class="fas fa-edit"></i>Editing: <?= ['aboutus'=>'About Us','privacy'=>'Privacy Policy','terms'=>'Terms of Use','contact'=>'Contact'][$activeTab] ?></div>
    <form method="POST">
        <?= csrf_field() ?>
        <input type="hidden" name="page_type" value="<?= e($activeTab) ?>">
        <!-- Quill Editor -->
        <div id="quillEditor" style="min-height:350px;"></div>
        <input type="hidden" name="page_content" id="PackageDetails" value="<?= htmlspecialchars(html_entity_decode($pages[$activeTab]['detail'] ?? '', ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8') ?>">
        <div class="mt-3">
            <button type="submit" class="btn btn-saffron"><i class="fas fa-save me-2"></i>Save Page</button>
            <a href="<?= SITE_URL ?>/page.php?type=<?= $activeTab ?>" target="_blank" class="btn btn-outline-saffron ms-2">
                <i class="fas fa-external-link-alt me-1"></i>Preview
            </a>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
