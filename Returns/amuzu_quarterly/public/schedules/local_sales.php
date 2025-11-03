<?php
/**
 * Local Sales Schedule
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

$quarter = $quarterId ? $quarterModel->find($quarterId) : null;

if ($deleteId && Auth::isAdmin()) {
    $stmt = $db->prepare("DELETE FROM local_sales_schedule WHERE id = ?");
    if ($stmt->execute([$deleteId])) {
        $auditLog->log('delete', 'local_sales_schedule', $deleteId, 'Deleted local sales entry');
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
            'product' => trim($_POST['product'] ?? ''),
            'importer_name' => trim($_POST['importer_name'] ?? ''),
            'volume_mt' => (float)($_POST['volume_mt'] ?? 0),
            'value_usd' => (float)($_POST['value_usd'] ?? 0),
            'vat_duties_paid' => (float)($_POST['vat_duties_paid'] ?? 0),
            'fcvr_number' => trim($_POST['fcvr_number'] ?? ''),
            'fcvr_date' => $_POST['fcvr_date'] ?? null,
            'created_by' => Auth::userId(),
        ];
        
        if ($editId) {
            $stmt = $db->prepare("UPDATE local_sales_schedule SET 
                product = ?, importer_name = ?, volume_mt = ?, value_usd = ?, 
                vat_duties_paid = ?, fcvr_number = ?, fcvr_date = ?, updated_at = NOW()
                WHERE id = ?");
            $stmt->execute([
                $data['product'], $data['importer_name'], $data['volume_mt'], 
                $data['value_usd'], $data['vat_duties_paid'], $data['fcvr_number'], 
                $data['fcvr_date'], $editId
            ]);
            $auditLog->log('update', 'local_sales_schedule', $editId, 'Updated local sales entry');
            $successMessage = 'Entry updated successfully.';
        } else {
            $fields = array_keys($data);
            $placeholders = array_fill(0, count($fields), '?');
            $sql = "INSERT INTO local_sales_schedule (" . implode(', ', $fields) . ") VALUES (" . implode(', ', $placeholders) . ")";
            $stmt = $db->prepare($sql);
            $stmt->execute(array_values($data));
            $recordId = $db->lastInsertId();
            $auditLog->log('create', 'local_sales_schedule', $recordId, 'Created local sales entry');
            $successMessage = 'Entry created successfully.';
        }
    }
}

$entries = [];
if ($quarter) {
    $stmt = $db->prepare("SELECT * FROM local_sales_schedule WHERE quarter_id = ? ORDER BY id DESC");
    $stmt->execute([$quarter['id']]);
    $entries = $stmt->fetchAll();
}

$editEntry = null;
if ($editId) {
    $stmt = $db->prepare("SELECT * FROM local_sales_schedule WHERE id = ?");
    $stmt->execute([$editId]);
    $editEntry = $stmt->fetch();
}

$pageTitle = 'Local Sales Schedule';
ob_start();
?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Local Sales Schedule</h1>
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
                            <label class="form-label">Product *</label>
                            <input type="text" name="product" class="form-control" 
                                   value="<?= e($editEntry['product'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Importer Name *</label>
                            <input type="text" name="importer_name" class="form-control" 
                                   value="<?= e($editEntry['importer_name'] ?? '') ?>" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Volume (M/T) *</label>
                            <input type="number" name="volume_mt" class="form-control" 
                                   step="0.001" value="<?= e($editEntry['volume_mt'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Value (USD) *</label>
                            <input type="number" name="value_usd" class="form-control" 
                                   step="0.01" value="<?= e($editEntry['value_usd'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">VAT/Duties Paid</label>
                            <input type="number" name="vat_duties_paid" class="form-control" 
                                   step="0.01" value="<?= e($editEntry['vat_duties_paid'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">FCVR Number</label>
                            <input type="text" name="fcvr_number" class="form-control" 
                                   value="<?= e($editEntry['fcvr_number'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">FCVR Date</label>
                            <input type="date" name="fcvr_date" class="form-control" 
                                   value="<?= e($editEntry['fcvr_date'] ?? '') ?>">
                        </div>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> <?= $editEntry ? 'Update' : 'Add' ?> Entry
                        </button>
                        <?php if ($editEntry): ?>
                            <a href="<?= baseUrl('schedules/local_sales.php?quarter_id=' . $quarterId) ?>" class="btn btn-secondary">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header"><h5>Local Sales Entries</h5></div>
            <div class="card-body">
                <?php if (empty($entries)): ?>
                    <p class="text-muted">No entries yet.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Importer</th>
                                    <th>Volume (M/T)</th>
                                    <th>Value (USD)</th>
                                    <th>VAT/Duties</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($entries as $entry): ?>
                                    <tr>
                                        <td><?= e($entry['product']) ?></td>
                                        <td><?= e($entry['importer_name']) ?></td>
                                        <td><?= number_format($entry['volume_mt'], 3) ?></td>
                                        <td><?= formatCurrency($entry['value_usd']) ?></td>
                                        <td><?= formatCurrency($entry['vat_duties_paid']) ?></td>
                                        <td>
                                            <a href="<?= baseUrl('schedules/local_sales.php?quarter_id=' . $quarterId . '&edit=' . $entry['id']) ?>" 
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-pencil"></i> Edit
                                            </a>
                                            <?php if (Auth::isAdmin()): ?>
                                                <a href="<?= baseUrl('schedules/local_sales.php?quarter_id=' . $quarterId . '&delete=' . $entry['id']) ?>" 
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

