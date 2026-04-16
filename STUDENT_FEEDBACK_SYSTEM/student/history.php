<?php
// student/history.php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
requireLogin(ROLE_STUDENT);

$pageTitle = 'My Submissions';
$studentId = $_SESSION['user_id'];

$page   = max(1, (int)($_GET['page'] ?? 1));
$limit  = 10;
$offset = ($page - 1) * $limit;

$stmt = $conn->prepare(
    "SELECT f.*, c.category FROM feedback f
     LEFT JOIN classification c ON c.feedback_id = f.id
     WHERE f.student_id = ?
     ORDER BY f.created_at DESC
     LIMIT ? OFFSET ?"
);
$stmt->bind_param('iii', $studentId, $limit, $offset);
$stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Count total
$total = (int)$conn->query(
    "SELECT COUNT(*) FROM feedback WHERE student_id = $studentId"
)->fetch_row()[0];
$totalPages = ceil($total / $limit);

include __DIR__ . '/../includes/header.php';
?>
<div class="page-body">
<?php include __DIR__ . '/../includes/sidebar.php'; ?>
<div style="flex:1;display:flex;flex-direction:column;">
<?php include __DIR__ . '/../includes/topbar.php'; ?>

<div class="card">
    <div class="card-header">
        My Feedback Submissions
        <a href="<?= BASE_URL ?>/student/submit.php" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> New
        </a>
    </div>
    <div class="card-body" style="padding:0;">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>#</th><th>Content</th><th>Category</th><th>Anonymous</th><th>Status</th><th>Date</th><th>Response</th></tr>
                </thead>
                <tbody>
                <?php foreach ($rows as $fb): ?>
                    <?php
                    // Check for admin response
                    $hasResp = (int)$conn->query(
                        "SELECT COUNT(*) FROM responses WHERE feedback_id = {$fb['id']}"
                    )->fetch_row()[0];
                    ?>
                    <tr>
                        <td><?= $fb['id'] ?></td>
                        <td style="max-width:320px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                            <?= e($fb['content']) ?></td>
                        <td><span class="badge badge-<?= $fb['category'] ?>"><?= ucfirst($fb['category'] ?? '—') ?></span></td>
                        <td><?= $fb['is_anonymous']
                            ? '<i class="fas fa-user-secret" style="color:#64748b;" title="Anonymous"></i>'
                            : '<i class="fas fa-user" style="color:#cbd5e1;"></i>' ?></td>
                        <td><span class="badge badge-<?= $fb['status'] ?>"><?= ucfirst($fb['status']) ?></span></td>
                        <td><?= date('M j, Y', strtotime($fb['created_at'])) ?></td>
                        <td>
                            <?php if ($hasResp): ?>
                                <a href="<?= BASE_URL ?>/student/feedback_response.php?id=<?= $fb['id'] ?>"
                                   class="btn btn-outline btn-sm">
                                    <i class="fas fa-envelope-open-text"></i> View
                                </a>
                            <?php else: ?>
                                <span style="color:#94a3b8;font-size:.8rem;">Pending</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($rows)): ?>
                    <tr><td colspan="7" style="text-align:center;color:#94a3b8;padding:2rem;">
                        No submissions yet. <a href="<?= BASE_URL ?>/student/submit.php">Submit your first!</a>
                    </td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Pagination -->
<?php if ($totalPages > 1): ?>
<div style="display:flex;gap:.5rem;justify-content:center;margin-top:1.25rem;">
    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
        <a href="?page=<?= $p ?>"
           class="btn <?= $p === $page ? 'btn-primary' : 'btn-outline' ?> btn-sm"><?= $p ?></a>
    <?php endfor; ?>
</div>
<?php endif; ?>

</main>
</div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
