<?php
// admin/dashboard.php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classification/classify.php';
requireLogin(ROLE_ADMIN);

$pageTitle = 'Admin Dashboard';
$stats     = getFeedbackStats();

// Recent 5 feedback entries
$recent = getFeedbackList([], 5, 0);

// Monthly trend (last 6 months)
$trendSql = "SELECT DATE_FORMAT(f.created_at,'%b %Y') as month,
                    COUNT(*) as total
             FROM feedback f
             WHERE f.created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
             GROUP BY month
             ORDER BY f.created_at ASC";
$trendData = [];
$trendResult = $conn->query($trendSql);
while ($row = $trendResult->fetch_assoc()) {
    $trendData[] = $row;
}

include __DIR__ . '/../includes/header.php';
?>
<div class="page-body">
<?php include __DIR__ . '/../includes/sidebar.php'; ?>
<div style="flex:1;display:flex;flex-direction:column;">
<?php include __DIR__ . '/../includes/topbar.php'; ?>

<!-- Stats -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon total"><i class="fas fa-inbox"></i></div>
        <div class="stat-info"><label>Total Feedback</label><h3><?= $stats['total'] ?></h3></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon complaint"><i class="fas fa-triangle-exclamation"></i></div>
        <div class="stat-info"><label>Complaints</label><h3><?= $stats['complaint'] ?></h3></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon suggestion"><i class="fas fa-lightbulb"></i></div>
        <div class="stat-info"><label>Suggestions</label><h3><?= $stats['suggestion'] ?></h3></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon compliment"><i class="fas fa-star"></i></div>
        <div class="stat-info"><label>Compliments</label><h3><?= $stats['compliment'] ?></h3></div>
    </div>
</div>

<!-- Recent Feedback Table -->
<div class="card">
    <div class="card-header">
        Recent Feedback
        <a href="<?= BASE_URL ?>/admin/feedback.php" class="btn btn-outline btn-sm">View All</a>
    </div>
    <div class="card-body" style="padding:0;">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Student</th>
                        <th>Content</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($recent as $fb): ?>
                    <tr>
                        <td><?= $fb['id'] ?></td>
                        <td><?= $fb['is_anonymous'] ? '<em style="color:#94a3b8">Anonymous</em>' : e($fb['student_name']) ?></td>
                        <td style="max-width:260px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                            <?= e($fb['content']) ?>
                        </td>
                        <td><span class="badge badge-<?= $fb['category'] ?>"><?= ucfirst($fb['category']) ?></span></td>
                        <td><span class="badge badge-<?= $fb['status'] ?>"><?= ucfirst($fb['status']) ?></span></td>
                        <td><?= date('M j, Y', strtotime($fb['created_at'])) ?></td>
                        <td>
                            <a href="<?= BASE_URL ?>/admin/feedback_view.php?id=<?= $fb['id'] ?>"
                               class="btn btn-outline btn-sm"><i class="fas fa-eye"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($recent)): ?>
                    <tr><td colspan="7" style="text-align:center;color:#94a3b8;padding:2rem;">No feedback yet.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</main><!-- .main-content -->
</div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
