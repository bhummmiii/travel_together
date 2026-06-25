<?php if (is_user_logged_in()): ?>
<?php include_once __DIR__ . '/write-us.php'; ?>
<?php endif; ?>

<!-- ═══ NEWSLETTER ════════════════════════════════════════ -->
<section class="newsletter-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <h3>Stay Updated on India's Best Tours</h3>
                <p>Get exclusive deals, travel tips & destination guides delivered to your inbox.</p>
            </div>
            <div class="col-lg-6">
                <form class="newsletter-form" method="POST" action="<?= SITE_URL ?>/index.php">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="newsletter">
                    <input type="email" name="nl_email" placeholder="Enter your email address" required>
                    <button class="btn btn-saffron" type="submit">Subscribe <i class="fas fa-arrow-right ms-1"></i></button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- ═══ FOOTER ════════════════════════════════════════════ -->
<footer class="footer-main">
    <div class="container">
        <div class="row g-4">
            <!-- Brand -->
            <div class="col-lg-4 col-md-6">
                <div class="footer-brand mb-3">Incredible <span>India</span> TMS</div>
                <p style="font-size:0.88rem; color:rgba(255,255,255,0.6); margin-bottom:16px;">
                    Your trusted partner for discovering the incredible beauty, culture, and heritage of India. 
                    Curated tours for every traveler.
                </p>
                <div class="social-links">
                    <a href="#" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" title="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="#" title="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" title="YouTube"><i class="fab fa-youtube"></i></a>
                    <a href="#" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6 col-6">
                <h6>Quick Links</h6>
                <ul>
                    <li><a href="<?= SITE_URL ?>/index.php">Home</a></li>
                    <li><a href="<?= SITE_URL ?>/package-list.php">All Packages</a></li>
                    <li><a href="<?= SITE_URL ?>/enquiry.php">Enquiry</a></li>
                    <li><a href="<?= SITE_URL ?>/page.php?type=aboutus">About Us</a></li>
                    <li><a href="<?= SITE_URL ?>/page.php?type=contact">Contact</a></li>
                </ul>
            </div>

            <!-- Regions -->
            <div class="col-lg-2 col-md-6 col-6">
                <h6>Explore India</h6>
                <ul>
                    <li><a href="<?= SITE_URL ?>/package-list.php?region=North">North India</a></li>
                    <li><a href="<?= SITE_URL ?>/package-list.php?region=South">South India</a></li>
                    <li><a href="<?= SITE_URL ?>/package-list.php?region=East">East India</a></li>
                    <li><a href="<?= SITE_URL ?>/package-list.php?region=West">West India</a></li>
                    <li><a href="<?= SITE_URL ?>/package-list.php?region=Northeast">Northeast India</a></li>
                </ul>
            </div>

            <!-- Legal & Support -->
            <div class="col-lg-2 col-md-6 col-6">
                <h6>Legal</h6>
                <ul>
                    <li><a href="<?= SITE_URL ?>/page.php?type=privacy">Privacy Policy</a></li>
                    <li><a href="<?= SITE_URL ?>/page.php?type=terms">Terms of Use</a></li>
                    <li><a href="<?= SITE_URL ?>/page.php?type=contact">Contact Us</a></li>
                    <?php if (is_user_logged_in()): ?>
                    <li><a href="<?= SITE_URL ?>/issuetickets.php">Support</a></li>
                    <?php endif; ?>
                </ul>
            </div>

            <!-- Contact Info -->
            <div class="col-lg-2 col-md-6 col-6">
                <h6>Contact</h6>
                <ul>
                    <li style="font-size:0.82rem; color:rgba(255,255,255,0.6); margin-bottom:8px;">
                        <i class="fas fa-map-marker-alt me-2" style="color:var(--india-saffron)"></i>
                        Janpath, New Delhi - 110001
                    </li>
                    <li style="font-size:0.82rem; color:rgba(255,255,255,0.6); margin-bottom:8px;">
                        <i class="fas fa-phone me-2" style="color:var(--india-saffron)"></i>
                        1800-11-1363
                    </li>
                    <li style="font-size:0.82rem; color:rgba(255,255,255,0.6);">
                        <i class="fas fa-envelope me-2" style="color:var(--india-saffron)"></i>
                        info@incredibleindia.com
                    </li>
                </ul>
            </div>
        </div>
    </div>
</footer>

<!-- Footer Bottom -->
<div class="footer-bottom">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                © 2025 Incredible India TMS | Ministry of Tourism (Prototype) — All Rights Reserved
            </div>
            <div class="col-md-4 text-md-end mt-2 mt-md-0">
                Made with <span style="color:var(--india-saffron)">♥</span> for Bharat
            </div>
        </div>
    </div>
</div>

<!-- Back to top button -->
<button id="backToTop" style="display:none; position:fixed; bottom:30px; right:30px; width:44px; height:44px; border-radius:50%; background:var(--india-saffron); color:#fff; border:none; box-shadow:0 4px 15px rgba(255,107,0,0.4); cursor:pointer; z-index:9999; font-size:1rem; transition:all 0.3s;">
    <i class="fas fa-arrow-up"></i>
</button>

<!-- ═══ SCRIPTS ═══════════════════════════════════════════ -->
<script src="<?= SITE_URL ?>/assets/vendor/jquery/jquery.min.js"></script>
<script src="<?= SITE_URL ?>/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?= SITE_URL ?>/assets/vendor/wow/wow.min.js"></script>

<script>
// Init WOW.js
new WOW({ offset: 60, mobile: false, live: true }).init();

// Back to top
const backBtn = document.getElementById('backToTop');
window.addEventListener('scroll', () => {
    backBtn.style.display = window.scrollY > 400 ? 'block' : 'none';
});
backBtn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

// Auto-dismiss alerts
document.querySelectorAll('.alert-dismissible').forEach(el => {
    setTimeout(() => {
        const bsAlert = bootstrap.Alert.getOrCreateInstance(el);
        if (bsAlert) bsAlert.close();
    }, 5000);
});

// Counter animation
function animateCounters() {
    document.querySelectorAll('.counter').forEach(el => {
        const target = parseInt(el.getAttribute('data-target') || el.textContent);
        let current = 0;
        const step = Math.ceil(target / 60);
        const timer = setInterval(() => {
            current += step;
            if (current >= target) { current = target; clearInterval(timer); }
            el.textContent = current.toLocaleString('en-IN') + (el.getAttribute('data-suffix') || '');
        }, 25);
    });
}
// Trigger counter when visible
const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
        if (entry.isIntersecting) { animateCounters(); observer.disconnect(); }
    });
}, { threshold: 0.5 });
const statsSection = document.querySelector('.stats-section');
if (statsSection) observer.observe(statsSection);
</script>

<?php if (isset($extra_scripts)) echo $extra_scripts; ?>
</body>
</html>
