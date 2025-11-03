<?php
/**
 * Employment Schedule - Category-based entries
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
        $maleCount = (int)($_POST['male_count'] ?? 0);
        $femaleCount = (int)($_POST['female_count'] ?? 0);
        $nationalsCount = (int)($_POST['nationals_count'] ?? 0);
        $expatriatesCount = (int)($_POST['expatriates_count'] ?? 0);
        $totalCount = $maleCount + $femaleCount;
        
        $data = [
            'quarter_id' => $quarter['id'],
            'category' => $category,
            'male_count' => $maleCount,
            'female_count' => $femaleCount,
            'nationals_count' => $nationalsCount,
            'expatriates_count' => $expatriatesCount,
            'total_count' => $totalCount,
            'created_by' => Auth::userId(),
        ];
        
        if ($editId) {
            $stmt = $db->prepare("UPDATE employment_schedule SET 
                male_count = ?, female_count = ?, nationals_count = ?, expatriates_count = ?, 
                total_count = ?, updated_at = NOW()
                WHERE id = ?");
            $stmt->execute([
                $maleCount, $femaleCount, $nationalsCount, $expatriatesCount, $totalCount, $editId
            ]);
            $auditLog->log('update', 'employment_schedule', $editId, 'Updated employment schedule');
            $successMessage = 'Entry updated successfully.';
        } else {
            // Check if category exists
            $stmt = $db->prepare("SELECT id FROM employment_schedule WHERE quarter_id = ? AND category = ?");
            $stmt->execute([$quarter['id'], $category]);
            $existing = $stmt->fetch();
            
            if ($existing) {
                $errorMessage = 'Entry for this category already exists. Please edit it instead.';
            } else {
                $fields = array_keys($data);
                $placeholders = array_fill(0, count($fields), '?');
                $sql = "INSERT INTO employment_schedule (" . implode(', ', $fields) . ") VALUES (" . implode(', ', $placeholders) . ")";
                $stmt = $db->prepare($sql);
                $stmt->execute(array_values($data));
                $auditLog->log('create', 'employment_schedule', $db->lastInsertId(), 'Created employment schedule');
                $successMessage = 'Entry created successfully.';
            }
        }
    }
}

$entries = [];
if ($quarter) {
    $stmt = $db->prepare("SELECT * FROM employment_schedule WHERE quarter_id = ? ORDER BY category");
    $stmt->execute([$quarter['id']]);
    $entries = $stmt->fetchAll();
}

$editEntry = null;
if ($editId) {
    $stmt = $db->prepare("SELECT * FROM employment_schedule WHERE id = ?");
    $stmt->execute([$editId]);
    $editEntry = $stmt->fetch();
}

$categories = ['managerial', 'supervisory', 'technical_skilled', 'unskilled'];

$pageTitle = 'Employment Schedule';
ob_start();
?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Employment Schedule</h1>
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
                    <div class="mb-3">
                        <label class="form-label">Category *</label>
                        <select name="category" class="form-select" <?= $editEntry ? 'disabled' : 'required' ?>>
                            <?php if (!$editEntry): ?>
                                <option value="">Select Category</option>
                            <?php endif; ?>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat ?>" <?= ($editEntry && $editEntry['category'] === $cat) ? 'selected' : '' ?>>
                                    <?= ucfirst(str_replace('_', ' ', $cat)) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if ($editEntry): ?>
                            <input type="hidden" name="category" value="<?= $editEntry['category'] ?>">
                        <?php endif; ?>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <label class="form-label">Male Count</label>
                            <input type="number" name="male_count" class="form-control" 
                                   value="<?= e($editEntry['male_count'] ?? 0) ?>" min="0" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Female Count</label>
                            <input type="number" name="female_count" class="form-control" 
                                   value="<?= e($editEntry['female_count'] ?? 0) ?>" min="0" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Nationals Count</label>
                            <input type="number" name="nationals_count" class="form-control" 
                                   value="<?= e($editEntry['nationals_count'] ?? 0) ?>" min="0" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Expatriates Count</label>
                            <input type="number" name="expatriates_count" class="form-control" 
                                   value="<?= e($editEntry['expatriates_count'] ?? 0) ?>" min="0" required>
                        </div>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> <?= $editEntry ? 'Update' : 'Add' ?> Entry
                        </button>
                        <?php if ($editEntry): ?>
                            <a href="<?= baseUrl('schedules/employment.php?quarter_id=' . $quarterId) ?>" class="btn btn-secondary">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header"><h5>Employment Entries</h5></div>
            <div class="card-body">
                <?php if (empty($entries)): ?>
                    <p class="text-muted">No entries yet.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Category</th>
                                    <th>Male</th>
                                    <th>Female</th>
                                    <th>Total</th>
                                    <th>Nationals</th>
                                    <th>Expatriates</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($entries as $entry): ?>
                                    <tr>
                                        <td><?= ucfirst(str_replace('_', ' ', $entry['category'])) ?></td>
                                        <td><?= $entry['male_count'] ?></td>
                                        <td><?= $entry['female_count'] ?></td>
                                        <td><strong><?= $entry['total_count'] ?></strong></td>
                                        <td><?= $entry['nationals_count'] ?></td>
                                        <td><?= $entry['expatriates_count'] ?></td>
                                        <td>
                                            <a href="<?= baseUrl('schedules/employment.php?quarter_id=' . $quarterId . '&edit=' . $entry['id']) ?>" 
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-pencil"></i> Edit
                                            </a>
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

