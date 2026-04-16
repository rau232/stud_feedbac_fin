<?php
// config/config.php - Application Constants

define('APP_NAME',    'Student Feedback System');
define('APP_VERSION', '1.0.0');
define('BASE_URL',    'http://localhost/STUDENT_FEEDBACK_SYSTEM');

// Session timeout in seconds (30 minutes)
define('SESSION_TIMEOUT', 1800);

// Roles
define('ROLE_ADMIN',   'admin');
define('ROLE_FACULTY', 'faculty');
define('ROLE_STUDENT', 'student');

// Feedback categories
define('CAT_COMPLAINT',  'complaint');
define('CAT_SUGGESTION', 'suggestion');
define('CAT_COMPLIMENT', 'compliment');

// Start session securely
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => SESSION_TIMEOUT,
        'path'     => '/',
        'secure'   => false, // set true in production with HTTPS
        'httponly' => true,
        'samesite' => 'Strict',
    ]);
    session_start();
}

// Auto-logout on timeout
if (isset($_SESSION['last_activity']) &&
    (time() - $_SESSION['last_activity']) > SESSION_TIMEOUT) {
    session_unset();
    session_destroy();
    header('Location: ' . BASE_URL . '/login.php?timeout=1');
    exit;
}
$_SESSION['last_activity'] = time();

/**
 * Redirect helper
 */
function redirect(string $url): void {
    header('Location: ' . $url);
    exit;
}

/**
 * Sanitize output
 */
function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

/**
 * Check if user is logged in with optional role check
 */
function requireLogin(string $role = ''): void {
    if (!isset($_SESSION['user_id'])) {
        redirect(BASE_URL . '/login.php');
    }
    if ($role && $_SESSION['role'] !== $role) {
        redirect(BASE_URL . '/index.php');
    }
}
?>
