<?php
require_once __DIR__ . '/../../app/bootstrap.php';
Auth::requireAuth();

$quarterModel = new Quarter();
$quarterId = isset($_GET['quarter_id']) ? (int)$_GET['quarter_id'] : null;
$editId = isset($_GET['edit']) ? (int)$_GET['edit'] : null;
$deleteId = isset($_GET['delete']) ? (int)$_GET['delete'] : null;
$db = Database::getInstance()->getConnection();
$quarter = $quarterId ? $quarterModel->find($quarterId) : null;

if ($deleteId && Auth::isAdmin()) {
    $stmt = $db->prepare("DELETE FROM environmental_report_schedule WHERE id = ?");
    $stmt->execute([$deleteId]);
    header('Location: ' . baseUrl('schedules/environmental.php?quarter_id=' . $quarterId));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $quarter && Auth::verifyCsrf($_POST['csrf_token'] ?? '')) {
    $data = [
        'quarter_id' => $quarter['id'],
        'epa_permit_date' => $_POST['epa_permit_date'] ?? null,
        'product_activity' => trim($_POST['product_activity'] ?? ''),
        'report_type' => trim($_POST['report_type'] ?? ''),
        'status' => trim($_POST['status'] ?? ''),
        'permit_number' => trim($_POST['permit_number'] ?? ''),
        'created_by' => Auth::userId(),
    ];
    
    if ($editId) {
        $stmt = $db->prepare("UPDATE environmental_report_schedule SET epa_permit_date = ?, product_activity = ?, report_type = ?, status = ?, permit_number = ?, updated_at = NOW() WHERE id = ?");
        $stmt->execute([$data['epa_permit_date'], $data['product_activity'], $data['report_type'], $data['status'], $data['permit_number'], $editId]);
    } else {
        $fields = array_keys($data);
        $sql = "INSERT INTO environmental_report_schedule (" . implode(', ', $fields) . ") VALUES (" . implode(', ', array_fill(0, count($fields), '?')) . ")";
        $stmt = $db->prepare($sql);
        $stmt->execute(array_values($data));
    }
    header('Location: ' . baseUrl('schedules/environmental.php?quarter_id=' . $quarterId));
    exit;
}

$entries = [];
if ($quarter) {
    $stmt = $db->prepare("SELECT * FROM environmental_report_schedule WHERE quarter_id = ? ORDER BY id DESC");
    $stmt->execute([$quarter['id']]);
    $entries = $stmt->fetchAll();
}

$editEntry = null;
if ($editId) {
    $stmt = $db->prepare("SELECT * FROM environmental_report_schedule WHERE id = ?");
    $stmt->execute([$editId]);
    $editEntry = $stmt->fetch();
}

$pageTitle = 'Environmental Report Schedule';
ob_start();
?>
<div class="container-fluid">
    <h1>Environmental Report Schedule</h1>
    <?php if (!$quarter): ?>
        <div class="alert alert-warning">Please select a quarter first. <a href="<?= baseUrl('quarters.php') ?>">Go to Quarters</a></div>
    <?php else: ?>
        <div class="card mb-4">
            <div class="card-body">
                <form method="POST"><?= csrfInput() ?>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">EPA Permit Date</label>
                            <input type="date" name="epa_permit_date" class="form-control" value="<?= e($editEntry['epa_permit_date'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Product/Activity *</label>
                            <input type="text" name="product_activity" class="form-control" value="<?= e($editEntry['product_activity'] ?? '') ?>" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Report Type</label>
                            <input type="text" name="report_type" class="form-control" value="<?= e($editEntry['report_type'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <input type="text" name="status" class="form-control" value="<?= e($editEntry['status'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Permit Number</label>
                            <input type="text" name="permit_number" class="form-control" value="<?= e($editEntry['permit_number'] ?? '') ?>">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary"><?= $editEntry ? 'Update' : 'Add' ?> Entry</button>
                    <?php if ($editEntry): ?><a href="<?= baseUrl('schedules/environmental.php?quarter_id=' . $quarterId) ?>" class="btn btn-secondary">Cancel</a><?php endif; ?>
                </form>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <?php if (empty($entries)): ?><p class="text-muted">No entries yet.</p>
                <?php else: ?>
                    <table class="table table-hover">
                        <thead><tr><th>Product/Activity</th><th>EPA Permit Date</th><th>Report Type</th><th>Status</th><th>Permit Number</th><th>Actions</th></tr></thead>
                        <tbody>
                            <?php foreach ($entries as $entry): ?>
                                <tr>
                                    <td><?= e($entry['product_activity']) ?></td>
                                    <td><?= formatDate($entry['epa_permit_date']) ?></td>
                                    <td><?= e($entry['report_type']) ?></td>
                                    <td><?= e($entry['status']) ?></td>
                                    <td><?= e($entry['permit_number']) ?></td>
                                    <td>
                                        <a href="<?= baseUrl('schedules/environmental.php?quarter_id=' . $quarterId . '&edit=' . $entry['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Edit</a>
                                        <?php if (Auth::isAdmin()): ?>
                                            <a href="<?= baseUrl('schedules/environmental.php?quarter_id=' . $quarterId . '&delete=' . $entry['id']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?')"><i class="bi bi-trash"></i></a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php $content = ob_get_clean(); require __DIR__ . '/../../app/Views/layout.php'; ?>

