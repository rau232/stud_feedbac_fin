<?php
// student/dashboard.php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classification/classify.php';
requireLogin(ROLE_STUDENT);

$pageTitle  = 'Student Dashboard';
$studentId  = $_SESSION['user_id'];

// My feedback stats
$stmt = $conn->prepare(
    "SELECT c.category, COUNT(*) as total
     FROM feedback f
     JOIN classification c ON c.feedback_id = f.id
     WHERE f.student_id = ?
     GROUP BY c.category"
);
$stmt->bind_param('i', $studentId);
$stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$myStats = ['complaint' => 0, 'suggestion' => 0, 'compliment' => 0];
foreach ($rows as $r) $myStats[$r['category']] = (int)$r['total'];
$myStats['total'] = array_sum($myStats);

// Recent submissions
$recent = getFeedbackList(['student_id' => $studentId], 5, 0);
// Note: getFeedbackList fetches all — we'll filter manually for student
$stmt2 = $conn->prepare(
    "SELECT f.*, c.category FROM feedback f
     LEFT JOIN classification c ON c.feedback_id = f.id
     WHERE f.student_id = ?
     ORDER BY f.created_at DESC LIMIT 5"
);
$stmt2->bind_param('i', $studentId);
$stmt2->execute();
$myRecent = $stmt2->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt2->close();

// Latest announcements
$ann = $conn->query(
    "SELECT * FROM announcements
     WHERE audience IN ('all','student')
     ORDER BY is_pinned DESC, created_at DESC LIMIT 3"
)->fetch_all(MYSQLI_ASSOC);

include __DIR__ . '/../includes/header.php';
?>
<div class="page-body">
<?php include __DIR__ . '/../includes/sidebar.php'; ?>
<div style="flex:1;display:flex;flex-direction:column;">
<?php include __DIR__ . '/../includes/topbar.php'; ?>

<!-- Welcome Banner -->
<div style="background:linear-gradient(135deg,#1d4ed8,#0891b2);border-radius:12px;padding:1.5rem 2rem;
            color:#fff;margin-bottom:1.5rem;display:flex;align-items:center;justify-content:space-between;">
    <div>
        <h2 style="font-size:1.25rem;font-weight:800;margin-bottom:.25rem;">
            Welcome back, <?= e($_SESSION['name']) ?>!
        </h2>
        <p style="opacity:.85;font-size:.875rem;margin:0;">
            Your voice matters. Share feedback to help improve the department.
        </p>
    </div>
    <a href="<?= BASE_URL ?>/student/submit.php" class="btn"
       style="background:#fff;color:#1d4ed8;font-weight:700;white-space:nowrap;">
        <i class="fas fa-paper-plane"></i> Submit Feedback
    </a>
</div>

<!-- Stats -->
<div class="stats-grid" style="grid-template-columns:repeat(4,1fr);">
    <div class="stat-card">
        <div class="stat-icon total"><i class="fas fa-inbox"></i></div>
        <div class="stat-info"><label>My Submissions</label><h3><?= $myStats['total'] ?></h3></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon complaint"><i class="fas fa-triangle-exclamation"></i></div>
        <div class="stat-info"><label>Complaints</label><h3><?= $myStats['complaint'] ?></h3></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon suggestion"><i class="fas fa-lightbulb"></i></div>
        <div class="stat-info"><label>Suggestions</label><h3><?= $myStats['suggestion'] ?></h3></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon compliment"><i class="fas fa-star"></i></div>
        <div class="stat-info"><label>Compliments</label><h3><?= $myStats['compliment'] ?></h3></div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 340px;gap:1.25rem;align-items:start;">

    <!-- Recent Submissions -->
    <div class="card">
        <div class="card-header">
            My Recent Submissions
            <a href="<?= BASE_URL ?>/student/history.php" class="btn btn-outline btn-sm">View All</a>
        </div>
        <div class="card-body" style="padding:0;">
            <div class="table-wrap">
                <table>
                    <thead><tr><th>#</th><th>Content</th><th>Category</th><th>Status</th><th>Date</th></tr></thead>
                    <tbody>
                    <?php foreach ($myRecent as $fb): ?>
                        <tr>
                            <td><?= $fb['id'] ?></td>
                            <td style="max-width:260px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                <?= e($fb['content']) ?>
                            </td>
                            <td><span class="badge badge-<?= $fb['category'] ?>"><?= ucfirst($fb['category'] ?? '—') ?></span></td>
                            <td><span class="badge badge-<?= $fb['status']   ?>"><?= ucfirst($fb['status'])   ?></span></td>
                            <td><?= date('M j, Y', strtotime($fb['created_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($myRecent)): ?>
                        <tr><td colspan="5" style="text-align:center;color:#94a3b8;padding:2rem;">
                            No submissions yet. <a href="<?= BASE_URL ?>/student/submit.php">Submit your first feedback!</a>
                        </td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Announcements sidebar -->
    <div class="card">
        <div class="card-header">
            Announcements
            <a href="<?= BASE_URL ?>/student/announcements.php" class="btn btn-outline btn-sm">All</a>
        </div>
        <div class="card-body" style="display:flex;flex-direction:column;gap:.85rem;">
            <?php if (empty($ann)): ?>
                <p style="color:#94a3b8;font-size:.85rem;text-align:center;">No announcements.</p>
            <?php endif; ?>
            <?php foreach ($ann as $a): ?>
            <div style="border-left:3px solid var(--primary);padding:.6rem .85rem;background:#f8fafc;border-radius:0 8px 8px 0;">
                <?php if ($a['is_pinned']): ?>
                    <span style="font-size:.7rem;color:var(--warning);font-weight:700;">
                        <i class="fas fa-thumbtack"></i> PINNED
                    </span><br>
                <?php endif; ?>
                <strong style="font-size:.875rem;"><?= e($a['title']) ?></strong>
                <p style="font-size:.8rem;color:#64748b;margin:.25rem 0 0;"><?= e(mb_substr($a['content'], 0, 100)) ?>…</p>
                <small style="color:#94a3b8;"><?= date('M j, Y', strtotime($a['created_at'])) ?></small>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

</div>

</main>
</div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
