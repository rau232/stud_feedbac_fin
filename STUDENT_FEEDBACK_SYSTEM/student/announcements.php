<?php
// student/announcements.php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
requireLogin(ROLE_STUDENT);

$pageTitle = 'Announcements';

$announcements = $conn->query(
    "SELECT a.*, u.name AS author_name FROM announcements a
     JOIN users u ON u.id = a.author_id
     WHERE a.audience IN ('all','student')
     ORDER BY a.is_pinned DESC, a.created_at DESC"
)->fetch_all(MYSQLI_ASSOC);

include __DIR__ . '/../includes/header.php';
?>
<div class="page-body">
<?php include __DIR__ . '/../includes/sidebar.php'; ?>
<div style="flex:1;display:flex;flex-direction:column;">
<?php include __DIR__ . '/../includes/topbar.php'; ?>

<div style="max-width:800px;display:flex;flex-direction:column;gap:1rem;">
<?php if (empty($announcements)): ?>
    <div class="card"><div class="card-body" style="text-align:center;color:#94a3b8;padding:3rem;">
        No announcements at this time.
    </div></div>
<?php endif; ?>
<?php foreach ($announcements as $a): ?>
    <div class="card" style="<?= $a['is_pinned'] ? 'border-left:4px solid var(--warning);' : '' ?>">
        <div class="card-header">
            <div>
                <?php if ($a['is_pinned']): ?>
                    <span style="font-size:.7rem;color:var(--warning);font-weight:700;margin-right:.5rem;">
                        <i class="fas fa-thumbtack"></i> PINNED
                    </span>
                <?php endif; ?>
                <strong><?= e($a['title']) ?></strong>
            </div>
            <small style="color:#94a3b8;white-space:nowrap;">
                <?= e($a['author_name']) ?> · <?= date('M j, Y', strtotime($a['created_at'])) ?>
            </small>
        </div>
        <div class="card-body">
            <p style="line-height:1.75;margin:0;"><?= nl2br(e($a['content'])) ?></p>
        </div>
    </div>
<?php endforeach; ?>
</div>

</main>
</div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
