<?php
// faculty/announcements.php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
requireLogin(ROLE_FACULTY);

$pageTitle = 'Announcements';
$success   = '';
$error     = '';

// Post announcement
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title    = trim($_POST['title']    ?? '');
    $content  = trim($_POST['content']  ?? '');
    $audience = $_POST['audience']      ?? 'all';
    $pinned   = isset($_POST['is_pinned']) ? 1 : 0;
    $authorId = $_SESSION['user_id'];

    if (!$title || !$content) {
        $error = 'Title and content are required.';
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO announcements (author_id, title, content, audience, is_pinned) VALUES (?,?,?,?,?)"
        );
        $stmt->bind_param('isssi', $authorId, $title, $content, $audience, $pinned);
        $stmt->execute() ? ($success = 'Announcement posted.') : ($error = 'Failed to post.');
        $stmt->close();
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $did = (int)$_GET['delete'];
    $conn->prepare("DELETE FROM announcements WHERE id = ? AND author_id = ?")->bind_param('ii', $did, $_SESSION['user_id']);
    redirect(BASE_URL . '/faculty/announcements.php');
}

$announcements = $conn->query(
    "SELECT a.*, u.name AS author_name FROM announcements a
     JOIN users u ON u.id = a.author_id
     WHERE a.audience IN ('all','faculty')
     ORDER BY a.is_pinned DESC, a.created_at DESC"
)->fetch_all(MYSQLI_ASSOC);

include __DIR__ . '/../includes/header.php';
?>
<div class="page-body">
<?php include __DIR__ . '/../includes/sidebar.php'; ?>
<div style="flex:1;display:flex;flex-direction:column;">
<?php include __DIR__ . '/../includes/topbar.php'; ?>

<?php if ($success): ?><div class="alert alert-success" data-auto-close><i class="fas fa-check-circle"></i> <?= e($success) ?></div><?php endif; ?>
<?php if ($error):   ?><div class="alert alert-danger"  data-auto-close><i class="fas fa-circle-exclamation"></i> <?= e($error) ?></div><?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 360px;gap:1.25rem;align-items:start;">

    <!-- List -->
    <div style="display:flex;flex-direction:column;gap:1rem;">
        <?php if (empty($announcements)): ?>
            <div class="card"><div class="card-body" style="text-align:center;color:#94a3b8;padding:3rem;">
                No announcements yet.
            </div></div>
        <?php endif; ?>
        <?php foreach ($announcements as $a): ?>
        <div class="card" style="<?= $a['is_pinned'] ? 'border-left:4px solid var(--warning);' : '' ?>">
            <div class="card-header">
                <div>
                    <?php if ($a['is_pinned']): ?>
                        <span style="font-size:.7rem;color:var(--warning);font-weight:700;margin-right:.4rem;">
                            <i class="fas fa-thumbtack"></i> PINNED
                        </span>
                    <?php endif; ?>
                    <strong><?= e($a['title']) ?></strong>
                    <span class="badge" style="background:#f1f5f9;color:#64748b;margin-left:.5rem;"><?= ucfirst($a['audience']) ?></span>
                </div>
                <div style="display:flex;align-items:center;gap:.5rem;">
                    <small style="color:#94a3b8;"><?= e($a['author_name']) ?> · <?= date('M j, Y', strtotime($a['created_at'])) ?></small>
                    <?php if ($a['author_id'] == $_SESSION['user_id']): ?>
                    <a href="?delete=<?= $a['id'] ?>"
                       class="btn btn-danger btn-sm"
                       data-confirm="Delete this announcement?">
                        <i class="fas fa-trash"></i>
                    </a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-body">
                <p style="line-height:1.75;margin:0;"><?= nl2br(e($a['content'])) ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Post Form -->
    <div class="card" style="position:sticky;top:76px;">
        <div class="card-header">Post Announcement</div>
        <div class="card-body">
            <form method="POST">
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Content</label>
                    <textarea name="content" class="form-control" rows="5" data-maxlength="2000" required></textarea>
                </div>
                <div class="form-group">
                    <label>Audience</label>
                    <select name="audience" class="form-control">
                        <option value="all">Everyone</option>
                        <option value="student">Students Only</option>
                        <option value="faculty">Faculty Only</option>
                    </select>
                </div>
                <div class="form-group" style="display:flex;align-items:center;gap:.6rem;">
                    <input type="checkbox" id="is_pinned" name="is_pinned" style="width:16px;height:16px;">
                    <label for="is_pinned" style="margin:0;cursor:pointer;">Pin this announcement</label>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-bullhorn"></i> Post
                </button>
            </form>
        </div>
    </div>

</div>

</main>
</div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
