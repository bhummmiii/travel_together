<?php
require_once 'includes/config.php';
$page_title = 'Home';

// ─── Handle Login POST (must be before ANY output) ────────────
if (isset($_POST['action']) && $_POST['action'] === 'login') {
    verify_csrf();
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $_SESSION['login_error'] = 'Please fill in all fields.';
    } else {
        $stmt = $pdo->prepare("SELECT id, FullName, EmailId, Password FROM tblusers WHERE EmailId = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['Password'])) {
            session_regenerate_id(true);
            $_SESSION['login']         = $user['EmailId'];
            $_SESSION['user_id']       = $user['id'];
            $_SESSION['user_name']     = $user['FullName'];
            $_SESSION['last_activity'] = time();
            set_flash('success', 'Welcome back, ' . $user['FullName'] . '!');
            header("Location: " . SITE_URL . "/index.php");
            exit();
        } else {
            $_SESSION['login_error'] = 'Invalid email or password.';
        }
    }
    header("Location: " . SITE_URL . "/index.php?login=1");
    exit();
}

// ─── Handle Register POST (must be before ANY output) ─────────
if (isset($_POST['action']) && $_POST['action'] === 'register') {
    verify_csrf();
    $fullname = trim(htmlspecialchars($_POST['fullname'] ?? '', ENT_QUOTES, 'UTF-8'));
    $mobile   = trim($_POST['mobile'] ?? '');
    $email    = trim($_POST['reg_email'] ?? '');
    $password = $_POST['reg_password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';
    $error    = '';

    if (empty($fullname) || empty($mobile) || empty($email) || empty($password) || empty($confirm)) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (!preg_match('/^\d{10}$/', $mobile)) {
        $error = 'Mobile number must be exactly 10 digits.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $chk = $pdo->prepare("SELECT id FROM tblusers WHERE EmailId = :email");
        $chk->execute([':email' => $email]);
        if ($chk->fetch()) {
            $error = 'An account with this email already exists.';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $ins = $pdo->prepare("INSERT INTO tblusers (FullName, MobileNumber, EmailId, Password) VALUES (:fn, :mob, :email, :pwd)");
            $ins->execute([':fn' => $fullname, ':mob' => $mobile, ':email' => $email, ':pwd' => $hashed]);
            $newId = $pdo->lastInsertId();
            session_regenerate_id(true);
            $_SESSION['login']         = $email;
            $_SESSION['user_id']       = $newId;
            $_SESSION['user_name']     = $fullname;
            $_SESSION['last_activity'] = time();
            set_flash('success', 'Welcome to Incredible India TMS, ' . $fullname . '!');
            header("Location: " . SITE_URL . "/index.php");
            exit();
        }
    }
    $_SESSION['register_error'] = $error;
    header("Location: " . SITE_URL . "/index.php?register=1");
    exit();
}

// ─── Handle Support Ticket POST ───────────────────────────────
if (isset($_POST['action']) && $_POST['action'] === 'submit_ticket') {
    require_user_login();
    verify_csrf();
    $issue = htmlspecialchars(trim($_POST['issue_type'] ?? ''), ENT_QUOTES, 'UTF-8');
    $desc  = htmlspecialchars(trim($_POST['issue_desc'] ?? ''), ENT_QUOTES, 'UTF-8');
    if (!empty($issue) && !empty($desc)) {
        $stmt = $pdo->prepare("INSERT INTO tblissues (UserEmail, Issue, Description) VALUES (:email, :issue, :desc)");
        $stmt->execute([':email' => $_SESSION['login'], ':issue' => $issue, ':desc' => $desc]);
        set_flash('success', 'Support ticket submitted successfully!');
    }
    header("Location: " . SITE_URL . "/issuetickets.php");
    exit();
}

// ─── Handle Newsletter POST ───────────────────────────────────
if (isset($_POST['action']) && $_POST['action'] === 'newsletter') {
    verify_csrf();
    $nl_email = filter_var(trim($_POST['nl_email'] ?? ''), FILTER_VALIDATE_EMAIL);
    if ($nl_email) {
        try {
            $stmt = $pdo->prepare("INSERT IGNORE INTO tblnewsletter (EmailId) VALUES (:e)");
            $stmt->execute([':e' => $nl_email]);
            set_flash('success', 'Thank you for subscribing to our newsletter!');
        } catch (PDOException $ex) {
            set_flash('warning', 'You are already subscribed.');
        }
    }
    header("Location: " . SITE_URL . "/index.php#newsletter");
    exit();
}

// Fetch featured packages (4 random)
$featuredStmt = $pdo->query("SELECT * FROM tbltourpackages WHERE IsActive=1 ORDER BY RAND() LIMIT 4");
$featuredPackages = $featuredStmt->fetchAll();

// Fetch wishlist for current user
$userWishlist = [];
if (is_user_logged_in()) {
    $ws = $pdo->prepare("SELECT PackageId FROM tblwishlist WHERE UserEmail = :e");
    $ws->execute([':e' => $_SESSION['login']]);
    $userWishlist = array_column($ws->fetchAll(), 'PackageId');
}

include 'includes/header.php';
?>

<!-- Flash Message -->
<div class="container mt-3"><?= get_flash() ?></div>

<!-- ═══ HERO CAROUSEL ════════════════════════════════════ -->
<div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
    </div>
    <div class="carousel-inner">
        <!-- Slide 1: Rajasthan -->
        <div class="carousel-item active hero-slide" style="background-image: url('https://images.unsplash.com/photo-1524492412937-b28074a5d7da?w=1600&q=80');">
            <div class="container h-100 d-flex align-items-center">
                <div class="hero-content animate__animated animate__fadeInLeft">
                    <div class="subtitle">Rajasthan</div>
                    <h1>Discover the Land<br>of Maharajas</h1>
                    <p>Magnificent forts, golden deserts, and royal palaces await you in the heart of Rajasthan.</p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="package-list.php?region=North" class="btn btn-saffron">Explore Rajasthan</a>
                        <a href="package-list.php" class="btn btn-outline-white">All Packages</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Slide 2: Kerala -->
        <div class="carousel-item hero-slide" style="background-image: url('https://images.unsplash.com/photo-1602216056096-3b40cc0c9944?w=1600&q=80');">
            <div class="container h-100 d-flex align-items-center">
                <div class="hero-content animate__animated animate__fadeInLeft">
                    <div class="subtitle">Kerala</div>
                    <h1>Explore God's<br>Own Country</h1>
                    <p>Serene backwaters, lush tea gardens, and pristine beaches of Kerala — India's tropical paradise.</p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="package-list.php?region=South" class="btn btn-saffron">Explore Kerala</a>
                        <a href="package-list.php" class="btn btn-outline-white">All Packages</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Slide 3: Ladakh -->
        <div class="carousel-item hero-slide" style="background-image: url('https://images.unsplash.com/photo-1571401835393-8c5f35328320?w=1600&q=80');">
            <div class="container h-100 d-flex align-items-center">
                <div class="hero-content animate__animated animate__fadeInLeft">
                    <div class="subtitle">Ladakh</div>
                    <h1>Conquer the<br>Himalayas</h1>
                    <p>Breathtaking landscapes, ancient monasteries, and the mesmerizing Pangong Lake await the adventurer in you.</p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="package-list.php?type=Adventure" class="btn btn-saffron">Adventure Tours</a>
                        <a href="package-list.php" class="btn btn-outline-white">All Packages</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Hero Search Bar (overlaid at bottom) -->
    <div style="position:absolute; bottom:60px; left:0; right:0; z-index:10;">
        <div class="container">
            <form method="GET" action="package-list.php">
                <div class="hero-search-box">
                    <i class="fas fa-search text-saffron ms-1"></i>
                    <input type="text" name="q" placeholder="Search destination, package name...">
                    <div class="divider"></div>
                    <select name="type">
                        <option value="">All Types</option>
                        <option>Cultural</option><option>Adventure</option><option>Family</option>
                        <option>Couple</option><option>Pilgrimage</option><option>Beach</option>
                        <option>Wildlife</option><option>Nature</option>
                    </select>
                    <div class="divider"></div>
                    <select name="region">
                        <option value="">All Regions</option>
                        <option>North</option><option>South</option><option>East</option>
                        <option>West</option><option>Northeast</option>
                    </select>
                    <button class="btn btn-saffron" type="submit"><i class="fas fa-search me-1"></i>Search</button>
                </div>
            </form>
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>

<!-- ═══ FEATURED PACKAGES ═════════════════════════════════ -->
<section class="section-pad bg-light-warm">
    <div class="container">
        <div class="section-title wow fadeInUp">
            <span class="tag">Our Top Picks</span>
            <h2>Featured Tour Packages</h2>
            <div class="divider"></div>
            <p>Handpicked journeys across India's most iconic destinations — crafted for every kind of traveler.</p>
        </div>
        <div class="row g-4">
            <?php foreach ($featuredPackages as $i => $pkg): ?>
            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="<?= $i * 0.1 ?>s">
                <div class="package-card card h-100">
                    <div class="img-wrapper">
                        <img src="<?= get_destination_image($pkg['PackageLocation'], 400, 250, $pkg['PackageId']) ?>"
                             class="card-img-top"
                             alt="<?= e($pkg['PackageName']) ?>"
                             onerror="this.src='images/default-package.jpg'">
                        <span class="type-badge"><?= e($pkg['PackageType']) ?></span>
                        <?php if (is_user_logged_in()): ?>
                        <button class="wishlist-btn <?= in_array($pkg['PackageId'], $userWishlist) ? 'active' : '' ?>"
                                data-id="<?= $pkg['PackageId'] ?>"
                                onclick="toggleWishlist(this, <?= $pkg['PackageId'] ?>)"
                                title="Add to Wishlist">
                            <i class="fas fa-heart"></i>
                        </button>
                        <?php endif; ?>
                    </div>
                    <div class="card-body">
                        <div class="location"><i class="fas fa-map-marker-alt"></i><?= e($pkg['PackageLocation']) ?></div>
                        <h5 class="card-title"><?= e($pkg['PackageName']) ?></h5>
                        <div class="meta">
                            <span><i class="fas fa-clock"></i><?= e($pkg['PackageDuration']) ?></span>
                            <span><i class="fas fa-users"></i>Max <?= (int)$pkg['MaxPersons'] ?></span>
                        </div>
                        <div class="price-row">
                            <div>
                                <span class="price">₹<?= number_format($pkg['DiscountedPrice'] ?? $pkg['PackagePrice']) ?></span>
                                <?php if ($pkg['DiscountedPrice']): ?>
                                <span class="price-original">₹<?= number_format($pkg['PackagePrice']) ?></span>
                                <?php endif; ?>
                                <small class="text-muted d-block" style="font-size:0.75rem;">per person</small>
                            </div>
                            <?php if ($pkg['DiscountedPrice']): ?>
                            <span class="badge bg-success">
                                <?= round((($pkg['PackagePrice'] - $pkg['DiscountedPrice']) / $pkg['PackagePrice']) * 100) ?>% OFF
                            </span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="card-footer">
                        <a href="package-details.php?id=<?= $pkg['PackageId'] ?>" class="btn btn-saffron w-100">
                            <i class="fas fa-eye me-1"></i>View Details
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-5 wow fadeInUp">
            <a href="package-list.php" class="btn btn-outline-saffron btn-lg">
                View All Packages <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- ═══ EXPLORE INDIA BY REGION ══════════════════════════ -->
<section class="section-pad">
    <div class="container">
        <div class="section-title wow fadeInUp">
            <span class="tag">Explore India</span>
            <h2>Discover India by Region</h2>
            <div class="divider"></div>
            <p>From the Himalayan peaks to the coastal shores — every region has its own magic.</p>
        </div>
        <div class="row g-3">
            <div class="col-lg-4 col-md-6 wow fadeInLeft">
                <a href="package-list.php?region=North" class="text-decoration-none">
                    <div class="region-card">
                        <img src="https://images.unsplash.com/photo-1524492412937-b28074a5d7da?w=600&q=75" alt="North India">
                        <div class="overlay">
                            <h5><i class="fas fa-mountain me-2"></i>North India</h5>
                            <small>Delhi • Agra • Jaipur • Ladakh • Varanasi</small>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-lg-4 col-md-6 wow fadeInUp">
                <a href="package-list.php?region=South" class="text-decoration-none">
                    <div class="region-card">
                        <img src="https://images.unsplash.com/photo-1602216056096-3b40cc0c9944?w=600&q=75" alt="South India">
                        <div class="overlay">
                            <h5><i class="fas fa-umbrella-beach me-2"></i>South India</h5>
                            <small>Kerala • Coorg • Mysuru • Tamil Nadu • Goa</small>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-lg-4 col-md-6 wow fadeInRight">
                <a href="package-list.php?region=East" class="text-decoration-none">
                    <div class="region-card">
                        <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=600&q=75" alt="East India">
                        <div class="overlay">
                            <h5><i class="fas fa-tree me-2"></i>East India</h5>
                            <small>Darjeeling • Andaman • Odisha • West Bengal</small>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-lg-6 col-md-6 wow fadeInLeft">
                <a href="package-list.php?region=West" class="text-decoration-none">
                    <div class="region-card">
                        <img src="https://images.unsplash.com/photo-1512343879784-a960bf40e7f2?w=600&q=75" alt="West India">
                        <div class="overlay">
                            <h5><i class="fas fa-sun me-2"></i>West India</h5>
                            <small>Goa • Mumbai • Gujarat • Rajasthan (West)</small>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-lg-6 col-md-6 wow fadeInRight">
                <a href="package-list.php?region=Northeast" class="text-decoration-none">
                    <div class="region-card">
                        <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=600&q=75" alt="Northeast India">
                        <div class="overlay">
                            <h5><i class="fas fa-leaf me-2"></i>Northeast India</h5>
                            <small>Meghalaya • Assam • Arunachal • Sikkim</small>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ═══ WHY CHOOSE US ════════════════════════════════════ -->
<section class="section-pad bg-light-warm">
    <div class="container">
        <div class="section-title wow fadeInUp">
            <span class="tag">Why Us</span>
            <h2>Why Choose Incredible India TMS</h2>
            <div class="divider"></div>
        </div>
        <div class="row g-4">
            <?php $features = [
                ['fas fa-shield-alt','100% Safe Travel','Vetted tour operators, 24/7 support, and comprehensive travel insurance for a worry-free experience.'],
                ['fas fa-user-tie','Expert Local Guides','Our guides are certified locals who share authentic stories, culture & hidden gems.'],
                ['fas fa-tags','Best Price Guarantee','We match any lower price found within 24 hours of booking. Transparent pricing, no hidden fees.'],
                ['fas fa-headset','24/7 Customer Support','Dedicated helpline and chat support available round-the-clock for all travelers.'],
                ['fas fa-certificate','Trusted by 15,000+','Thousands of happy travelers have explored India with us. Read their stories.'],
                ['fas fa-map-marked-alt','50+ Destinations','From the mountains to the sea, we cover every corner of incredible India.'],
            ];
            foreach ($features as $i => $f): ?>
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="<?= $i * 0.08 ?>s">
                <div class="feature-card">
                    <div class="icon-box"><i class="fas <?= $f[0] ?>"></i></div>
                    <h5><?= $f[1] ?></h5>
                    <p><?= $f[2] ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ═══ STATS COUNTER ════════════════════════════════════ -->
<section class="stats-section">
    <div class="container">
        <div class="row g-4 text-center">
            <?php $stats = [
                ['80,000','Enquiries','fas fa-question-circle','80000',''],
                ['15,000','Happy Tourists','fas fa-smile','15000','+'],
                ['50','Destinations','fas fa-map-pin','50','+'],
                ['500','Tour Packages','fas fa-suitcase','500','+'],
            ];
            foreach ($stats as $s): ?>
            <div class="col-lg-3 col-6 wow fadeInUp">
                <div class="stat-item">
                    <i class="fas <?= $s[2] ?> fa-2x mb-3" style="color:var(--india-saffron); opacity:0.7;"></i>
                    <span class="stat-number counter" data-target="<?= $s[3] ?>" data-suffix="<?= $s[4] ?>"><?= $s[0] ?></span>
                    <span class="stat-label"><?= $s[1] ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ═══ TESTIMONIALS ════════════════════════════════════ -->
<section class="section-pad">
    <div class="container">
        <div class="section-title wow fadeInUp">
            <span class="tag">Traveler Stories</span>
            <h2>What Our Travelers Say</h2>
            <div class="divider"></div>
        </div>
        <div class="row g-4">
            <?php $testimonials = [
                ['Ananya Krishnan','Bangalore','Kerala Backwaters Trip',
                 'The houseboat experience in Alleppey was absolutely magical! Incredible India TMS took care of every detail. The local guide was phenomenal — shared stories you won\'t find in any guidebook.',
                 'https://i.pravatar.cc/60?img=44', 5],
                ['Rohit Malhotra','Delhi','Golden Triangle Tour',
                 'Visited Taj Mahal at sunrise and the experience was surreal. The itinerary was perfectly paced — no rushing, no wasted time. Already planning my Rajasthan trip through them!',
                 'https://i.pravatar.cc/60?img=11', 5],
                ['Meera Iyer','Mumbai','Ladakh Adventure',
                 'Conquered Khardung La Pass with zero altitude sickness thanks to their perfect acclimatization plan. Professional team, clean camps, and the most breathtaking views I\'ve ever seen.',
                 'https://i.pravatar.cc/60?img=47', 5],
            ];
            foreach ($testimonials as $i => $t): ?>
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="<?= $i * 0.1 ?>s">
                <div class="testimonial-card">
                    <div class="stars"><?= str_repeat('<i class="fas fa-star"></i>', $t[5]) ?></div>
                    <p>"<?= $t[3] ?>"</p>
                    <div class="d-flex justify-content-between align-items-end">
                        <div class="author">
                            <img src="<?= $t[4] ?>" alt="<?= $t[0] ?>">
                            <div>
                                <strong><?= $t[0] ?></strong>
                                <span><?= $t[1] ?> — <?= $t[2] ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ═══ CALL TO ACTION ═══════════════════════════════════ -->
<section style="background: linear-gradient(135deg, var(--india-saffron) 0%, #e55a00 100%); padding: 70px 0;">
    <div class="container text-center text-white wow fadeInUp">
        <h2 style="font-size:2rem; margin-bottom:14px;">Ready to Discover Incredible India?</h2>
        <p style="opacity:0.9; max-width:540px; margin: 0 auto 28px;">
            Join 15,000+ happy travelers who've experienced the magic of India with us. Book your dream journey today.
        </p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="package-list.php" class="btn btn-outline-white btn-lg">Browse Packages</a>
            <a href="enquiry.php" class="btn btn-lg" style="background:#fff; color:var(--india-saffron); border-radius:30px; font-weight:600; padding:12px 32px;">
                Send Enquiry
            </a>
        </div>
    </div>
</section>

<?php
$extra_scripts = <<<SCRIPTS
<script>
// Wishlist toggle AJAX
function toggleWishlist(btn, packageId) {
    if (!btn) return;
    $.ajax({
        url: 'toggle_wishlist.php',
        method: 'POST',
        data: { package_id: packageId, csrf_token: '<?= csrf_token() ?>' },
        dataType: 'json',
        success: function(res) {
            if (res.status === 'added') {
                $(btn).addClass('active');
            } else if (res.status === 'removed') {
                $(btn).removeClass('active');
            } else if (res.status === 'login') {
                var modal = new bootstrap.Modal(document.getElementById('signinModal'));
                modal.show();
            }
        }
    });
}
</script>
SCRIPTS;

include 'includes/footer.php';
?>
