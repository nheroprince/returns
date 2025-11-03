<?php
/**
 * Export Schedule - Similar to import but simpler
 */

require_once __DIR__ . '/../../app/bootstrap.php';

Auth::requireAuth();

$quarterModel = new Quarter();
$quarterId = isset($_GET['quarter_id']) ? (int)$_GET['quarter_id'] : null;
$editId = isset($_GET['edit']) ? (int)$_GET['edit'] : null;
$deleteId = isset($_GET['delete']) ? (int)$_GET['delete'] : null;
$errorMessage = '';
$successMessage = '';
$auditLog = new AuditLog();
$db = Database::getInstance()->getConnection();

$quarter = null;
if ($quarterId) {
    $quarter = $quarterModel->find($quarterId);
}

if ($deleteId && Auth::isAdmin()) {
    $stmt = $db->prepare("DELETE FROM export_schedule WHERE id = ?");
    if ($stmt->execute([$deleteId])) {
        $auditLog->log('delete', 'export_schedule', $deleteId, 'Deleted export schedule entry');
        $successMessage = 'Entry deleted successfully.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $quarter) {
    $csrfToken = $_POST['csrf_token'] ?? '';
    if (!Auth::verifyCsrf($csrfToken)) {
        $errorMessage = 'Invalid security token.';
    } else {
        $data = [
            'quarter_id' => $quarter['id'],
            'gcnet_entry_number' => trim($_POST['gcnet_entry_number'] ?? ''),
            'product' => trim($_POST['product'] ?? ''),
            'volume_mt' => (float)($_POST['volume_mt'] ?? 0),
            'value_usd' => (float)($_POST['value_usd'] ?? 0),
            'created_by' => Auth::userId(),
        ];
        
        if ($editId) {
            $stmt = $db->prepare("UPDATE export_schedule SET 
                gcnet_entry_number = ?, product = ?, volume_mt = ?, value_usd = ?, updated_at = NOW()
                WHERE id = ?");
            $stmt->execute([$data['gcnet_entry_number'], $data['product'], $data['volume_mt'], $data['value_usd'], $editId]);
            $auditLog->log('update', 'export_schedule', $editId, 'Updated export schedule entry');
            $successMessage = 'Entry updated successfully.';
        } else {
            $fields = array_keys($data);
            $placeholders = array_fill(0, count($fields), '?');
            $sql = "INSERT INTO export_schedule (" . implode(', ', $fields) . ") VALUES (" . implode(', ', $placeholders) . ")";
            $stmt = $db->prepare($sql);
            $stmt->execute(array_values($data));
            $recordId = $db->lastInsertId();
            $auditLog->log('create', 'export_schedule', $recordId, 'Created export schedule entry');
            $successMessage = 'Entry created successfully.';
        }
    }
}

$entries = [];
if ($quarter) {
    $stmt = $db->prepare("SELECT * FROM export_schedule WHERE quarter_id = ? ORDER BY id DESC");
    $stmt->execute([$quarter['id']]);
    $entries = $stmt->fetchAll();
}

$editEntry = null;
if ($editId) {
    $stmt = $db->prepare("SELECT * FROM export_schedule WHERE id = ?");
    $stmt->execute([$editId]);
    $editEntry = $stmt->fetch();
}

$pageTitle = 'Export Schedule';
ob_start();
?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Export Schedule</h1>
        <?php if ($quarter): ?>
            <a href="<?= baseUrl('quarters.php?view=' . $quarter['id']) ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Quarter
            </a>
        <?php endif; ?>
    </div>
    
    <?php if (!$quarter): ?>
        <div class="alert alert-warning">
            Please select a quarter first. <a href="<?= baseUrl('quarters.php') ?>">Go to Quarters</a>
        </div>
    <?php else: ?>
        <div class="card mb-3">
            <div class="card-header"><h5>Quarter: <?= getQuarterLabel($quarter['quarter']) ?> <?= $quarter['year'] ?></h5></div>
        </div>
        
        <div class="card mb-4">
            <div class="card-header"><h5><?= $editEntry ? 'Edit Entry' : 'Add New Entry' ?></h5></div>
            <div class="card-body">
                <form method="POST">
                    <?= csrfInput() ?>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">GCNET Entry Number *</label>
                            <input type="text" name="gcnet_entry_number" class="form-control" 
                                   value="<?= e($editEntry['gcnet_entry_number'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Product *</label>
                            <input type="text" name="product" class="form-control" 
                                   value="<?= e($editEntry['product'] ?? '') ?>" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Volume (MT) *</label>
                            <input type="number" name="volume_mt" class="form-control" 
                                   step="0.001" value="<?= e($editEntry['volume_mt'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Value (USD) *</label>
                            <input type="number" name="value_usd" class="form-control" 
                                   step="0.01" value="<?= e($editEntry['value_usd'] ?? '') ?>" required>
                        </div>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> <?= $editEntry ? 'Update' : 'Add' ?> Entry
                        </button>
                        <?php if ($editEntry): ?>
                            <a href="<?= baseUrl('schedules/export.php?quarter_id=' . $quarterId) ?>" class="btn btn-secondary">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header"><h5>Export Entries</h5></div>
            <div class="card-body">
                <?php if (empty($entries)): ?>
                    <p class="text-muted">No entries yet.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>GCNET Entry</th>
                                    <th>Product</th>
                                    <th>Volume (MT)</th>
                                    <th>Value (USD)</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($entries as $entry): ?>
                                    <tr>
                                        <td><?= e($entry['gcnet_entry_number']) ?></td>
                                        <td><?= e($entry['product']) ?></td>
                                        <td><?= number_format($entry['volume_mt'], 3) ?></td>
                                        <td><?= formatCurrency($entry['value_usd']) ?></td>
                                        <td>
                                            <a href="<?= baseUrl('schedules/export.php?quarter_id=' . $quarterId . '&edit=' . $entry['id']) ?>" 
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-pencil"></i> Edit
                                            </a>
                                            <?php if (Auth::isAdmin()): ?>
                                                <a href="<?= baseUrl('schedules/export.php?quarter_id=' . $quarterId . '&delete=' . $entry['id']) ?>" 
                                                   class="btn btn-sm btn-outline-danger"
                                                   onclick="return confirm('Delete this entry?')">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../../app/Views/layout.php';

