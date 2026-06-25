<?php
require_once 'includes/config.php';
require_admin_login();
$page_title = 'Dashboard';

// ─── Stats ──────────────────────────────────────────────────
$stats = [];
$stats['users']     = $pdo->query("SELECT COUNT(*) FROM tblusers")->fetchColumn();
$stats['packages']  = $pdo->query("SELECT COUNT(*) FROM tbltourpackages WHERE IsActive=1")->fetchColumn();
$stats['bookings']  = $pdo->query("SELECT COUNT(*) FROM tblbooking")->fetchColumn();
$stats['pending']   = $pdo->query("SELECT COUNT(*) FROM tblbooking WHERE status=0")->fetchColumn();
$stats['issues']    = $pdo->query("SELECT COUNT(*) FROM tblissues WHERE Status='Open'")->fetchColumn();
$stats['enquiries'] = $pdo->query("SELECT COUNT(*) FROM tblenquiry")->fetchColumn();
$stats['revenue']   = $pdo->query("SELECT COALESCE(SUM(TotalAmount),0) FROM tblbooking WHERE status=1")->fetchColumn();

// ─── Monthly Bookings (last 6 months) ───────────────────────
$monthlyStmt = $pdo->query("
    SELECT DATE_FORMAT(RegDate, '%b %Y') AS month,
           DATE_FORMAT(RegDate, '%Y-%m') AS ym,
           COUNT(*) AS cnt
    FROM tblbooking
    WHERE RegDate >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
    GROUP BY ym, month
    ORDER BY ym ASC
");
$monthly = $monthlyStmt->fetchAll();
$monthLabels = json_encode(array_column($monthly, 'month'));
$monthData   = json_encode(array_column($monthly, 'cnt'));

// ─── Bookings by Package Type ────────────────────────────────
$typeStmt = $pdo->query("
    SELECT p.PackageType, COUNT(b.BookingId) AS cnt
    FROM tblbooking b
    LEFT JOIN tbltourpackages p ON b.PackageId = p.PackageId
    GROUP BY p.PackageType
    ORDER BY cnt DESC
");
$typeData  = $typeStmt->fetchAll();
$typeLabels = json_encode(array_column($typeData, 'PackageType'));
$typeCounts = json_encode(array_column($typeData, 'cnt'));

// ─── Recent Bookings ─────────────────────────────────────────
$recentBookings = $pdo->query("
    SELECT b.*, p.PackageName FROM tblbooking b
    LEFT JOIN tbltourpackages p ON b.PackageId = p.PackageId
    ORDER BY b.RegDate DESC LIMIT 5
")->fetchAll();

// ─── Recent Enquiries ────────────────────────────────────────
$recentEnquiries = $pdo->query("SELECT * FROM tblenquiry ORDER BY PostingDate DESC LIMIT 5")->fetchAll();

include 'includes/header.php';
?>

<?= get_flash() ?>

<!-- ─── Stats Cards ─── -->
<div class="row g-3 mb-4">
    <?php $cards = [
        ['Total Users',    $stats['users'],    'fas fa-users',         '#4e73df'],
        ['Active Packages',$stats['packages'], 'fas fa-suitcase',      '#FF6B00'],
        ['Total Bookings', $stats['bookings'], 'fas fa-calendar-check','#1cc88a'],
        ['Pending Bookings',$stats['pending'], 'fas fa-clock',         '#f6c23e'],
        ['Open Issues',    $stats['issues'],   'fas fa-ticket-alt',    '#e74a3b'],
        ['Enquiries',      $stats['enquiries'],'fas fa-headset',       '#36b9cc'],
        ['Revenue (₹)',    number_format($stats['revenue']), 'fas fa-rupee-sign', '#138808'],
    ];
    foreach ($cards as $i => $c): ?>
    <div class="col-xl-3 col-md-4 col-6 wow fadeInUp" data-wow-delay="<?= $i * 0.05 ?>s">
        <div class="stat-card" style="border-left-color:<?= $c[3] ?>;">
            <div class="icon" style="background:<?= $c[3] ?>;"><i class="<?= $c[2] ?>"></i></div>
            <div>
                <div class="stat-val"><?= $c[1] ?></div>
                <div class="stat-lbl"><?= $c[0] ?></div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- ─── Charts ─── -->
<div class="row g-4 mb-4">
    <div class="col-lg-8 wow fadeInLeft">
        <div class="admin-card">
            <div class="card-header-title"><i class="fas fa-chart-bar"></i>Monthly Bookings (Last 6 Months)</div>
            <canvas id="monthlyChart" height="100"></canvas>
        </div>
    </div>
    <div class="col-lg-4 wow fadeInRight">
        <div class="admin-card">
            <div class="card-header-title"><i class="fas fa-chart-pie"></i>Bookings by Package Type</div>
            <canvas id="typeChart" height="200"></canvas>
        </div>
    </div>
</div>

<!-- ─── Recent Tables ─── -->
<div class="row g-4">
    <div class="col-lg-7 wow fadeInLeft">
        <div class="admin-card">
            <div class="card-header-title">
                <i class="fas fa-calendar-check"></i>Recent Bookings
                <a href="manage-bookings.php" class="btn btn-sm btn-outline-saffron ms-auto">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-admin table-hover">
                    <thead><tr><th>#</th><th>User</th><th>Package</th><th>Dates</th><th>Amount</th><th>Status</th></tr></thead>
                    <tbody>
                        <?php foreach ($recentBookings as $b): ?>
                        <tr>
                            <td>#<?= $b['BookingId'] ?></td>
                            <td style="font-size:0.8rem;"><?= e($b['UserEmail']) ?></td>
                            <td style="font-size:0.82rem;"><?= e($b['PackageName'] ?? '—') ?></td>
                            <td style="font-size:0.78rem;"><?= e($b['FromDate']) ?> → <?= e($b['ToDate']) ?></td>
                            <td style="color:var(--india-saffron); font-weight:600;">₹<?= number_format($b['TotalAmount']) ?></td>
                            <td>
                                <?php $badges = [0=>'badge-pending',1=>'badge-confirmed',2=>'badge-cancelled']; $labels=[0=>'Pending',1=>'Confirmed',2=>'Cancelled']; ?>
                                <span class="badge <?= $badges[$b['status']] ?? 'bg-secondary' ?> px-2 py-1"><?= $labels[$b['status']] ?? '?' ?></span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5 wow fadeInRight">
        <div class="admin-card">
            <div class="card-header-title">
                <i class="fas fa-headset"></i>Recent Enquiries
                <a href="manage-enquiries.php" class="btn btn-sm btn-outline-saffron ms-auto">View All</a>
            </div>
            <?php foreach ($recentEnquiries as $eq): ?>
            <div class="border-bottom py-2">
                <div class="d-flex justify-content-between">
                    <strong style="font-size:0.85rem;"><?= e($eq['FullName']) ?></strong>
                    <small class="text-muted"><?= date('d M', strtotime($eq['PostingDate'])) ?></small>
                </div>
                <div style="font-size:0.78rem; color:var(--text-light);"><?= e($eq['Subject']) ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php
$extra_scripts = <<<SCRIPTS
<script>
// Monthly Bar Chart
new Chart(document.getElementById('monthlyChart'), {
    type: 'bar',
    data: {
        labels: {$monthLabels},
        datasets: [{
            label: 'Bookings',
            data: {$monthData},
            backgroundColor: 'rgba(255,107,0,0.7)',
            borderColor: 'rgba(255,107,0,1)',
            borderWidth: 2,
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, ticks: { stepSize: 1 } },
        }
    }
});

// Package Type Doughnut Chart
new Chart(document.getElementById('typeChart'), {
    type: 'doughnut',
    data: {
        labels: {$typeLabels},
        datasets: [{
            data: {$typeCounts},
            backgroundColor: ['#FF6B00','#138808','#4e73df','#1cc88a','#f6c23e','#e74a3b','#36b9cc'],
            borderWidth: 2,
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom', labels: { font: { size: 11 } } }
        },
        cutout: '65%',
    }
});
</script>
SCRIPTS;
include 'includes/footer.php'; ?>
