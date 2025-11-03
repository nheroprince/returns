<?php
/**
 * Admin - User Management
 */

require_once __DIR__ . '/../../app/bootstrap.php';

Auth::requireAdmin();

$userModel = new User();
$auditLog = new AuditLog();
$errorMessage = '';
$successMessage = '';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrfToken = $_POST['csrf_token'] ?? '';
    $action = $_POST['action'] ?? '';
    
    if (!Auth::verifyCsrf($csrfToken)) {
        $errorMessage = 'Invalid security token.';
    } elseif ($action === 'create') {
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $fullName = trim($_POST['full_name'] ?? '');
        $role = $_POST['role'] ?? 'data_entry';
        
        if (empty($username) || empty($email) || empty($password) || empty($fullName)) {
            $errorMessage = 'All fields are required.';
        } elseif (strlen($password) < 8) {
            $errorMessage = 'Password must be at least 8 characters.';
        } else {
            // Check if username exists
            if ($userModel->findByUsername($username)) {
                $errorMessage = 'Username already exists.';
            } elseif ($userModel->findByEmail($email)) {
                $errorMessage = 'Email already exists.';
            } else {
                $userId = $userModel->create([
                    'username' => $username,
                    'email' => $email,
                    'password_hash' => $userModel->hashPassword($password),
                    'role' => $role,
                    'full_name' => $fullName,
                    'is_active' => 1
                ]);
                $auditLog->log('create', 'user', $userId, "Created user: {$username}");
                $successMessage = 'User created successfully.';
            }
        }
    } elseif ($action === 'reset_password' && isset($_POST['user_id'])) {
        $userId = (int)$_POST['user_id'];
        $newPassword = $_POST['new_password'] ?? '';
        
        if (strlen($newPassword) < 8) {
            $errorMessage = 'Password must be at least 8 characters.';
        } else {
            $userModel->update($userId, [
                'password_hash' => $userModel->hashPassword($newPassword)
            ]);
            $auditLog->log('update', 'user', $userId, 'Password reset by admin');
            $successMessage = 'Password reset successfully.';
        }
    } elseif ($action === 'toggle_active' && isset($_POST['user_id'])) {
        $userId = (int)$_POST['user_id'];
        $user = $userModel->find($userId);
        if ($user && $user['id'] != Auth::userId()) {
            $userModel->update($userId, [
                'is_active' => $user['is_active'] ? 0 : 1
            ]);
            $auditLog->log('update', 'user', $userId, "User " . ($user['is_active'] ? 'deactivated' : 'activated'));
            $successMessage = 'User status updated.';
        }
    }
}

$users = $userModel->getAllExcept(Auth::userId());

$pageTitle = 'User Management';
ob_start();
?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>User Management</h1>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createUserModal">
            <i class="bi bi-person-plus"></i> Create User
        </button>
    </div>
    
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Username</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($users)): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted">No users found.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td><?= e($user['username']) ?></td>
                                    <td><?= e($user['full_name']) ?></td>
                                    <td><?= e($user['email']) ?></td>
                                    <td>
                                        <span class="badge bg-<?= $user['role'] === 'admin' ? 'danger' : 'primary' ?>">
                                            <?= ucfirst(str_replace('_', ' ', $user['role'])) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= $user['is_active'] ? 'success' : 'secondary' ?>">
                                            <?= $user['is_active'] ? 'Active' : 'Inactive' ?>
                                        </span>
                                    </td>
                                    <td><?= formatDate($user['created_at']) ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-warning" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#resetPasswordModal"
                                                data-user-id="<?= $user['id'] ?>"
                                                data-username="<?= e($user['username']) ?>">
                                            <i class="bi bi-key"></i> Reset Password
                                        </button>
                                        <form method="POST" class="d-inline">
                                            <?= csrfInput() ?>
                                            <input type="hidden" name="action" value="toggle_active">
                                            <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-<?= $user['is_active'] ? 'secondary' : 'success' ?>">
                                                <i class="bi bi-<?= $user['is_active'] ? 'toggle-on' : 'toggle-off' ?>"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Create User Modal -->
<div class="modal fade" id="createUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <?= csrfInput() ?>
                <input type="hidden" name="action" value="create">
                <div class="modal-header">
                    <h5 class="modal-title">Create New User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Username *</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Full Name *</label>
                        <input type="text" name="full_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password *</label>
                        <input type="password" name="password" class="form-control" required minlength="8">
                        <small class="text-muted">Minimum 8 characters</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role *</label>
                        <select name="role" class="form-select" required>
                            <option value="data_entry">Data Entry</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Reset Password Modal -->
<div class="modal fade" id="resetPasswordModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <?= csrfInput() ?>
                <input type="hidden" name="action" value="reset_password">
                <input type="hidden" name="user_id" id="reset_user_id">
                <div class="modal-header">
                    <h5 class="modal-title">Reset Password</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Reset password for: <strong id="reset_username"></strong></p>
                    <div class="mb-3">
                        <label class="form-label">New Password *</label>
                        <input type="password" name="new_password" class="form-control" required minlength="8">
                        <small class="text-muted">Minimum 8 characters</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning">Reset Password</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('resetPasswordModal').addEventListener('show.bs.modal', function (event) {
    var button = event.relatedTarget;
    var userId = button.getAttribute('data-user-id');
    var username = button.getAttribute('data-username');
    document.getElementById('reset_user_id').value = userId;
    document.getElementById('reset_username').textContent = username;
});
</script>
<?php
$content = ob_get_clean();
require __DIR__ . '/../../app/Views/layout.php';

