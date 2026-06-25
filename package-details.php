<?php
require_once 'includes/config.php';

$id = intval($_GET['id'] ?? 0);
if (!$id) { header("Location: package-list.php"); exit(); }

// Fetch package
$stmt = $pdo->prepare("SELECT * FROM tbltourpackages WHERE PackageId = :id AND IsActive = 1");
$stmt->execute([':id' => $id]);
$pkg = $stmt->fetch();
if (!$pkg) { header("Location: package-list.php"); exit(); }

$page_title = $pkg['PackageName'];
$priceDisplay = $pkg['DiscountedPrice'] ?? $pkg['PackagePrice'];

// Handle booking
if (isset($_POST['action']) && $_POST['action'] === 'book') {
    require_user_login();
    verify_csrf();
    $fromDate = htmlspecialchars(trim($_POST['from_date'] ?? ''), ENT_QUOTES, 'UTF-8');
    $toDate   = htmlspecialchars(trim($_POST['to_date'] ?? ''), ENT_QUOTES, 'UTF-8');
    $persons  = max(1, min(intval($_POST['persons'] ?? 1), (int)$pkg['MaxPersons']));
    $comment  = htmlspecialchars(trim($_POST['comment'] ?? ''), ENT_QUOTES, 'UTF-8');
    $total    = $persons * $priceDisplay;

    if (empty($fromDate) || empty($toDate)) {
        set_flash('danger', 'Please select travel dates.');
    } elseif (strtotime($toDate) <= strtotime($fromDate)) {
        set_flash('danger', 'Check-out date must be after check-in date.');
    } else {
        $ins = $pdo->prepare("INSERT INTO tblbooking (PackageId, UserEmail, NumberOfPersons, FromDate, ToDate, Comment, TotalAmount) VALUES (:pid, :email, :persons, :from, :to, :comment, :total)");
        $ins->execute([
            ':pid' => $id, ':email' => $_SESSION['login'],
            ':persons' => $persons, ':from' => $fromDate, ':to' => $toDate,
            ':comment' => $comment, ':total' => $total,
        ]);
        $bookingId = $pdo->lastInsertId();
        header("Location: thankyou.php?bid=" . $bookingId);
        exit();
    }
}

// Handle review submission
if (isset($_POST['action']) && $_POST['action'] === 'review') {
    require_user_login();
    verify_csrf();
    $rating = max(1, min(5, intval($_POST['rating'] ?? 0)));
    $review = htmlspecialchars(trim($_POST['review_text'] ?? ''), ENT_QUOTES, 'UTF-8');
    if ($rating && !empty($review)) {
        // Check if user already reviewed
        $chk = $pdo->prepare("SELECT id FROM tblreviews WHERE PackageId=:pid AND UserEmail=:email");
        $chk->execute([':pid' => $id, ':email' => $_SESSION['login']]);
        if ($chk->fetch()) {
            set_flash('warning', 'You have already submitted a review for this package.');
        } else {
            $ins = $pdo->prepare("INSERT INTO tblreviews (PackageId, UserEmail, Rating, ReviewText) VALUES (:pid, :email, :rating, :review)");
            $ins->execute([':pid' => $id, ':email' => $_SESSION['login'], ':rating' => $rating, ':review' => $review]);
            set_flash('success', 'Review submitted! It will appear after admin approval.');
        }
    }
    header("Location: package-details.php?id=$id#reviews");
    exit();
}

// Fetch approved reviews
$reviewStmt = $pdo->prepare("SELECT r.*, u.FullName FROM tblreviews r LEFT JOIN tblusers u ON r.UserEmail = u.EmailId WHERE r.PackageId = :pid AND r.IsApproved = 1 ORDER BY r.PostingDate DESC");
$reviewStmt->execute([':pid' => $id]);
$reviews = $reviewStmt->fetchAll();

// Avg rating
$avgRating = 0;
if (!empty($reviews)) {
    $avgRating = array_sum(array_column($reviews, 'Rating')) / count($reviews);
}

// Similar packages
$simStmt = $pdo->prepare("SELECT * FROM tbltourpackages WHERE PackageType=:type AND PackageId!=:id AND IsActive=1 ORDER BY RAND() LIMIT 3");
$simStmt->execute([':type' => $pkg['PackageType'], ':id' => $id]);
$similar = $simStmt->fetchAll();

// Is package in user's wishlist?
$inWishlist = false;
if (is_user_logged_in()) {
    $ws = $pdo->prepare("SELECT id FROM tblwishlist WHERE UserEmail=:e AND PackageId=:pid");
    $ws->execute([':e' => $_SESSION['login'], ':pid' => $id]);
    $inWishlist = (bool)$ws->fetch();
}

