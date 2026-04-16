<?php
// faculty/dashboard.php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classification/classify.php';
requireLogin(ROLE_FACULTY);

$pageTitle = 'Faculty Dashboard';
$stats     = getFeedbackStats();

// Latest pinned announcement
$pinned = $conn->query(
    "SELECT * FROM announcements WHERE is_pinned = 1
     AND audience IN ('all','faculty')
     ORDER BY created_at DESC LIMIT 1"
)->fetch_assoc();

// Recent public feedback (suggestions + compliments only — no complaints)
$stmt = $conn->prepare(
    "SELECT f.*, c.category FROM feedback f
     JOIN classification c ON c.feedback_id = f.id
     WHERE c.category IN ('suggestion','compliment')
     ORDER BY f.created_at DESC LIMIT 6"
);
$stmt->execute();
$publicFeedback = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

include __DIR__ . '/../includes/header.php';
?>
<div class="page-body">
<?php include __DIR__ . '/../includes/sidebar.php'; ?>
<div style="flex:1;display:flex;flex-direction:column;">
<?php include __DIR__ . '/../includes/topbar.php'; ?>

<!-- Pinned Announcement Banner -->
<?php if ($pinned): ?>
<div style="background:#fffbeb;border:1px solid #fcd34d;border-radius:10px;
            padding:1rem 1.25rem;margin-bottom:1.25rem;display:flex;gap:.75rem;align-items:flex-start;">
    <i class="fas fa-thumbtack" style="color:var(--warning);margin-top:.1rem;"></i>
    <div>
        <strong><?= e($pinned['title']) ?></strong>
        <p style="margin:.25rem 0 0;font-size:.875rem;color:#78350f;"><?= e(mb_substr($pinned['content'], 0, 200)) ?>…</p>
    </div>
    <a href="<?= BASE_URL ?>/faculty/announcements.php" class="btn btn-outline btn-sm" style="margin-left:auto;white-space:nowrap;">
        Read More
    </a>
</div>
<?php endif; ?>

<!-- Stats (read-only overview — no complaints shown) -->
<div class="stats-grid" style="grid-template-columns:repeat(3,1fr);">
    <div class="stat-card">
        <div class="stat-icon total"><i class="fas fa-inbox"></i></div>
        <div class="stat-info"><label>Total Feedback</label><h3><?= $stats['total'] ?></h3></div>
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

<!-- Public Feedback Feed -->
<div class="card">
    <div class="card-header">
        Recent Public Feedback
        <span style="font-size:.75rem;color:#94a3b8;font-weight:400;">
            Complaints are confidential and not shown here
        </span>
    </div>
    <div class="card-body" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:1rem;">
        <?php if (empty($publicFeedback)): ?>
            <p style="color:#94a3b8;grid-column:1/-1;text-align:center;padding:2rem 0;">No public feedback yet.</p>
        <?php endif; ?>
        <?php foreach ($publicFeedback as $fb): ?>
        <div style="background:#f8fafc;border-radius:10px;padding:1rem;border:1px solid var(--border);">
            <div style="margin-bottom:.5rem;">
                <span class="badge badge-<?= $fb['category'] ?>"><?= ucfirst($fb['category']) ?></span>
            </div>
            <p style="font-size:.875rem;line-height:1.6;color:var(--text);margin:0 0 .5rem;">
                "<?= e(mb_substr($fb['content'], 0, 160)) ?><?= mb_strlen($fb['content']) > 160 ? '…' : '' ?>"
            </p>
            <small style="color:#94a3b8;"><?= date('M j, Y', strtotime($fb['created_at'])) ?></small>
        </div>
        <?php endforeach; ?>
    </div>
</div>

</main>
</div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
