<?php
require_once __DIR__ . '/../../app/bootstrap.php';
Auth::requireAuth();

$quarterModel = new Quarter();
$quarterId = isset($_GET['quarter_id']) ? (int)$_GET['quarter_id'] : null;
$editId = isset($_GET['edit']) ? (int)$_GET['edit'] : null;
$db = Database::getInstance()->getConnection();
$quarter = $quarterId ? $quarterModel->find($quarterId) : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $quarter && Auth::verifyCsrf($_POST['csrf_token'] ?? '')) {
    $data = [
        'quarter_id' => $quarter['id'],
        'category' => $_POST['category'] ?? '',
        'employer_contribution_usd' => (float)($_POST['employer_contribution_usd'] ?? 0),
        'employee_contribution_usd' => (float)($_POST['employee_contribution_usd'] ?? 0),
        'total_contribution_usd' => (float)($_POST['employer_contribution_usd'] ?? 0) + (float)($_POST['employee_contribution_usd'] ?? 0),
        'created_by' => Auth::userId(),
    ];
    
    if ($editId) {
        $stmt = $db->prepare("UPDATE social_security_schedule SET employer_contribution_usd = ?, employee_contribution_usd = ?, total_contribution_usd = ?, updated_at = NOW() WHERE id = ?");
        $stmt->execute([$data['employer_contribution_usd'], $data['employee_contribution_usd'], $data['total_contribution_usd'], $editId]);
    } else {
        $fields = array_keys($data);
        $sql = "INSERT INTO social_security_schedule (" . implode(', ', $fields) . ") VALUES (" . implode(', ', array_fill(0, count($fields), '?')) . ")";
        $stmt = $db->prepare($sql);
        $stmt->execute(array_values($data));
    }
    header('Location: ' . baseUrl('schedules/social_security.php?quarter_id=' . $quarterId));
    exit;
}

$entries = [];
if ($quarter) {
    $stmt = $db->prepare("SELECT * FROM social_security_schedule WHERE quarter_id = ? ORDER BY category");
    $stmt->execute([$quarter['id']]);
    $entries = $stmt->fetchAll();
}

$editEntry = null;
if ($editId) {
    $stmt = $db->prepare("SELECT * FROM social_security_schedule WHERE id = ?");
    $stmt->execute([$editId]);
    $editEntry = $stmt->fetch();
}

$pageTitle = 'Social Security Schedule';
ob_start();
?>
<div class="container-fluid">
    <h1>Social Security Schedule</h1>
    <?php if (!$quarter): ?>
        <div class="alert alert-warning">Please select a quarter first. <a href="<?= baseUrl('quarters.php') ?>">Go to Quarters</a></div>
    <?php else: ?>
        <div class="card mb-4">
            <div class="card-body">
                <form method="POST"><?= csrfInput() ?>
                    <div class="mb-3">
                        <label class="form-label">Category *</label>
                        <select name="category" class="form-select" <?= $editEntry ? 'disabled' : 'required' ?>>
                            <?php if (!$editEntry): ?><option value="">Select Category</option><?php endif; ?>
                            <?php foreach (['managerial','supervisory','technical_skilled','unskilled'] as $cat): ?>
                                <option value="<?= $cat ?>" <?= ($editEntry && $editEntry['category'] === $cat) ? 'selected' : '' ?>>
                                    <?= ucfirst(str_replace('_', ' ', $cat)) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if ($editEntry): ?><input type="hidden" name="category" value="<?= $editEntry['category'] ?>"><?php endif; ?>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Employer Contribution (USD) *</label>
                            <input type="number" name="employer_contribution_usd" class="form-control" step="0.01" value="<?= e($editEntry['employer_contribution_usd'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Employee Contribution (USD) *</label>
                            <input type="number" name="employee_contribution_usd" class="form-control" step="0.01" value="<?= e($editEntry['employee_contribution_usd'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Total Contribution (USD)</label>
                            <input type="text" class="form-control" value="<?= formatCurrency((float)($editEntry['employer_contribution_usd'] ?? 0) + (float)($editEntry['employee_contribution_usd'] ?? 0)) ?>" readonly>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary"><?= $editEntry ? 'Update' : 'Add' ?> Entry</button>
                    <?php if ($editEntry): ?><a href="<?= baseUrl('schedules/social_security.php?quarter_id=' . $quarterId) ?>" class="btn btn-secondary">Cancel</a><?php endif; ?>
                </form>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <?php if (empty($entries)): ?><p class="text-muted">No entries yet.</p>
                <?php else: ?>
                    <table class="table table-hover">
                        <thead><tr><th>Category</th><th>Employer (USD)</th><th>Employee (USD)</th><th>Total (USD)</th><th>Actions</th></tr></thead>
                        <tbody>
                            <?php foreach ($entries as $entry): ?>
                                <tr>
                                    <td><?= ucfirst(str_replace('_', ' ', $entry['category'])) ?></td>
                                    <td><?= formatCurrency($entry['employer_contribution_usd']) ?></td>
                                    <td><?= formatCurrency($entry['employee_contribution_usd']) ?></td>
                                    <td><?= formatCurrency($entry['total_contribution_usd']) ?></td>
                                    <td><a href="<?= baseUrl('schedules/social_security.php?quarter_id=' . $quarterId . '&edit=' . $entry['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Edit</a></td>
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