$features = array_filter(array_map('trim', explode(',', $pkg['PackageFeatures'] ?? '')));

include 'includes/header.php';
?>

<!-- Breadcrumb -->
<div class="breadcrumb-india">
    <div class="container">
        <h1><?= e($pkg['PackageName']) ?></h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="package-list.php">Packages</a></li>
                <li class="breadcrumb-item active"><?= e($pkg['PackageName']) ?></li>
            </ol>
        </nav>
    </div>
</div>

<section class="section-pad">
    <div class="container">
        <?= get_flash() ?>
        <div class="row g-4">
            <!-- ─── Left: Package Details ─── -->
            <div class="col-lg-8">
                <!-- Hero Image -->
                <div class="package-hero mb-4" style="background-image: url('<?= get_destination_image($pkg['PackageLocation'], 900, 500, $pkg['PackageId']) ?>')">>
                    <div class="hero-info">
                        <div class="d-flex gap-2 flex-wrap">
                            <span class="badge" style="background:var(--india-saffron)"><?= e($pkg['PackageType']) ?></span>
                            <span class="badge" style="background:var(--india-green)"><?= e($pkg['PackageRegion']) ?> India</span>
                        </div>
                    </div>
                </div>

                <!-- Package Meta -->
                <div class="d-flex flex-wrap gap-3 mb-4 p-3 rounded-india shadow-india bg-white">
                    <div class="text-center px-3"><i class="fas fa-map-marker-alt fa-lg text-saffron mb-1 d-block"></i><small class="text-muted">Location</small><div class="fw-600"><?= e($pkg['PackageLocation']) ?></div></div>
                    <div class="vr"></div>
                    <div class="text-center px-3"><i class="fas fa-clock fa-lg text-saffron mb-1 d-block"></i><small class="text-muted">Duration</small><div class="fw-600"><?= e($pkg['PackageDuration']) ?></div></div>
                    <div class="vr"></div>
                    <div class="text-center px-3"><i class="fas fa-users fa-lg text-saffron mb-1 d-block"></i><small class="text-muted">Max Persons</small><div class="fw-600"><?= (int)$pkg['MaxPersons'] ?></div></div>
                    <div class="vr"></div>
                    <div class="text-center px-3"><i class="fas fa-star fa-lg text-warning mb-1 d-block"></i><small class="text-muted">Rating</small><div class="fw-600"><?= $avgRating ? number_format($avgRating, 1) : 'N/A' ?> (<?= count($reviews) ?>)</div></div>
                    <div class="ms-auto">
                        <?php if (is_user_logged_in()): ?>
                        <button class="btn btn-sm <?= $inWishlist ? 'btn-danger' : 'btn-outline-danger' ?>" id="wishlistBtn" onclick="toggleWishlistDetail(<?= $id ?>)">
                            <i class="fas fa-heart me-1"></i><?= $inWishlist ? 'Saved' : 'Save' ?>
                        </button>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Features -->
                <?php if (!empty($features)): ?>
                <div class="admin-card mb-4">
                    <div class="card-header-title"><i class="fas fa-check-circle"></i>Package Includes</div>
                    <div class="row g-2">
                        <?php foreach ($features as $f): ?>
                        <div class="col-md-6 col-sm-6">
                            <div class="d-flex align-items-center gap-2">
                                <i class="fas fa-check-circle text-success"></i>
                                <span style="font-size:0.88rem;"><?= e($f) ?></span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Package Details -->
                <div class="admin-card mb-4">
                    <div class="card-header-title"><i class="fas fa-map-marked-alt"></i>Package Details & Itinerary</div>
                    <div class="package-detail-content" style="font-size:0.92rem; line-height:1.8; color:var(--text-light);">
                        <?= html_entity_decode($pkg['PackageDetails'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                    </div>
                </div>

                <!-- Reviews Section -->
                <div class="admin-card" id="reviews">
                    <div class="card-header-title"><i class="fas fa-star"></i>Traveler Reviews (<?= count($reviews) ?>)</div>
                    <?php if (!empty($reviews)): ?>
                    <div class="mb-3 p-3 rounded" style="background:var(--bg-light);">
                        <div class="d-flex align-items-center gap-3">
                            <div style="font-size:2.5rem; font-weight:700; color:var(--india-saffron);"><?= number_format($avgRating, 1) ?></div>
                            <div>
                                <div class="stars-display mb-1">
                                    <?php for ($s = 1; $s <= 5; $s++): ?>
                                        <i class="<?= $s <= round($avgRating) ? 'fas' : 'far' ?> fa-star"></i>
                                    <?php endfor; ?>
                                </div>
                                <small class="text-muted">Based on <?= count($reviews) ?> review<?= count($reviews)!=1?'s':'' ?></small>
                            </div>
                        </div>
                    </div>
                    <?php foreach ($reviews as $rv): ?>
                    <div class="border-bottom py-3">
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <strong><?= e($rv['FullName'] ?? 'Anonymous') ?></strong>
                            <small class="text-muted"><?= date('d M Y', strtotime($rv['PostingDate'])) ?></small>
                        </div>
                        <div class="stars-display mb-2" style="font-size:0.85rem;">
                            <?php for ($s = 1; $s <= 5; $s++): ?>
                                <i class="<?= $s <= $rv['Rating'] ? 'fas' : 'far' ?> fa-star" style="color:#ffc107;"></i>
                            <?php endfor; ?>
                        </div>
                        <p style="font-size:0.88rem; color:var(--text-light); margin:0;"><?= e($rv['ReviewText']) ?></p>
                    </div>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <p class="text-muted">No reviews yet. Be the first to share your experience!</p>
                    <?php endif; ?>

                    <!-- Review Form for logged-in users -->
                    <?php if (is_user_logged_in()): ?>
                    <div class="mt-4">
                        <h6 class="mb-3">Write Your Review</h6>
                        <form method="POST">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="review">
                            <div class="mb-3">
                                <label class="form-label">Your Rating *</label>
                                <div class="star-rating-input">
                                    <?php for ($s = 5; $s >= 1; $s--): ?>
                                    <input type="radio" name="rating" id="star<?= $s ?>" value="<?= $s ?>" required>
                                    <label for="star<?= $s ?>"><i class="fas fa-star"></i></label>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Your Review *</label>
                                <textarea class="form-control" name="review_text" rows="3" placeholder="Share your travel experience..." required minlength="20"></textarea>
                            </div>
                            <button type="submit" class="btn btn-saffron"><i class="fas fa-paper-plane me-2"></i>Submit Review</button>
                        </form>
                    </div>
                    <?php else: ?>
                    <div class="mt-3 p-3 rounded" style="background:var(--bg-light);">
                        <a href="#" data-bs-toggle="modal" data-bs-target="#signinModal" class="text-saffron fw-600">Login</a> to write a review.
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- ─── Right: Booking Card ─── -->
            <div class="col-lg-4">
                <div class="booking-card">
                    <div class="mb-3">
                        <span class="price-big">₹<?= number_format($priceDisplay) ?></span>
                        <span class="text-muted" style="font-size:0.85rem;"> per person</span>
                        <?php if ($pkg['DiscountedPrice']): ?>
                        <div><del class="text-muted" style="font-size:0.9rem;">₹<?= number_format($pkg['PackagePrice']) ?></del>
                        <span class="badge bg-success ms-1"><?= round((($pkg['PackagePrice']-$pkg['DiscountedPrice'])/$pkg['PackagePrice'])*100) ?>% OFF</span></div>
                        <?php endif; ?>
                    </div>

                    <?php if (is_user_logged_in()): ?>
                    <form method="POST" id="bookingForm">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="book">
                        <div class="mb-3">
                            <label class="form-label">Check-in Date *</label>
                            <input type="date" class="form-control" name="from_date" id="fromDate" min="<?= date('Y-m-d') ?>" required onchange="checkAvailability(); calcTotal();">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Check-out Date *</label>
                            <input type="date" class="form-control" name="to_date" id="toDate" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" required onchange="checkAvailability();">
                        </div>
                        <div id="availabilityBadge" class="mb-3" style="display:none;"></div>
                        <div class="mb-3">
                            <label class="form-label">Number of Persons *</label>
                            <select class="form-select" name="persons" id="persons" onchange="calcTotal()">
                                <?php for ($p = 1; $p <= (int)$pkg['MaxPersons']; $p++): ?>
                                <option value="<?= $p ?>"><?= $p ?> Person<?= $p>1?'s':'' ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <!-- Dynamic Price Calculator -->
                        <div class="price-calculator">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="total-label">Price per person:</span>
                                <span id="unitPrice">₹<?= number_format($priceDisplay) ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <span class="total-label">Persons:</span>
                                <span id="personsDisplay">1</span>
                            </div>
                            <hr style="margin:8px 0;">
                            <div class="d-flex justify-content-between">
                                <span class="fw-600">Total Amount:</span>
                                <span class="total-amount" id="totalAmount">₹<?= number_format($priceDisplay) ?></span>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Special Requests <small class="text-muted">(optional)</small></label>
                            <textarea class="form-control" name="comment" rows="2" placeholder="Any special requests..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-saffron w-100 btn-lg" id="bookBtn">
                            <i class="fas fa-calendar-check me-2"></i>Book Now
                        </button>
                    </form>
                    <?php else: ?>
                    <div class="text-center py-3">
                        <p class="text-muted mb-3">Please login to book this package.</p>
                        <button class="btn btn-saffron w-100 btn-lg" data-bs-toggle="modal" data-bs-target="#signinModal">
                            <i class="fas fa-sign-in-alt me-2"></i>Login to Book
                        </button>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Similar Packages -->
        <?php if (!empty($similar)): ?>
        <div class="mt-5">
            <h4 class="mb-4"><i class="fas fa-compass me-2 text-saffron"></i>Similar Packages</h4>
            <div class="row g-4">
                <?php foreach ($similar as $sp): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="package-card card h-100">
                        <div class="img-wrapper">
                            <img src="<?= get_destination_image($sp['PackageLocation'], 400, 250, $sp['PackageId']) ?>" class="card-img-top" alt="<?= e($sp['PackageName']) ?>">
                            <span class="type-badge"><?= e($sp['PackageType']) ?></span>
                        </div>
                        <div class="card-body">
                            <div class="location"><i class="fas fa-map-marker-alt"></i><?= e($sp['PackageLocation']) ?></div>
                            <h5 class="card-title"><?= e($sp['PackageName']) ?></h5>
                            <div class="price-row">
                                <span class="price">₹<?= number_format($sp['DiscountedPrice'] ?? $sp['PackagePrice']) ?></span>
                            </div>
                        </div>
                        <div class="card-footer">
                            <a href="package-details.php?id=<?= $sp['PackageId'] ?>" class="btn btn-saffron w-100">View Details</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php
$unitPrice = $priceDisplay;
$extra_scripts = <<<SCRIPTS
<script>
const unitPrice = {$unitPrice};

function calcTotal() {
    const persons = parseInt(document.getElementById('persons').value) || 1;
    const total = persons * unitPrice;
    document.getElementById('personsDisplay').textContent = persons;
    document.getElementById('totalAmount').textContent = '₹' + total.toLocaleString('en-IN');
}

function checkAvailability() {
    const from = document.getElementById('fromDate').value;
    const to   = document.getElementById('toDate').value;
    if (!from || !to) return;
    // Set min for toDate
    document.getElementById('toDate').min = from;
    const badge = document.getElementById('availabilityBadge');
    badge.style.display = 'block';
    badge.innerHTML = '<span class="spinner-border spinner-border-sm text-saffron me-2"></span> Checking availability...';
    $.ajax({
        url: 'check_availability.php',
        method: 'POST',
        data: { package_id: {$id}, from_date: from, to_date: to, csrf_token: $('[name=csrf_token]').first().val() },
        dataType: 'json',
        success: function(res) {
            if (res.available) {
                badge.innerHTML = '<span class="badge availability-badge bg-success"><i class="fas fa-check-circle me-1"></i>Available for selected dates!</span>';
                document.getElementById('bookBtn').disabled = false;
            } else {
                badge.innerHTML = '<span class="badge availability-badge bg-danger"><i class="fas fa-times-circle me-1"></i>Dates not available. Please choose different dates.</span>';
                document.getElementById('bookBtn').disabled = true;
            }
        },
        error: function() {
            badge.innerHTML = '<span class="text-muted" style="font-size:0.8rem;">Could not verify availability.</span>';
        }
    });
}

function toggleWishlistDetail(packageId) {
    $.ajax({
        url: 'toggle_wishlist.php',
        method: 'POST',
        data: { package_id: packageId, csrf_token: $('[name=csrf_token]').first().val() },
        dataType: 'json',
        success: function(res) {
            const btn = document.getElementById('wishlistBtn');
            if (res.status === 'added') { btn.className = 'btn btn-sm btn-danger'; btn.innerHTML = '<i class="fas fa-heart me-1"></i>Saved'; }
            else if (res.status === 'removed') { btn.className = 'btn btn-sm btn-outline-danger'; btn.innerHTML = '<i class="fas fa-heart me-1"></i>Save'; }
        }
    });
}
</script>
SCRIPTS;
include 'includes/footer.php';
?>
