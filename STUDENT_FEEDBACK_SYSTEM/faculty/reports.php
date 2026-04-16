<?php
// faculty/reports.php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classification/classify.php';
requireLogin(ROLE_FACULTY);

$pageTitle = 'Reports';
$stats     = getFeedbackStats();

// Monthly trend — last 6 months
$trendResult = $conn->query(
    "SELECT DATE_FORMAT(f.created_at,'%b %Y') AS month,
            c.category,
            COUNT(*) AS total
     FROM feedback f
     JOIN classification c ON c.feedback_id = f.id
     WHERE f.created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
     GROUP BY month, c.category
     ORDER BY f.created_at ASC"
);
$trendRaw = $trendResult->fetch_all(MYSQLI_ASSOC);

// Build chart-ready arrays
$months = [];
$trendMap = [];
foreach ($trendRaw as $r) {
    if (!in_array($r['month'], $months)) $months[] = $r['month'];
    $trendMap[$r['month']][$r['category']] = (int)$r['total'];
}

$chartLabels   = json_encode($months);
$chartComplaints  = json_encode(array_map(fn($m) => $trendMap[$m]['complaint']  ?? 0, $months));
$chartSuggestions = json_encode(array_map(fn($m) => $trendMap[$m]['suggestion'] ?? 0, $months));
$chartCompliments = json_encode(array_map(fn($m) => $trendMap[$m]['compliment'] ?? 0, $months));

include __DIR__ . '/../includes/header.php';
?>
<div class="page-body">
<?php include __DIR__ . '/../includes/sidebar.php'; ?>
<div style="flex:1;display:flex;flex-direction:column;">
<?php include __DIR__ . '/../includes/topbar.php'; ?>

<!-- Summary Stats -->
<div class="stats-grid" style="grid-template-columns:repeat(3,1fr);margin-bottom:1.5rem;">
    <div class="stat-card">
        <div class="stat-icon suggestion"><i class="fas fa-lightbulb"></i></div>
        <div class="stat-info"><label>Suggestions</label><h3><?= $stats['suggestion'] ?></h3></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon compliment"><i class="fas fa-star"></i></div>
        <div class="stat-info"><label>Compliments</label><h3><?= $stats['compliment'] ?></h3></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon total"><i class="fas fa-inbox"></i></div>
        <div class="stat-info"><label>Total Feedback</label><h3><?= $stats['total'] ?></h3></div>
    </div>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:1.25rem;align-items:start;">

    <!-- Line Chart -->
    <div class="card">
        <div class="card-header">Feedback Trend (Last 6 Months)</div>
        <div class="card-body">
            <canvas id="trendChart" height="100"></canvas>
        </div>
    </div>

    <!-- Doughnut -->
    <div class="card">
        <div class="card-header">Category Distribution</div>
        <div class="card-body" style="display:flex;justify-content:center;">
            <canvas id="donutChart" style="max-width:220px;max-height:220px;"></canvas>
        </div>
        <div style="display:flex;flex-direction:column;gap:.5rem;padding:0 1.25rem 1.25rem;">
            <div style="display:flex;align-items:center;gap:.5rem;font-size:.85rem;">
                <span style="width:12px;height:12px;border-radius:50%;background:#dc2626;display:inline-block;"></span>
                Complaints: <?= $stats['complaint'] ?>
            </div>
            <div style="display:flex;align-items:center;gap:.5rem;font-size:.85rem;">
                <span style="width:12px;height:12px;border-radius:50%;background:#d97706;display:inline-block;"></span>
                Suggestions: <?= $stats['suggestion'] ?>
            </div>
            <div style="display:flex;align-items:center;gap:.5rem;font-size:.85rem;">
                <span style="width:12px;height:12px;border-radius:50%;background:#16a34a;display:inline-block;"></span>
                Compliments: <?= $stats['compliment'] ?>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
<script>
const labels = <?= $chartLabels ?>;

// Trend Line Chart
new Chart(document.getElementById('trendChart'), {
    type: 'line',
    data: {
        labels,
        datasets: [
            { label: 'Complaints',  data: <?= $chartComplaints ?>,  borderColor: '#dc2626', backgroundColor: 'rgba(220,38,38,.08)',  tension: .35, fill: true, pointRadius: 4 },
            { label: 'Suggestions', data: <?= $chartSuggestions ?>, borderColor: '#d97706', backgroundColor: 'rgba(217,119,6,.08)',   tension: .35, fill: true, pointRadius: 4 },
            { label: 'Compliments', data: <?= $chartCompliments ?>, borderColor: '#16a34a', backgroundColor: 'rgba(22,163,74,.08)',   tension: .35, fill: true, pointRadius: 4 },
        ]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
    }
});

// Donut
new Chart(document.getElementById('donutChart'), {
    type: 'doughnut',
    data: {
        labels: ['Complaints', 'Suggestions', 'Compliments'],
        datasets: [{
            data: [<?= $stats['complaint'] ?>, <?= $stats['suggestion'] ?>, <?= $stats['compliment'] ?>],
            backgroundColor: ['#dc2626','#d97706','#16a34a'],
            borderWidth: 2,
            borderColor: '#fff',
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        cutout: '65%'
    }
});
</script>

</main>
</div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
