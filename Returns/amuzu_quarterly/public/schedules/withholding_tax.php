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
    $stmt = $db->prepare("DELETE FROM withholding_tax_schedule WHERE id = ?");
    $stmt->execute([$deleteId]);
    header('Location: ' . baseUrl('schedules/withholding_tax.php?quarter_id=' . $quarterId));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $quarter && Auth::verifyCsrf($_POST['csrf_token'] ?? '')) {
    $grossValue = (float)($_POST['gross_value_usd'] ?? 0);
    $percentage = (float)($_POST['withholding_tax_percentage'] ?? 0);
    $taxAmount = $grossValue * ($percentage / 100);
    
    $data = [
        'quarter_id' => $quarter['id'],
        'service_company' => trim($_POST['service_company'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'gross_value_usd' => $grossValue,
        'withholding_tax_percentage' => $percentage,
        'withholding_tax_amount_usd' => $taxAmount,
        'created_by' => Auth::userId(),
    ];
    
    if ($editId) {
        $stmt = $db->prepare("UPDATE withholding_tax_schedule SET service_company = ?, description = ?, gross_value_usd = ?, withholding_tax_percentage = ?, withholding_tax_amount_usd = ?, updated_at = NOW() WHERE id = ?");
        $stmt->execute([$data['service_company'], $data['description'], $data['gross_value_usd'], $data['withholding_tax_percentage'], $data['withholding_tax_amount_usd'], $editId]);
    } else {
        $fields = array_keys($data);
        $sql = "INSERT INTO withholding_tax_schedule (" . implode(', ', $fields) . ") VALUES (" . implode(', ', array_fill(0, count($fields), '?')) . ")";
        $stmt = $db->prepare($sql);
        $stmt->execute(array_values($data));
    }
    header('Location: ' . baseUrl('schedules/withholding_tax.php?quarter_id=' . $quarterId));
    exit;
}

$entries = [];
if ($quarter) {
    $stmt = $db->prepare("SELECT * FROM withholding_tax_schedule WHERE quarter_id = ? ORDER BY id DESC");
    $stmt->execute([$quarter['id']]);
    $entries = $stmt->fetchAll();
}

$editEntry = null;
if ($editId) {
    $stmt = $db->prepare("SELECT * FROM withholding_tax_schedule WHERE id = ?");
    $stmt->execute([$editId]);
    $editEntry = $stmt->fetch();
}

$pageTitle = 'Withholding Tax Schedule';
ob_start();
?>
<div class="container-fluid">
    <h1>Withholding Tax Schedule</h1>
    <?php if (!$quarter): ?>
        <div class="alert alert-warning">Please select a quarter first. <a href="<?= baseUrl('quarters.php') ?>">Go to Quarters</a></div>
    <?php else: ?>
        <div class="card mb-4">
            <div class="card-body">
                <form method="POST"><?= csrfInput() ?>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Service Company *</label>
                            <input type="text" name="service_company" class="form-control" value="<?= e($editEntry['service_company'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Description</label>
                            <input type="text" name="description" class="form-control" value="<?= e($editEntry['description'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Gross Value (USD) *</label>
                            <input type="number" name="gross_value_usd" class="form-control" step="0.01" value="<?= e($editEntry['gross_value_usd'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Withholding Tax % *</label>
                            <input type="number" name="withholding_tax_percentage" class="form-control" step="0.01" value="<?= e($editEntry['withholding_tax_percentage'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tax Amount (USD)</label>
                            <input type="text" class="form-control" value="<?= formatCurrency((float)($editEntry['gross_value_usd'] ?? 0) * ((float)($editEntry['withholding_tax_percentage'] ?? 0) / 100)) ?>" readonly>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary"><?= $editEntry ? 'Update' : 'Add' ?> Entry</button>
                    <?php if ($editEntry): ?><a href="<?= baseUrl('schedules/withholding_tax.php?quarter_id=' . $quarterId) ?>" class="btn btn-secondary">Cancel</a><?php endif; ?>
                </form>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <?php if (empty($entries)): ?><p class="text-muted">No entries yet.</p>
                <?php else: ?>
                    <table class="table table-hover">
                        <thead><tr><th>Service Company</th><th>Description</th><th>Gross Value (USD)</th><th>Tax %</th><th>Tax Amount (USD)</th><th>Actions</th></tr></thead>
                        <tbody>
                            <?php foreach ($entries as $entry): ?>
                                <tr>
                                    <td><?= e($entry['service_company']) ?></td>
                                    <td><?= e($entry['description']) ?></td>
                                    <td><?= formatCurrency($entry['gross_value_usd']) ?></td>
                                    <td><?= number_format($entry['withholding_tax_percentage'], 2) ?>%</td>
                                    <td><?= formatCurrency($entry['withholding_tax_amount_usd']) ?></td>
                                    <td>
                                        <a href="<?= baseUrl('schedules/withholding_tax.php?quarter_id=' . $quarterId . '&edit=' . $entry['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Edit</a>
                                        <?php if (Auth::isAdmin()): ?>
                                            <a href="<?= baseUrl('schedules/withholding_tax.php?quarter_id=' . $quarterId . '&delete=' . $entry['id']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?')"><i class="bi bi-trash"></i></a>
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

