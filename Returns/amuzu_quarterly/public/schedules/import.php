<?php
/**
 * Import Schedule - CRUD for import entries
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

// Get quarter info
$quarter = null;
if ($quarterId) {
    $quarter = $quarterModel->find($quarterId);
}

// Handle delete
if ($deleteId && Auth::isAdmin()) {
    $stmt = $db->prepare("DELETE FROM import_schedule WHERE id = ?");
    if ($stmt->execute([$deleteId])) {
        $auditLog->log('delete', 'import_schedule', $deleteId, 'Deleted import schedule entry');
        $successMessage = 'Entry deleted successfully.';
    } else {
        $errorMessage = 'Failed to delete entry.';
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $quarter) {
    $csrfToken = $_POST['csrf_token'] ?? '';
    if (!Auth::verifyCsrf($csrfToken)) {
        $errorMessage = 'Invalid security token.';
    } else {
        $data = [
            'quarter_id' => $quarter['id'],
            'product' => trim($_POST['product'] ?? ''),
            'gfzb_form9_serial_no' => trim($_POST['gfzb_form9_serial_no'] ?? ''),
            'opening_stock_unit' => trim($_POST['opening_stock_unit'] ?? ''),
            'opening_stock_volume' => (float)($_POST['opening_stock_volume'] ?? 0),
            'opening_stock_value' => (float)($_POST['opening_stock_value'] ?? 0),
            'additional_stock_unit' => trim($_POST['additional_stock_unit'] ?? ''),
            'additional_stock_volume' => (float)($_POST['additional_stock_volume'] ?? 0),
            'additional_stock_value' => (float)($_POST['additional_stock_value'] ?? 0),
            'closing_stock_unit' => trim($_POST['closing_stock_unit'] ?? ''),
            'closing_stock_volume' => (float)($_POST['closing_stock_volume'] ?? 0),
            'closing_stock_value' => (float)($_POST['closing_stock_value'] ?? 0),
            'comments' => trim($_POST['comments'] ?? ''),
            'created_by' => Auth::userId(),
        ];
        
        if ($editId) {
            // Update
            $stmt = $db->prepare("UPDATE import_schedule SET 
                product = ?, gfzb_form9_serial_no = ?, opening_stock_unit = ?, opening_stock_volume = ?,
                opening_stock_value = ?, additional_stock_unit = ?, additional_stock_volume = ?,
                additional_stock_value = ?, closing_stock_unit = ?, closing_stock_volume = ?,
                closing_stock_value = ?, comments = ?, updated_at = NOW()
                WHERE id = ?");
            $stmt->execute([
                $data['product'], $data['gfzb_form9_serial_no'], $data['opening_stock_unit'],
                $data['opening_stock_volume'], $data['opening_stock_value'], $data['additional_stock_unit'],
                $data['additional_stock_volume'], $data['additional_stock_value'], $data['closing_stock_unit'],
                $data['closing_stock_volume'], $data['closing_stock_value'], $data['comments'], $editId
            ]);
            $auditLog->log('update', 'import_schedule', $editId, 'Updated import schedule entry');
            $successMessage = 'Entry updated successfully.';
        } else {
            // Create
            $fields = array_keys($data);
            $placeholders = array_fill(0, count($fields), '?');
            $sql = "INSERT INTO import_schedule (" . implode(', ', $fields) . ") VALUES (" . implode(', ', $placeholders) . ")";
            $stmt = $db->prepare($sql);
            $stmt->execute(array_values($data));
            $recordId = $db->lastInsertId();
            $auditLog->log('create', 'import_schedule', $recordId, 'Created import schedule entry');
            $successMessage = 'Entry created successfully.';
        }
    }
}

// Get entries for this quarter
$entries = [];
if ($quarter) {
    $stmt = $db->prepare("SELECT * FROM import_schedule WHERE quarter_id = ? ORDER BY id DESC");
    $stmt->execute([$quarter['id']]);
    $entries = $stmt->fetchAll();
}

// Get entry for editing
$editEntry = null;
if ($editId) {
    $stmt = $db->prepare("SELECT * FROM import_schedule WHERE id = ?");
    $stmt->execute([$editId]);
    $editEntry = $stmt->fetch();
}

$pageTitle = 'Import Schedule';
ob_start();
?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Import Schedule</h1>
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
            <div class="card-header">
                <h5>Quarter: <?= getQuarterLabel($quarter['quarter']) ?> <?= $quarter['year'] ?></h5>
            </div>
        </div>
        
        <!-- Add/Edit Form -->
        <div class="card mb-4">
            <div class="card-header">
                <h5><?= $editEntry ? 'Edit Entry' : 'Add New Entry' ?></h5>
            </div>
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
                            <label class="form-label">GFZB Form 9 Serial No</label>
                            <input type="text" name="gfzb_form9_serial_no" class="form-control" 
                                   value="<?= e($editEntry['gfzb_form9_serial_no'] ?? '') ?>">
                        </div>
                    </div>
                    
                    <h6 class="mt-3">Opening Stock</h6>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Unit</label>
                            <input type="text" name="opening_stock_unit" class="form-control" 
                                   value="<?= e($editEntry['opening_stock_unit'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Volume</label>
                            <input type="number" name="opening_stock_volume" class="form-control" 
                                   step="0.001" value="<?= e($editEntry['opening_stock_volume'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Value (USD)</label>
                            <input type="number" name="opening_stock_value" class="form-control" 
                                   step="0.01" value="<?= e($editEntry['opening_stock_value'] ?? '') ?>">
                        </div>
                    </div>
                    
                    <h6 class="mt-3">Additional Stock</h6>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Unit</label>
                            <input type="text" name="additional_stock_unit" class="form-control" 
                                   value="<?= e($editEntry['additional_stock_unit'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Volume</label>
                            <input type="number" name="additional_stock_volume" class="form-control" 
                                   step="0.001" value="<?= e($editEntry['additional_stock_volume'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Value (USD)</label>
                            <input type="number" name="additional_stock_value" class="form-control" 
                                   step="0.01" value="<?= e($editEntry['additional_stock_value'] ?? '') ?>">
                        </div>
                    </div>
                    
                    <h6 class="mt-3">Closing Stock</h6>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Unit</label>
                            <input type="text" name="closing_stock_unit" class="form-control" 
                                   value="<?= e($editEntry['closing_stock_unit'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Volume</label>
                            <input type="number" name="closing_stock_volume" class="form-control" 
                                   step="0.001" value="<?= e($editEntry['closing_stock_volume'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Value (USD)</label>
                            <input type="number" name="closing_stock_value" class="form-control" 
                                   step="0.01" value="<?= e($editEntry['closing_stock_value'] ?? '') ?>">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Comments</label>
                        <textarea name="comments" class="form-control" rows="3"><?= e($editEntry['comments'] ?? '') ?></textarea>
                    </div>
                    
                    <div>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> <?= $editEntry ? 'Update' : 'Add' ?> Entry
                        </button>
                        <?php if ($editEntry): ?>
                            <a href="<?= baseUrl('schedules/import.php?quarter_id=' . $quarterId) ?>" class="btn btn-secondary">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Entries List -->
        <div class="card">
            <div class="card-header">
                <h5>Import Entries</h5>
            </div>
            <div class="card-body">
                <?php if (empty($entries)): ?>
                    <p class="text-muted">No entries yet. Add one above.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>GFZB Form 9</th>
                                    <th>Opening Stock</th>
                                    <th>Additional Stock</th>
                                    <th>Closing Stock</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($entries as $entry): ?>
                                    <tr>
                                        <td><?= e($entry['product']) ?></td>
                                        <td><?= e($entry['gfzb_form9_serial_no']) ?></td>
                                        <td><?= e($entry['opening_stock_volume']) ?> <?= e($entry['opening_stock_unit']) ?></td>
                                        <td><?= e($entry['additional_stock_volume']) ?> <?= e($entry['additional_stock_unit']) ?></td>
                                        <td><?= e($entry['closing_stock_volume']) ?> <?= e($entry['closing_stock_unit']) ?></td>
                                        <td>
                                            <a href="<?= baseUrl('schedules/import.php?quarter_id=' . $quarterId . '&edit=' . $entry['id']) ?>" 
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-pencil"></i> Edit
                                            </a>
                                            <?php if (Auth::isAdmin()): ?>
                                                <a href="<?= baseUrl('schedules/import.php?quarter_id=' . $quarterId . '&delete=' . $entry['id']) ?>" 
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

