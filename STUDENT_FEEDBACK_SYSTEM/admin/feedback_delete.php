<?php
// admin/feedback_delete.php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
requireLogin(ROLE_ADMIN);

$id = (int)($_GET['id'] ?? 0);
if ($id) {
    $stmt = $conn->prepare("DELETE FROM feedback WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
}
redirect(BASE_URL . '/admin/feedback.php');
