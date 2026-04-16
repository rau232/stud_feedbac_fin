<?php
// admin/reports.php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classification/classify.php';
requireLogin(ROLE_ADMIN);

$pageTitle = 'Reports & Analytics';
$stats     = getFeedbackStats();

// Monthly trend
$trendResult = $conn->query(
    "SELECT DATE_FORMAT(f.created_at,'%b %Y') AS month,
            c.category, COUNT(*) AS total
     FROM feedback f
     JOIN classification c ON c.feedback_id = f.id
     WHERE f.created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
     GROUP BY month, c.category
     ORDER BY f.created_at ASC"
);
$trendRaw = $trendResult->fetch_all(MYSQLI_ASSOC);
$months = [];
$trendMap = [];
foreach ($trendRaw as $r) {
    if (!in_array($r['month'], $months)) $months[] = $r['month'];
    $trendMap[$r['month']][$r['category']] = (int)$r['total'];
}
$chartLabels      = json_encode($months);
$chartComplaints  = json_encode(array_map(fn($m) => $trendMap[$m]['complaint']  ?? 0, $months));
$chartSuggestions = json_encode(array_map(fn($m) => $trendMap[$m]['suggestion'] ?? 0, $months));
$chartCompliments = json_encode(array_map(fn($m) => $trendMap[$m]['compliment'] ?? 0, $months));

// Status breakdown
$statusResult = $conn->query(
    "SELECT status, COUNT(*) as total FROM feedback GROUP BY status"
)->fetch_all(MYSQLI_ASSOC);
$statusMap = ['pending' => 0, 'reviewed' => 0, 'resolved' => 0];
foreach ($statusResult as $r) $statusMap[$r['status']] = (int)$r['total'];

include __DIR__ . '/../includes/header.php';
?>
<div class="page-body">
<?php include __DIR__ . '/../includes/sidebar.php'; ?>
<div style="flex:1;display:flex;flex-direction:column;">
<?php include __DIR__ . '/../includes/topbar.php'; ?>

<!-- Full stats -->
<div class="stats-grid">
    <div class="stat-card"><div class="stat-icon total"><i class="fas fa-inbox"></i></div>
        <div class="stat-info"><label>Total</label><h3><?= $stats['total'] ?></h3></div></div>
    <div class="stat-card"><div class="stat-icon complaint"><i class="fas fa-triangle-exclamation"></i></div>
        <div class="stat-info"><label>Complaints</label><h3><?= $stats['complaint'] ?></h3></div></div>
    <div class="stat-card"><div class="stat-icon suggestion"><i class="fas fa-lightbulb"></i></div>
        <div class="stat-info"><label>Suggestions</label><h3><?= $stats['suggestion'] ?></h3></div></div>
    <div class="stat-card"><div class="stat-icon compliment"><i class="fas fa-star"></i></div>
        <div class="stat-info"><label>Compliments</label><h3><?= $stats['compliment'] ?></h3></div></div>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:1.25rem;margin-bottom:1.25rem;align-items:start;">
    <div class="card">
        <div class="card-header">Feedback Trend (Last 6 Months)</div>
        <div class="card-body"><canvas id="trendChart" height="100"></canvas></div>
    </div>
    <div class="card">
        <div class="card-header">By Category</div>
        <div class="card-body" style="display:flex;justify-content:center;">
            <canvas id="donutChart" style="max-width:200px;max-height:200px;"></canvas>
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;align-items:start;">
    <!-- Status Breakdown -->
    <div class="card">
        <div class="card-header">Status Breakdown</div>
        <div class="card-body"><canvas id="statusChart" height="120"></canvas></div>
    </div>
    <!-- Resolution rate -->
    <div class="card">
        <div class="card-header">Resolution Rate</div>
        <div class="card-body" style="display:flex;flex-direction:column;gap:.75rem;justify-content:center;">
            <?php
            $total    = $stats['total'] ?: 1;
            $resolved = $statusMap['resolved'];
            $pct      = round($resolved / $total * 100);
            ?>
            <div>
                <div style="display:flex;justify-content:space-between;font-size:.85rem;margin-bottom:.35rem;">
                    <span>Resolved</span><span><?= $pct ?>%</span>
                </div>
                <div style="background:#e2e8f0;border-radius:999px;height:10px;">
                    <div style="background:var(--success);width:<?= $pct ?>%;height:10px;border-radius:999px;transition:width .5s;"></div>
                </div>
            </div>
            <div style="display:flex;gap:1rem;font-size:.85rem;color:#64748b;">
                <span><strong style="color:var(--text);"><?= $statusMap['pending'] ?></strong> Pending</span>
                <span><strong style="color:var(--text);"><?= $statusMap['reviewed'] ?></strong> Reviewed</span>
                <span><strong style="color:var(--text);"><?= $statusMap['resolved'] ?></strong> Resolved</span>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
<script>
const labels = <?= $chartLabels ?>;

new Chart(document.getElementById('trendChart'), {
    type: 'bar',
    data: {
        labels,
        datasets: [
            { label: 'Complaints',  data: <?= $chartComplaints ?>,  backgroundColor: 'rgba(220,38,38,.75)'  },
            { label: 'Suggestions', data: <?= $chartSuggestions ?>, backgroundColor: 'rgba(217,119,6,.75)'  },
            { label: 'Compliments', data: <?= $chartCompliments ?>, backgroundColor: 'rgba(22,163,74,.75)'  },
        ]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } },
        scales: { x: { stacked: true }, y: { stacked: true, beginAtZero: true, ticks: { stepSize: 1 } } }
    }
});

new Chart(document.getElementById('donutChart'), {
    type: 'doughnut',
    data: {
        labels: ['Complaints','Suggestions','Compliments'],
        datasets: [{ data: [<?= $stats['complaint'] ?>,<?= $stats['suggestion'] ?>,<?= $stats['compliment'] ?>],
            backgroundColor: ['#dc2626','#d97706','#16a34a'], borderWidth: 2, borderColor: '#fff' }]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom' } }, cutout: '60%' }
});

new Chart(document.getElementById('statusChart'), {
    type: 'bar',
    data: {
        labels: ['Pending','Reviewed','Resolved'],
        datasets: [{ data: [<?= $statusMap['pending'] ?>,<?= $statusMap['reviewed'] ?>,<?= $statusMap['resolved'] ?>],
            backgroundColor: ['#94a3b8','#2563eb','#16a34a'], borderRadius: 6 }]
    },
    options: {
        responsive: true, indexAxis: 'y',
        plugins: { legend: { display: false } },
        scales: { x: { beginAtZero: true, ticks: { stepSize: 1 } } }
    }
});
</script>

</main>
</div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
