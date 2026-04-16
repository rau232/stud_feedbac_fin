<?php
// admin/feedback.php — All Feedback with filters
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classification/classify.php';
requireLogin(ROLE_ADMIN);

$pageTitle = 'All Feedback';

$filters = [
    'category' => $_GET['category'] ?? '',
    'status'   => $_GET['status']   ?? '',
    'search'   => $_GET['search']   ?? '',
];
$page   = max(1, (int)($_GET['page'] ?? 1));
$limit  = 15;
$offset = ($page - 1) * $limit;

$rows = getFeedbackList($filters, $limit, $offset);

include __DIR__ . '/../includes/header.php';
?>
<div class="page-body">
<?php include __DIR__ . '/../includes/sidebar.php'; ?>
<div style="flex:1;display:flex;flex-direction:column;">
<?php include __DIR__ . '/../includes/topbar.php'; ?>

<!-- Filters -->
<form method="GET" style="display:flex;gap:.75rem;flex-wrap:wrap;margin-bottom:1.25rem;">
    <select name="category" class="form-control" style="width:auto;">
        <option value="">All Categories</option>
        <option value="complaint"  <?= $filters['category']==='complaint'  ? 'selected':'' ?>>Complaints</option>
        <option value="suggestion" <?= $filters['category']==='suggestion' ? 'selected':'' ?>>Suggestions</option>
        <option value="compliment" <?= $filters['category']==='compliment' ? 'selected':'' ?>>Compliments</option>
    </select>
    <select name="status" class="form-control" style="width:auto;">
        <option value="">All Statuses</option>
        <option value="pending"  <?= $filters['status']==='pending'  ? 'selected':'' ?>>Pending</option>
        <option value="reviewed" <?= $filters['status']==='reviewed' ? 'selected':'' ?>>Reviewed</option>
        <option value="resolved" <?= $filters['status']==='resolved' ? 'selected':'' ?>>Resolved</option>
    </select>
    <input type="text" name="search" class="form-control" placeholder="Search feedback…"
           value="<?= e($filters['search']) ?>" style="width:220px;">
    <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i> Filter</button>
    <a href="<?= BASE_URL ?>/admin/feedback.php" class="btn btn-outline">Reset</a>
</form>

<div class="card">
    <div class="card-header">Feedback List</div>
    <div class="card-body" style="padding:0;">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th><th>Student</th><th>Content</th>
                        <th>Category</th><th>Status</th><th>Date</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($rows as $fb): ?>
                    <tr>
                        <td><?= $fb['id'] ?></td>
                        <td><?= $fb['is_anonymous'] ? '<em style="color:#94a3b8">Anonymous</em>' : e($fb['student_name']) ?></td>
                        <td style="max-width:300px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                            <?= e($fb['content']) ?></td>
                        <td><span class="badge badge-<?= $fb['category'] ?>"><?= ucfirst($fb['category']) ?></span></td>
                        <td><span class="badge badge-<?= $fb['status']   ?>"><?= ucfirst($fb['status'])   ?></span></td>
                        <td><?= date('M j, Y', strtotime($fb['created_at'])) ?></td>
                        <td style="display:flex;gap:.4rem;">
                            <a href="<?= BASE_URL ?>/admin/feedback_view.php?id=<?= $fb['id'] ?>"
                               class="btn btn-outline btn-sm"><i class="fas fa-eye"></i></a>
                            <a href="<?= BASE_URL ?>/admin/feedback_delete.php?id=<?= $fb['id'] ?>"
                               class="btn btn-danger btn-sm"
                               data-confirm="Delete this feedback permanently?"
                               ><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($rows)): ?>
                    <tr><td colspan="7" style="text-align:center;color:#94a3b8;padding:2rem;">No feedback found.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</main>
</div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
