<?php
// admin/complaints.php — shortcut to feedback.php filtered by complaint
require_once __DIR__ . '/../config/config.php';
requireLogin(ROLE_ADMIN);
redirect(BASE_URL . '/admin/feedback.php?category=complaint');
