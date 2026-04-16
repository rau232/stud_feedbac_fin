<?php // includes/topbar.php ?>
<header class="topbar">
    <button class="sidebar-toggle" id="sidebarToggle">
        <i class="fas fa-bars"></i>
    </button>
    <div class="topbar-title"><?= e($pageTitle ?? '') ?></div>
    <div class="topbar-actions">
        <span class="topbar-date">
            <i class="fas fa-calendar-days"></i>
            <?= date('F j, Y') ?>
        </span>
    </div>
</header>
<main class="main-content">
