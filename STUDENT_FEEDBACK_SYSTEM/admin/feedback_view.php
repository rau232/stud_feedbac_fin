<?php
// admin/feedback_view.php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
requireLogin(ROLE_ADMIN);

$id = (int)($_GET['id'] ?? 0);
if (!$id) redirect(BASE_URL . '/admin/feedback.php');

// Fetch feedback with classification
$stmt = $conn->prepare(
    "SELECT f.*, c.category, u.name AS student_name
     FROM feedback f
     LEFT JOIN classification c ON c.feedback_id = f.id
     LEFT JOIN users u ON u.id = f.student_id
     WHERE f.id = ? LIMIT 1"
);
$stmt->bind_param('i', $id);
$stmt->execute();
$fb = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$fb) redirect(BASE_URL . '/admin/feedback.php');

// Handle response submission
$success = '';
$error   = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['response_content'])) {
    $content  = trim($_POST['response_content']);
    $adminId  = $_SESSION['user_id'];
    if ($content) {
        $r = $conn->prepare("INSERT INTO responses (feedback_id, admin_id, content) VALUES (?,?,?)");
        $r->bind_param('iis', $id, $adminId, $content);
        $r->execute();
        $r->close();

        // Update status
        $u = $conn->prepare("UPDATE feedback SET status='resolved' WHERE id=?");
        $u->bind_param('i', $id);
        $u->execute();
        $u->close();

        $success = 'Response saved and feedback marked as resolved.';
        $fb['status'] = 'resolved';
    } else {
        $error = 'Response cannot be empty.';
    }
}

// Fetch existing responses
$rStmt = $conn->prepare(
    "SELECT r.*, u.name AS admin_name FROM responses r
     JOIN users u ON u.id = r.admin_id
     WHERE r.feedback_id = ? ORDER BY r.created_at ASC"
);
$rStmt->bind_param('i', $id);
$rStmt->execute();
$responses = $rStmt->get_result()->fetch_all(MYSQLI_ASSOC);
$rStmt->close();

$pageTitle = 'Feedback #' . $id;
include __DIR__ . '/../includes/header.php';
?>
<div class="page-body">
<?php include __DIR__ . '/../includes/sidebar.php'; ?>
<div style="flex:1;display:flex;flex-direction:column;">
<?php include __DIR__ . '/../includes/topbar.php'; ?>

<?php if ($success): ?><div class="alert alert-success" data-auto-close><i class="fas fa-check-circle"></i> <?= e($success) ?></div><?php endif; ?>
<?php if ($error):   ?><div class="alert alert-danger"  data-auto-close><i class="fas fa-circle-exclamation"></i> <?= e($error) ?></div><?php endif; ?>

<div class="card" style="margin-bottom:1.25rem;">
    <div class="card-header">
        Feedback Details
        <span class="badge badge-<?= $fb['category'] ?>"><?= ucfirst($fb['category']) ?></span>
    </div>
    <div class="card-body">
        <table style="font-size:.875rem;width:100%;">
            <tr><td style="width:140px;color:#64748b;font-weight:600;">Student</td>
                <td><?= $fb['is_anonymous'] ? '<em>Anonymous</em>' : e($fb['student_name']) ?></td></tr>
            <tr><td style="color:#64748b;font-weight:600;">Status</td>
                <td><span class="badge badge-<?= $fb['status'] ?>"><?= ucfirst($fb['status']) ?></span></td></tr>
            <tr><td style="color:#64748b;font-weight:600;">Submitted</td>
                <td><?= date('F j, Y g:i A', strtotime($fb['created_at'])) ?></td></tr>
            <tr><td style="color:#64748b;font-weight:600;vertical-align:top;padding-top:.5rem;">Content</td>
                <td style="padding-top:.5rem;line-height:1.6;"><?= nl2br(e($fb['content'])) ?></td></tr>
        </table>
    </div>
</div>

<!-- Responses -->
<?php if ($responses): ?>
<div class="card" style="margin-bottom:1.25rem;">
    <div class="card-header">Responses</div>
    <div class="card-body" style="display:flex;flex-direction:column;gap:1rem;">
        <?php foreach ($responses as $res): ?>
        <div style="background:#f8fafc;border-radius:8px;padding:1rem;">
            <div style="display:flex;justify-content:space-between;margin-bottom:.5rem;">
                <strong style="font-size:.85rem;"><?= e($res['admin_name']) ?></strong>
                <span style="font-size:.78rem;color:#94a3b8;"><?= date('M j, Y g:i A', strtotime($res['created_at'])) ?></span>
            </div>
            <p style="font-size:.875rem;line-height:1.6;margin:0;"><?= nl2br(e($res['content'])) ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- Reply form (complaints only viewable by admin — visible here) -->
<div class="card">
    <div class="card-header">Add Response</div>
    <div class="card-body">
        <form method="POST">
            <div class="form-group">
                <label>Response Message</label>
                <textarea name="response_content" class="form-control"
                          placeholder="Write your response…" data-maxlength="1000"
                          rows="5"></textarea>
            </div>
            <div style="display:flex;gap:.75rem;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-paper-plane"></i> Send Response
                </button>
                <a href="<?= BASE_URL ?>/admin/feedback.php" class="btn btn-outline">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>
        </form>
    </div>
</div>

</main>
</div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
