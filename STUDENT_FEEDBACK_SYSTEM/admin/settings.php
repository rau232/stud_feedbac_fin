<?php
// admin/settings.php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
requireLogin(ROLE_ADMIN);

$pageTitle = 'Settings';
$success   = '';
$error     = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current = $_POST['current_password'] ?? '';
    $new     = $_POST['new_password']     ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->bind_param('i', $_SESSION['user_id']);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!password_verify($current, $user['password'])) {
        $error = 'Current password is incorrect.';
    } elseif (strlen($new) < 8) {
        $error = 'New password must be at least 8 characters.';
    } elseif ($new !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $hash = password_hash($new, PASSWORD_BCRYPT);
        $u = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $u->bind_param('si', $hash, $_SESSION['user_id']);
        $u->execute();
        $u->close();
        $success = 'Password updated successfully.';
    }
}

include __DIR__ . '/../includes/header.php';
?>
<div class="page-body">
<?php include __DIR__ . '/../includes/sidebar.php'; ?>
<div style="flex:1;display:flex;flex-direction:column;">
<?php include __DIR__ . '/../includes/topbar.php'; ?>

<div style="max-width:500px;">
<?php if ($success): ?><div class="alert alert-success" data-auto-close><i class="fas fa-check-circle"></i> <?= e($success) ?></div><?php endif; ?>
<?php if ($error):   ?><div class="alert alert-danger"  data-auto-close><i class="fas fa-circle-exclamation"></i> <?= e($error) ?></div><?php endif; ?>

<div class="card" style="margin-bottom:1.25rem;">
    <div class="card-header">Account Information</div>
    <div class="card-body">
        <table style="font-size:.875rem;width:100%;">
            <tr><td style="color:#64748b;padding:.4rem 0;width:130px;">Name</td><td><?= e($_SESSION['name']) ?></td></tr>
            <tr><td style="color:#64748b;padding:.4rem 0;">Email</td><td><?= e($_SESSION['email']) ?></td></tr>
            <tr><td style="color:#64748b;padding:.4rem 0;">Role</td><td>Administrator</td></tr>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header">Change Password</div>
    <div class="card-body">
        <form method="POST">
            <div class="form-group"><label>Current Password</label>
                <input type="password" name="current_password" class="form-control" required></div>
            <div class="form-group"><label>New Password</label>
                <input type="password" name="new_password" class="form-control" required minlength="8"></div>
            <div class="form-group"><label>Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control" required></div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-key"></i> Update Password</button>
        </form>
    </div>
</div>

<!-- Gemini API Key setting hint -->
<div class="card" style="margin-top:1.25rem;">
    <div class="card-header">AI Classification</div>
    <div class="card-body">
        <p style="font-size:.875rem;color:#64748b;margin:0 0 .75rem;">
            The system uses <strong>Gemini AI</strong> to automatically classify feedback.
            Update your API key in <code>config/gemini.php</code>.
        </p>
        <div class="alert alert-info" style="margin:0;">
            <i class="fas fa-circle-info"></i>
            If the Gemini API is unavailable, the system falls back to a built-in keyword-based classifier automatically.
        </div>
    </div>
</div>

</div>
</main>
</div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
