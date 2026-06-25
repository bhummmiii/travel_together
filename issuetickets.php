<?php
require_once 'includes/config.php';
require_user_login();
$page_title = 'Support Tickets';

// Handle ticket submission
if (isset($_POST['action']) && $_POST['action'] === 'submit_ticket') {
    verify_csrf();
    $issue = htmlspecialchars(trim($_POST['issue_type'] ?? ''), ENT_QUOTES, 'UTF-8');
    $desc  = htmlspecialchars(trim($_POST['issue_desc'] ?? ''), ENT_QUOTES, 'UTF-8');
    if (!empty($issue) && !empty($desc)) {
        $stmt = $pdo->prepare("INSERT INTO tblissues (UserEmail, Issue, Description) VALUES (:email, :issue, :desc)");
        $stmt->execute([':email' => $_SESSION['login'], ':issue' => $issue, ':desc' => $desc]);
        set_flash('success', 'Support ticket submitted! Our team will respond within 24 hours.');
    } else {
        set_flash('danger', 'Please fill in all required fields.');
    }
    header("Location: issuetickets.php");
    exit();
}

// Fetch user's tickets
$tickets = $pdo->prepare("SELECT * FROM tblissues WHERE UserEmail = :email ORDER BY PostingDate DESC");
$tickets->execute([':email' => $_SESSION['login']]);
$tickets = $tickets->fetchAll();

include 'includes/header.php';
?>
<div class="breadcrumb-india">
    <div class="container">
        <h1><i class="fas fa-ticket-alt me-2"></i>Support Tickets</h1>
        <nav><ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active">Support</li>
        </ol></nav>
    </div>
</div>

<section class="section-pad">
    <div class="container">
        <?= get_flash() ?>
        <div class="row g-4">
            <!-- Submit Ticket -->
            <div class="col-lg-5 wow fadeInLeft">
                <div class="admin-card">
                    <div class="card-header-title"><i class="fas fa-plus-circle"></i>Raise New Ticket</div>
                    <form method="POST">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="submit_ticket">
                        <div class="mb-3">
                            <label class="form-label">Issue Category *</label>
                            <select class="form-select" name="issue_type" required>
                                <option value="">-- Select Category --</option>
                                <option>Booking Issue</option>
                                <option>Refund Request</option>
                                <option>Guide Complaint</option>
                                <option>Payment Issue</option>
                                <option>Package Query</option>
                                <option>Other</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Describe Your Issue *</label>
                            <textarea class="form-control" name="issue_desc" rows="5" placeholder="Describe your issue in detail — include booking ID if relevant..." required minlength="20"></textarea>
                        </div>
                        <button type="submit" class="btn btn-saffron w-100">
                            <i class="fas fa-paper-plane me-2"></i>Submit Ticket
                        </button>
                    </form>
                </div>
            </div>

            <!-- Ticket History -->
            <div class="col-lg-7 wow fadeInRight">
                <div class="admin-card">
                    <div class="card-header-title"><i class="fas fa-list"></i>Your Tickets (<?= count($tickets) ?>)</div>
                    <?php if (empty($tickets)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                        <p class="text-muted">No support tickets yet. All looks good!</p>
                    </div>
                    <?php else: ?>
                    <?php foreach ($tickets as $t): ?>
                    <div class="border rounded-india p-3 mb-3">
                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                            <div>
                                <span class="fw-600">#<?= $t['id'] ?> — <?= e($t['Issue']) ?></span>
                                <div class="text-muted" style="font-size:0.78rem;"><?= date('d M Y, h:i A', strtotime($t['PostingDate'])) ?></div>
                            </div>
                            <?php
                            $badgeMap = ['Open'=>'badge-open','In Progress'=>'badge-inprogress','Resolved'=>'badge-resolved'];
                            $badgeClass = $badgeMap[$t['Status']] ?? 'bg-secondary';
                            ?>
                            <span class="badge <?= $badgeClass ?> px-3 py-2"><?= e($t['Status']) ?></span>
                        </div>
                        <p class="mt-2 mb-0" style="font-size:0.85rem; color:var(--text-light);"><?= e($t['Description']) ?></p>
                        <?php if ($t['AdminRemark']): ?>
                        <div class="mt-2 p-2 rounded" style="background:var(--bg-light); border-left:3px solid var(--india-green);">
                            <small class="fw-600 text-success"><i class="fas fa-reply me-1"></i>Admin Response:</small>
                            <p class="mb-0 mt-1" style="font-size:0.82rem;"><?= e($t['AdminRemark']) ?></p>
                            <small class="text-muted"><?= $t['AdminRemarkDate'] ? date('d M Y', strtotime($t['AdminRemarkDate'])) : '' ?></small>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
