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
    $stmt = $db->prepare("DELETE FROM factories_inspectorate_schedule WHERE id = ?");
    $stmt->execute([$deleteId]);
    header('Location: ' . baseUrl('schedules/factories_inspectorate.php?quarter_id=' . $quarterId));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $quarter && Auth::verifyCsrf($_POST['csrf_token'] ?? '')) {
    $data = [
        'quarter_id' => $quarter['id'],
        'certification_date' => $_POST['certification_date'] ?? null,
        'product_activity' => trim($_POST['product_activity'] ?? ''),
        'certification_type' => trim($_POST['certification_type'] ?? ''),
        'status' => trim($_POST['status'] ?? ''),
        'certificate_number' => trim($_POST['certificate_number'] ?? ''),
        'created_by' => Auth::userId(),
    ];
    
    if ($editId) {
        $stmt = $db->prepare("UPDATE factories_inspectorate_schedule SET certification_date = ?, product_activity = ?, certification_type = ?, status = ?, certificate_number = ?, updated_at = NOW() WHERE id = ?");
        $stmt->execute([$data['certification_date'], $data['product_activity'], $data['certification_type'], $data['status'], $data['certificate_number'], $editId]);
    } else {
        $fields = array_keys($data);
        $sql = "INSERT INTO factories_inspectorate_schedule (" . implode(', ', $fields) . ") VALUES (" . implode(', ', array_fill(0, count($fields), '?')) . ")";
        $stmt = $db->prepare($sql);
        $stmt->execute(array_values($data));
    }
    header('Location: ' . baseUrl('schedules/factories_inspectorate.php?quarter_id=' . $quarterId));
    exit;
}

$entries = [];
if ($quarter) {
    $stmt = $db->prepare("SELECT * FROM factories_inspectorate_schedule WHERE quarter_id = ? ORDER BY id DESC");
    $stmt->execute([$quarter['id']]);
    $entries = $stmt->fetchAll();
}

$editEntry = null;
if ($editId) {
    $stmt = $db->prepare("SELECT * FROM factories_inspectorate_schedule WHERE id = ?");
    $stmt->execute([$editId]);
    $editEntry = $stmt->fetch();
}

$pageTitle = 'Factories Inspectorate Certification';
ob_start();
?>
<div class="container-fluid">
    <h1>Factories Inspectorate Certification</h1>
    <?php if (!$quarter): ?>
        <div class="alert alert-warning">Please select a quarter first. <a href="<?= baseUrl('quarters.php') ?>">Go to Quarters</a></div>
    <?php else: ?>
        <div class="card mb-4">
            <div class="card-body">
                <form method="POST"><?= csrfInput() ?>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Certification Date</label>
                            <input type="date" name="certification_date" class="form-control" value="<?= e($editEntry['certification_date'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Product/Activity *</label>
                            <input type="text" name="product_activity" class="form-control" value="<?= e($editEntry['product_activity'] ?? '') ?>" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Certification Type</label>
                            <input type="text" name="certification_type" class="form-control" value="<?= e($editEntry['certification_type'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <input type="text" name="status" class="form-control" value="<?= e($editEntry['status'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Certificate Number</label>
                            <input type="text" name="certificate_number" class="form-control" value="<?= e($editEntry['certificate_number'] ?? '') ?>">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary"><?= $editEntry ? 'Update' : 'Add' ?> Entry</button>
                    <?php if ($editEntry): ?><a href="<?= baseUrl('schedules/factories_inspectorate.php?quarter_id=' . $quarterId) ?>" class="btn btn-secondary">Cancel</a><?php endif; ?>
                </form>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <?php if (empty($entries)): ?><p class="text-muted">No entries yet.</p>
                <?php else: ?>
                    <table class="table table-hover">
                        <thead><tr><th>Product/Activity</th><th>Certification Date</th><th>Type</th><th>Status</th><th>Certificate No</th><th>Actions</th></tr></thead>
                        <tbody>
                            <?php foreach ($entries as $entry): ?>
                                <tr>
                                    <td><?= e($entry['product_activity']) ?></td>
                                    <td><?= formatDate($entry['certification_date']) ?></td>
                                    <td><?= e($entry['certification_type']) ?></td>
                                    <td><?= e($entry['status']) ?></td>
                                    <td><?= e($entry['certificate_number']) ?></td>
                                    <td>
                                        <a href="<?= baseUrl('schedules/factories_inspectorate.php?quarter_id=' . $quarterId . '&edit=' . $entry['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Edit</a>
                                        <?php if (Auth::isAdmin()): ?>
                                            <a href="<?= baseUrl('schedules/factories_inspectorate.php?quarter_id=' . $quarterId . '&delete=' . $entry['id']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?')"><i class="bi bi-trash"></i></a>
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

