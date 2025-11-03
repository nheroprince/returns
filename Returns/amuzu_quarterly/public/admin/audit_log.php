<?php
/**
 * Audit Log Viewer
 */

require_once __DIR__ . '/../../app/bootstrap.php';

Auth::requireAdmin();

$auditLogModel = new AuditLog();
$filters = [];

if (isset($_GET['user_id'])) {
    $filters['user_id'] = (int)$_GET['user_id'];
}
if (isset($_GET['action'])) {
    $filters['action'] = $_GET['action'];
}
if (isset($_GET['date_from'])) {
    $filters['date_from'] = $_GET['date_from'];
}
if (isset($_GET['date_to'])) {
    $filters['date_to'] = $_GET['date_to'];
}

$logs = $auditLogModel->getLogs($filters, 200);

$pageTitle = 'Audit Log';
ob_start();
?>
<div class="container-fluid">
    <h1>Audit Log</h1>
    
    <div class="card mb-4">
        <div class="card-header"><h5>Filters</h5></div>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Action</label>
                    <select name="action" class="form-select">
                        <option value="">All Actions</option>
                        <option value="create">Create</option>
                        <option value="update">Update</option>
                        <option value="delete">Delete</option>
                        <option value="submit">Submit</option>
                        <option value="login">Login</option>
                        <option value="logout">Logout</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Date From</label>
                    <input type="date" name="date_from" class="form-control" value="<?= $_GET['date_from'] ?? '' ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Date To</label>
                    <input type="date" name="date_to" class="form-control" value="<?= $_GET['date_to'] ?? '' ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary d-block">Filter</button>
                </div>
            </form>
        </div>
    </div>
    
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-sm">
                    <thead>
                        <tr>
                            <th>Timestamp</th>
                            <th>User</th>
                            <th>Action</th>
                            <th>Entity Type</th>
                            <th>Entity ID</th>
                            <th>Description</th>
                            <th>IP Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($logs)): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted">No log entries found.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($logs as $log): ?>
                                <tr>
                                    <td><?= formatDate($log['created_at'], 'Y-m-d H:i:s') ?></td>
                                    <td><?= e($log['username'] ?? 'System') ?></td>
                                    <td><span class="badge bg-info"><?= e($log['action']) ?></span></td>
                                    <td><?= e($log['entity_type']) ?></td>
                                    <td><?= $log['entity_id'] ?></td>
                                    <td><?= e($log['description'] ?? '') ?></td>
                                    <td><?= e($log['ip_address'] ?? '') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../../app/Views/layout.php';

