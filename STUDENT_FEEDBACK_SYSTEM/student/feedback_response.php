<?php
// student/feedback_response.php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
requireLogin(ROLE_STUDENT);

$id        = (int)($_GET['id'] ?? 0);
$studentId = $_SESSION['user_id'];
if (!$id) redirect(BASE_URL . '/student/history.php');

// Verify ownership
$stmt = $conn->prepare(
    "SELECT f.*, c.category FROM feedback f
     LEFT JOIN classification c ON c.feedback_id = f.id
     WHERE f.id = ? AND f.student_id = ? LIMIT 1"
);
$stmt->bind_param('ii', $id, $studentId);
$stmt->execute();
$fb = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$fb) redirect(BASE_URL . '/student/history.php');

// Fetch responses
$rStmt = $conn->prepare(
    "SELECT r.*, u.name AS admin_name FROM responses r
     JOIN users u ON u.id = r.admin_id
     WHERE r.feedback_id = ? ORDER BY r.created_at ASC"
);
$rStmt->bind_param('i', $id);
$rStmt->execute();
$responses = $rStmt->get_result()->fetch_all(MYSQLI_ASSOC);
$rStmt->close();

$pageTitle = 'Response to Feedback #' . $id;
include __DIR__ . '/../includes/header.php';
?>
<div class="page-body">
<?php include __DIR__ . '/../includes/sidebar.php'; ?>
<div style="flex:1;display:flex;flex-direction:column;">
<?php include __DIR__ . '/../includes/topbar.php'; ?>

<div style="max-width:700px;">
    <div class="card" style="margin-bottom:1.25rem;">
        <div class="card-header">
            Your Feedback
            <span class="badge badge-<?= $fb['category'] ?>"><?= ucfirst($fb['category']) ?></span>
        </div>
        <div class="card-body">
            <p style="line-height:1.7;"><?= nl2br(e($fb['content'])) ?></p>
            <small style="color:#94a3b8;">Submitted: <?= date('F j, Y g:i A', strtotime($fb['created_at'])) ?></small>
        </div>
    </div>

    <?php foreach ($responses as $res): ?>
    <div class="card" style="border-left:4px solid var(--primary);">
        <div class="card-header" style="background:var(--primary-light);">
            <span><i class="fas fa-user-shield"></i> Response from <?= e($res['admin_name']) ?></span>
            <small style="color:#64748b;"><?= date('F j, Y g:i A', strtotime($res['created_at'])) ?></small>
        </div>
        <div class="card-body">
            <p style="line-height:1.7;"><?= nl2br(e($res['content'])) ?></p>
        </div>
    </div>
    <?php endforeach; ?>

    <div style="margin-top:1rem;">
        <a href="<?= BASE_URL ?>/student/history.php" class="btn btn-outline">
            <i class="fas fa-arrow-left"></i> Back to History
        </a>
    </div>
</div>

</main>
</div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
