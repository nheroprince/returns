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
    $stmt = $db->prepare("DELETE FROM employees_training_schedule WHERE id = ?");
    $stmt->execute([$deleteId]);
    header('Location: ' . baseUrl('schedules/training.php?quarter_id=' . $quarterId));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $quarter && Auth::verifyCsrf($_POST['csrf_token'] ?? '')) {
    $data = [
        'quarter_id' => $quarter['id'],
        'training_type' => $_POST['training_type'] ?? '',
        'number_trained' => (int)($_POST['number_trained'] ?? 0),
        'training_description' => trim($_POST['training_description'] ?? ''),
        'cost_usd' => (float)($_POST['cost_usd'] ?? 0),
        'created_by' => Auth::userId(),
    ];
    
    if ($editId) {
        $stmt = $db->prepare("UPDATE employees_training_schedule SET training_type = ?, number_trained = ?, training_description = ?, cost_usd = ?, updated_at = NOW() WHERE id = ?");
        $stmt->execute([$data['training_type'], $data['number_trained'], $data['training_description'], $data['cost_usd'], $editId]);
    } else {
        $fields = array_keys($data);
        $sql = "INSERT INTO employees_training_schedule (" . implode(', ', $fields) . ") VALUES (" . implode(', ', array_fill(0, count($fields), '?')) . ")";
        $stmt = $db->prepare($sql);
        $stmt->execute(array_values($data));
    }
    header('Location: ' . baseUrl('schedules/training.php?quarter_id=' . $quarterId));
    exit;
}

$entries = [];
if ($quarter) {
    $stmt = $db->prepare("SELECT * FROM employees_training_schedule WHERE quarter_id = ? ORDER BY id DESC");
    $stmt->execute([$quarter['id']]);
    $entries = $stmt->fetchAll();
}

$editEntry = null;
if ($editId) {
    $stmt = $db->prepare("SELECT * FROM employees_training_schedule WHERE id = ?");
    $stmt->execute([$editId]);
    $editEntry = $stmt->fetch();
}

$pageTitle = 'Employees Training Schedule';
ob_start();
?>
<div class="container-fluid">
    <h1>Employees Training Schedule</h1>
    <?php if (!$quarter): ?>
        <div class="alert alert-warning">Please select a quarter first. <a href="<?= baseUrl('quarters.php') ?>">Go to Quarters</a></div>
    <?php else: ?>
        <div class="card mb-4">
            <div class="card-body">
                <form method="POST"><?= csrfInput() ?>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Training Type *</label>
                            <select name="training_type" class="form-select" required>
                                <option value="">Select Type</option>
                                <option value="nationals" <?= ($editEntry && $editEntry['training_type'] === 'nationals') ? 'selected' : '' ?>>Nationals</option>
                                <option value="expatriates" <?= ($editEntry && $editEntry['training_type'] === 'expatriates') ? 'selected' : '' ?>>Expatriates</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Number Trained *</label>
                            <input type="number" name="number_trained" class="form-control" value="<?= e($editEntry['number_trained'] ?? '') ?>" min="0" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Training Description</label>
                        <input type="text" name="training_description" class="form-control" value="<?= e($editEntry['training_description'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Cost (USD) *</label>
                        <input type="number" name="cost_usd" class="form-control" step="0.01" value="<?= e($editEntry['cost_usd'] ?? '') ?>" required>
                    </div>
                    <button type="submit" class="btn btn-primary"><?= $editEntry ? 'Update' : 'Add' ?> Entry</button>
                    <?php if ($editEntry): ?><a href="<?= baseUrl('schedules/training.php?quarter_id=' . $quarterId) ?>" class="btn btn-secondary">Cancel</a><?php endif; ?>
                </form>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <?php if (empty($entries)): ?><p class="text-muted">No entries yet.</p>
                <?php else: ?>
                    <table class="table table-hover">
                        <thead><tr><th>Type</th><th>Number Trained</th><th>Description</th><th>Cost (USD)</th><th>Actions</th></tr></thead>
                        <tbody>
                            <?php foreach ($entries as $entry): ?>
                                <tr>
                                    <td><?= ucfirst($entry['training_type']) ?></td>
                                    <td><?= $entry['number_trained'] ?></td>
                                    <td><?= e($entry['training_description']) ?></td>
                                    <td><?= formatCurrency($entry['cost_usd']) ?></td>
                                    <td>
                                        <a href="<?= baseUrl('schedules/training.php?quarter_id=' . $quarterId . '&edit=' . $entry['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Edit</a>
                                        <?php if (Auth::isAdmin()): ?>
                                            <a href="<?= baseUrl('schedules/training.php?quarter_id=' . $quarterId . '&delete=' . $entry['id']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?')"><i class="bi bi-trash"></i></a>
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

