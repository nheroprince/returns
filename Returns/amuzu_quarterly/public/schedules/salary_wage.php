<?php
/**
 * Salary/Wage Schedule - Similar to employment but with salary amounts
 */
require_once __DIR__ . '/../../app/bootstrap.php';
Auth::requireAuth();

$quarterModel = new Quarter();
$quarterId = isset($_GET['quarter_id']) ? (int)$_GET['quarter_id'] : null;
$editId = isset($_GET['edit']) ? (int)$_GET['edit'] : null;
$errorMessage = '';
$successMessage = '';
$auditLog = new AuditLog();
$db = Database::getInstance()->getConnection();

$quarter = $quarterId ? $quarterModel->find($quarterId) : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $quarter) {
    $csrfToken = $_POST['csrf_token'] ?? '';
    if (!Auth::verifyCsrf($csrfToken)) {
        $errorMessage = 'Invalid security token.';
    } else {
        $category = $_POST['category'] ?? '';
        $totalSalary = (float)($_POST['total_salary_usd'] ?? 0);
        
        $data = ['quarter_id' => $quarter['id'], 'category' => $category, 'total_salary_usd' => $totalSalary, 'created_by' => Auth::userId()];
        
        if ($editId) {
            $stmt = $db->prepare("UPDATE salary_wage_schedule SET total_salary_usd = ?, updated_at = NOW() WHERE id = ?");
            $stmt->execute([$totalSalary, $editId]);
            $successMessage = 'Entry updated successfully.';
        } else {
            $stmt = $db->prepare("SELECT id FROM salary_wage_schedule WHERE quarter_id = ? AND category = ?");
            $stmt->execute([$quarter['id'], $category]);
            if ($stmt->fetch()) {
                $errorMessage = 'Entry for this category already exists.';
            } else {
                $fields = array_keys($data);
                $sql = "INSERT INTO salary_wage_schedule (" . implode(', ', $fields) . ") VALUES (" . implode(', ', array_fill(0, count($fields), '?')) . ")";
                $stmt = $db->prepare($sql);
                $stmt->execute(array_values($data));
                $successMessage = 'Entry created successfully.';
            }
        }
    }
}

$entries = [];
if ($quarter) {
    $stmt = $db->prepare("SELECT * FROM salary_wage_schedule WHERE quarter_id = ? ORDER BY category");
    $stmt->execute([$quarter['id']]);
    $entries = $stmt->fetchAll();
}

$editEntry = null;
if ($editId) {
    $stmt = $db->prepare("SELECT * FROM salary_wage_schedule WHERE id = ?");
    $stmt->execute([$editId]);
    $editEntry = $stmt->fetch();
}

$pageTitle = 'Salary/Wage Schedule';
ob_start();
?>
<div class="container-fluid">
    <h1>Salary/Wage Schedule</h1>
    <?php if (!$quarter): ?>
        <div class="alert alert-warning">Please select a quarter first. <a href="<?= baseUrl('quarters.php') ?>">Go to Quarters</a></div>
    <?php else: ?>
        <div class="card mb-4">
            <div class="card-header"><h5><?= $editEntry ? 'Edit Entry' : 'Add New Entry' ?></h5></div>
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
                    <div class="mb-3">
                        <label class="form-label">Total Salary (USD) *</label>
                        <input type="number" name="total_salary_usd" class="form-control" step="0.01" value="<?= e($editEntry['total_salary_usd'] ?? '') ?>" required>
                    </div>
                    <button type="submit" class="btn btn-primary"><?= $editEntry ? 'Update' : 'Add' ?> Entry</button>
                    <?php if ($editEntry): ?><a href="<?= baseUrl('schedules/salary_wage.php?quarter_id=' . $quarterId) ?>" class="btn btn-secondary">Cancel</a><?php endif; ?>
                </form>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <?php if (empty($entries)): ?><p class="text-muted">No entries yet.</p>
                <?php else: ?>
                    <table class="table table-hover">
                        <thead><tr><th>Category</th><th>Total Salary (USD)</th><th>Actions</th></tr></thead>
                        <tbody>
                            <?php foreach ($entries as $entry): ?>
                                <tr>
                                    <td><?= ucfirst(str_replace('_', ' ', $entry['category'])) ?></td>
                                    <td><?= formatCurrency($entry['total_salary_usd']) ?></td>
                                    <td><a href="<?= baseUrl('schedules/salary_wage.php?quarter_id=' . $quarterId . '&edit=' . $entry['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Edit</a></td>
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

