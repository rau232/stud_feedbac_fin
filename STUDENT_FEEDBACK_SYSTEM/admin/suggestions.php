<?php
require_once __DIR__ . '/../config/config.php';
requireLogin(ROLE_ADMIN);
redirect(BASE_URL . '/admin/feedback.php?category=suggestion');
