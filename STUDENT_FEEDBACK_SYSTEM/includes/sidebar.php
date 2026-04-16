<?php
// includes/sidebar.php
// Renders role-appropriate sidebar navigation
$role    = $_SESSION['role']    ?? '';
$current = basename($_SERVER['PHP_SELF']);
?>
<nav class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <i class="fa-solid fa-comments-question-check"></i>
        <span><?= APP_NAME ?></span>
    </div>

    <ul class="sidebar-nav">
        <?php if ($role === ROLE_ADMIN): ?>
            <li class="nav-section-label">Overview</li>
            <li><a href="<?= BASE_URL ?>/admin/dashboard.php"
                   class="<?= $current === 'dashboard.php' ? 'active' : '' ?>">
                <i class="fas fa-gauge-high"></i> Dashboard</a></li>

            <li class="nav-section-label">Feedback</li>
            <li><a href="<?= BASE_URL ?>/admin/feedback.php"
                   class="<?= $current === 'feedback.php' ? 'active' : '' ?>">
                <i class="fas fa-inbox"></i> All Feedback</a></li>
            <li><a href="<?= BASE_URL ?>/admin/complaints.php"
                   class="<?= $current === 'complaints.php' ? 'active' : '' ?>">
                <i class="fas fa-triangle-exclamation"></i> Complaints</a></li>
            <li><a href="<?= BASE_URL ?>/admin/suggestions.php"
                   class="<?= $current === 'suggestions.php' ? 'active' : '' ?>">
                <i class="fas fa-lightbulb"></i> Suggestions</a></li>
            <li><a href="<?= BASE_URL ?>/admin/compliments.php"
                   class="<?= $current === 'compliments.php' ? 'active' : '' ?>">
                <i class="fas fa-star"></i> Compliments</a></li>

            <li class="nav-section-label">Manage</li>
            <li><a href="<?= BASE_URL ?>/admin/reports.php"
                   class="<?= $current === 'reports.php' ? 'active' : '' ?>">
                <i class="fas fa-chart-bar"></i> Reports</a></li>
            <li><a href="<?= BASE_URL ?>/admin/announcements.php"
                   class="<?= $current === 'announcements.php' ? 'active' : '' ?>">
                <i class="fas fa-bullhorn"></i> Announcements</a></li>
            <li><a href="<?= BASE_URL ?>/admin/users.php"
                   class="<?= $current === 'users.php' ? 'active' : '' ?>">
                <i class="fas fa-users"></i> Users</a></li>
            <li><a href="<?= BASE_URL ?>/admin/settings.php"
                   class="<?= $current === 'settings.php' ? 'active' : '' ?>">
                <i class="fas fa-gear"></i> Settings</a></li>

        <?php elseif ($role === ROLE_FACULTY): ?>
            <li class="nav-section-label">Overview</li>
            <li><a href="<?= BASE_URL ?>/faculty/dashboard.php"
                   class="<?= $current === 'dashboard.php' ? 'active' : '' ?>">
                <i class="fas fa-gauge-high"></i> Dashboard</a></li>
            <li><a href="<?= BASE_URL ?>/faculty/announcements.php"
                   class="<?= $current === 'announcements.php' ? 'active' : '' ?>">
                <i class="fas fa-bullhorn"></i> Announcements</a></li>
            <li><a href="<?= BASE_URL ?>/faculty/reports.php"
                   class="<?= $current === 'reports.php' ? 'active' : '' ?>">
                <i class="fas fa-chart-bar"></i> Reports</a></li>
            <li><a href="<?= BASE_URL ?>/faculty/settings.php"
                   class="<?= $current === 'settings.php' ? 'active' : '' ?>">
                <i class="fas fa-gear"></i> Settings</a></li>

        <?php elseif ($role === ROLE_STUDENT): ?>
            <li class="nav-section-label">Feedback</li>
            <li><a href="<?= BASE_URL ?>/student/dashboard.php"
                   class="<?= $current === 'dashboard.php' ? 'active' : '' ?>">
                <i class="fas fa-gauge-high"></i> Dashboard</a></li>
            <li><a href="<?= BASE_URL ?>/student/submit.php"
                   class="<?= $current === 'submit.php' ? 'active' : '' ?>">
                <i class="fas fa-paper-plane"></i> Submit Feedback</a></li>
            <li><a href="<?= BASE_URL ?>/student/history.php"
                   class="<?= $current === 'history.php' ? 'active' : '' ?>">
                <i class="fas fa-clock-rotate-left"></i> My Submissions</a></li>
            <li><a href="<?= BASE_URL ?>/student/announcements.php"
                   class="<?= $current === 'announcements.php' ? 'active' : '' ?>">
                <i class="fas fa-bullhorn"></i> Announcements</a></li>
            <li><a href="<?= BASE_URL ?>/student/settings.php"
                   class="<?= $current === 'settings.php' ? 'active' : '' ?>">
                <i class="fas fa-gear"></i> Settings</a></li>
        <?php endif; ?>
    </ul>

    <div class="sidebar-footer">
        <div class="user-chip">
            <div class="user-avatar"><?= strtoupper(substr($_SESSION['name'] ?? 'U', 0, 1)) ?></div>
            <div class="user-info">
                <span class="user-name"><?= e($_SESSION['name'] ?? '') ?></span>
                <span class="user-role"><?= ucfirst($role) ?></span>
            </div>
        </div>
        <a href="<?= BASE_URL ?>/logout.php" class="btn-logout" title="Logout">
            <i class="fas fa-right-from-bracket"></i>
        </a>
    </div>
</nav>
