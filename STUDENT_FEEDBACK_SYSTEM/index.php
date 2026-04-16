<?php
// index.php — Route to correct dashboard based on role
require_once 'config/config.php';

if (!isset($_SESSION['user_id'])) {
    redirect(BASE_URL . '/login.php');
}

$role = $_SESSION['role'] ?? '';
switch ($role) {
    case ROLE_ADMIN:   redirect(BASE_URL . '/admin/dashboard.php');   break;
    case ROLE_FACULTY: redirect(BASE_URL . '/faculty/dashboard.php'); break;
    case ROLE_STUDENT: redirect(BASE_URL . '/student/dashboard.php'); break;
    default:           redirect(BASE_URL . '/login.php');
}
