<?php
// admin/users.php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
requireLogin(ROLE_ADMIN);

$pageTitle = 'User Management';
$success = $error = '';

// Handle Add User
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'add') {
    $name     = trim($_POST['name']     ?? '');
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');
    $role     = $_POST['role'] ?? ROLE_STUDENT;

    if (!$name || !$email || !$password) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address.';
    } else {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $conn->prepare(
            "INSERT INTO users (name, email, password, role) VALUES (?,?,?,?)"
        );
        $stmt->bind_param('ssss', $name, $email, $hash, $role);
        if ($stmt->execute()) {
            $success = "User '$name' created successfully.";
        } else {
            $error = 'Email already exists.';
        }
        $stmt->close();
    }
}

// Handle toggle active
if (isset($_GET['toggle'])) {
    $tid = (int)$_GET['toggle'];
    $conn->query("UPDATE users SET is_active = NOT is_active WHERE id = $tid AND role != 'admin'");
    redirect(BASE_URL . '/admin/users.php?success=1');
}

// Fetch all users
$users = $conn->query("SELECT * FROM users ORDER BY role, name")->fetch_all(MYSQLI_ASSOC);

include __DIR__ . '/../includes/header.php';
?>
<div class="page-body">
<?php include __DIR__ . '/../includes/sidebar.php'; ?>
<div style="flex:1;display:flex;flex-direction:column;">
<?php include __DIR__ . '/../includes/topbar.php'; ?>

<?php if ($success): ?><div class="alert alert-success" data-auto-close><i class="fas fa-check-circle"></i> <?= e($success) ?></div><?php endif; ?>
<?php if ($error):   ?><div class="alert alert-danger"  data-auto-close><i class="fas fa-circle-exclamation"></i> <?= e($error) ?></div><?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 360px;gap:1.25rem;align-items:start;">
    <!-- User List -->
    <div class="card">
        <div class="card-header">All Users</div>
        <div class="card-body" style="padding:0;">
            <div class="table-wrap">
                <table>
                    <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Action</th></tr></thead>
                    <tbody>
                    <?php foreach ($users as $u): ?>
                        <tr>
                            <td><?= $u['id'] ?></td>
                            <td><?= e($u['name']) ?></td>
                            <td><?= e($u['email']) ?></td>
                            <td><span class="badge badge-<?= $u['role'] === 'admin' ? 'complaint' : ($u['role'] === 'faculty' ? 'suggestion' : 'compliment') ?>">
                                <?= ucfirst($u['role']) ?></span></td>
                            <td><?= $u['is_active']
                                ? '<span class="badge" style="background:#f0fdf4;color:#16a34a;">Active</span>'
                                : '<span class="badge" style="background:#f1f5f9;color:#94a3b8;">Inactive</span>' ?></td>
                            <td>
                                <?php if ($u['role'] !== 'admin'): ?>
                                <a href="?toggle=<?= $u['id'] ?>"
                                   class="btn btn-outline btn-sm">
                                    <?= $u['is_active'] ? '<i class="fas fa-lock"></i>' : '<i class="fas fa-lock-open"></i>' ?>
                                </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add User Form -->
    <div class="card">
        <div class="card-header">Add New User</div>
        <div class="card-body">
            <form method="POST">
                <input type="hidden" name="action" value="add">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required minlength="8">
                </div>
                <div class="form-group">
                    <label>Role</label>
                    <select name="role" class="form-control">
                        <option value="student">Student</option>
                        <option value="faculty">Faculty</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-user-plus"></i> Create User
                </button>
            </form>
        </div>
    </div>
</div>

</main>
</div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
