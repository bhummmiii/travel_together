<?php
require_once 'includes/config.php';
$page_title = 'Send Enquiry';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $fullname = htmlspecialchars(trim($_POST['fullname'] ?? ''), ENT_QUOTES, 'UTF-8');
    $email    = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $mobile   = trim($_POST['mobile'] ?? '');
    $subject  = htmlspecialchars(trim($_POST['subject'] ?? ''), ENT_QUOTES, 'UTF-8');
    $desc     = htmlspecialchars(trim($_POST['description'] ?? ''), ENT_QUOTES, 'UTF-8');

    $error = '';
    if (!$fullname || !$email || !$mobile || !$subject || !$desc) {
        $error = 'All fields are required.';
    } elseif (!preg_match('/^\d{10}$/', $mobile)) {
        $error = 'Mobile number must be 10 digits.';
    }

    if (!$error) {
        $stmt = $pdo->prepare("INSERT INTO tblenquiry (FullName, EmailId, MobileNumber, Subject, Description) VALUES (:fn, :email, :mob, :subject, :desc)");
        $stmt->execute([':fn' => $fullname, ':email' => $email, ':mob' => $mobile, ':subject' => $subject, ':desc' => $desc]);
        set_flash('success', 'Thank you for your enquiry! Our team will get back to you within 24 hours.');
        header("Location: enquiry.php");
        exit();
    } else {
        set_flash('danger', $error);
    }
}

include 'includes/header.php';
?>
<div class="breadcrumb-india">
    <div class="container">
        <h1><i class="fas fa-headset me-2"></i>Send an Enquiry</h1>
        <nav><ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active">Enquiry</li>
        </ol></nav>
    </div>
</div>

<section class="section-pad">
    <div class="container">
        <?= get_flash() ?>
        <div class="row g-4 justify-content-center">
            <div class="col-lg-7 wow fadeInLeft">
                <div class="admin-card">
                    <div class="card-header-title"><i class="fas fa-paper-plane"></i>Send Your Enquiry</div>
                    <form method="POST" novalidate>
                        <?= csrf_field() ?>
                        <!-- Honeypot field -->
                        <div style="display:none;"><input type="text" name="website" value=""></div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Full Name *</label>
                                <input type="text" class="form-control" name="fullname" placeholder="Your full name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Mobile Number *</label>
                                <input type="tel" class="form-control" name="mobile" placeholder="10-digit mobile" pattern="\d{10}" maxlength="10" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Email Address *</label>
                                <input type="email" class="form-control" name="email" placeholder="you@example.com" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Subject *</label>
                                <select class="form-select" name="subject" required>
                                    <option value="">-- Select Subject --</option>
                                    <option>Package Information</option>
                                    <option>Group Booking Query</option>
                                    <option>Custom Tour Request</option>
                                    <option>Pricing & Discounts</option>
                                    <option>Visa & Travel Documents</option>
                                    <option>General Query</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Description *</label>
                                <textarea class="form-control" name="description" rows="5" placeholder="Tell us about your travel plans, destination preferences, budget, group size..." required minlength="20"></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-saffron btn-lg">
                                    <i class="fas fa-paper-plane me-2"></i>Submit Enquiry
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Contact Info sidebar -->
            <div class="col-lg-4 wow fadeInRight">
                <div class="admin-card mb-4">
                    <div class="card-header-title"><i class="fas fa-info-circle"></i>Contact Information</div>
                    <ul class="list-unstyled" style="font-size:0.9rem;">
                        <li class="mb-3"><i class="fas fa-map-marker-alt text-saffron me-2 fa-fw"></i><strong>Address:</strong><br>
                            <span class="ms-4 text-muted">Janpath, Connaught Place, New Delhi - 110001</span></li>
                        <li class="mb-3"><i class="fas fa-phone text-saffron me-2 fa-fw"></i><strong>Toll Free:</strong><br>
                            <span class="ms-4 text-muted">1800-11-1363 (Mon–Sat, 9AM–6PM)</span></li>
                        <li class="mb-3"><i class="fas fa-envelope text-saffron me-2 fa-fw"></i><strong>Email:</strong><br>
                            <span class="ms-4 text-muted">info@incredibleindia.com</span></li>
                        <li><i class="fas fa-clock text-saffron me-2 fa-fw"></i><strong>Response Time:</strong><br>
                            <span class="ms-4 text-muted">Within 24 business hours</span></li>
                    </ul>
                </div>
                <div class="admin-card">
                    <div class="card-header-title"><i class="fas fa-question-circle"></i>Popular Questions</div>
                    <div class="accordion accordion-flush" id="faqAccordion">
                        <?php $faqs = [
                            ['Can I customize a package?', 'Yes! All our packages are fully customizable. Share your preferences and we\'ll design a perfect itinerary.'],
                            ['What is the cancellation policy?', 'Cancellations 7+ days before departure get 80% refund. Less than 7 days — no refund.'],
                            ['Do you arrange visa assistance?', 'We provide guidance and document checklists for international packages. Visa fee is separate.'],
                        ];
                        foreach ($faqs as $fi => $faq): ?>
                        <div class="accordion-item border-0">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed p-2" style="font-size:0.85rem; background:transparent; color:var(--text-dark);" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#faq<?= $fi ?>">
                                    <?= $faq[0] ?>
                                </button>
                            </h2>
                            <div id="faq<?= $fi ?>" class="accordion-collapse collapse">
                                <div class="accordion-body pt-0 px-2 pb-2" style="font-size:0.82rem; color:var(--text-light);"><?= $faq[1] ?></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
