<?php
/**
 * Quarters Management
 */

require_once __DIR__ . '/../app/bootstrap.php';

Auth::requireAuth();

$quarterModel = new Quarter();
$companyModel = new Company();
$auditLog = new AuditLog();
$errorMessage = '';
$successMessage = '';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $csrfToken = $_POST['csrf_token'] ?? '';
    
    if (!Auth::verifyCsrf($csrfToken)) {
        $errorMessage = 'Invalid security token.';
    } elseif ($action === 'create') {
        $companyId = (int)($_POST['company_id'] ?? 0);
        $quarter = (int)($_POST['quarter'] ?? 0);
        $year = (int)($_POST['year'] ?? date('Y'));
        
        if ($companyId && $quarter >= 1 && $quarter <= 4) {
            $quarterRecord = $quarterModel->getOrCreate($companyId, $quarter, $year);
            $auditLog->log('create', 'quarter', $quarterRecord['id'], "Created " . getQuarterLabel($quarter) . " $year");
            $successMessage = 'Quarter created successfully.';
        } else {
            $errorMessage = 'Invalid company or quarter selected.';
        }
    } elseif ($action === 'submit' && isset($_POST['quarter_id'])) {
        $quarterId = (int)$_POST['quarter_id'];
        if ($quarterModel->submit($quarterId, Auth::userId())) {
            $auditLog->log('submit', 'quarter', $quarterId, 'Submitted quarterly returns');
            $successMessage = 'Quarter submitted successfully.';
        } else {
            $errorMessage = 'Failed to submit quarter.';
        }
    }
}

// Get companies
$companies = $companyModel->getAllActive();

// Get quarters
$filters = [];
if (isset($_GET['company_id'])) {
    $filters['company_id'] = (int)$_GET['company_id'];
}
if (isset($_GET['year'])) {
    $filters['year'] = (int)$_GET['year'];
}
$quarters = $quarterModel->getWithCompany($filters);

// Get specific quarter view
$viewQuarter = null;
if (isset($_GET['view'])) {
    $viewQuarter = $quarterModel->find((int)$_GET['view']);
}

$pageTitle = $viewQuarter ? 'View Quarter' : 'Manage Quarters';
ob_start();
?>
<?php if ($viewQuarter): ?>
    <!-- View Quarter Details -->
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5>Quarter Details</h5>
            <a href="<?= baseUrl('quarters.php') ?>" class="btn btn-sm btn-secondary">Back to List</a>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <strong>Company:</strong> <?= e($viewQuarter['company_id']) ?><br>
                    <strong>Quarter:</strong> <?= getQuarterLabel($viewQuarter['quarter']) ?><br>
                    <strong>Year:</strong> <?= $viewQuarter['year'] ?><br>
                    <strong>Status:</strong> 
                    <span class="badge bg-<?= $viewQuarter['status'] === 'submitted' ? 'primary' : ($viewQuarter['status'] === 'approved' ? 'success' : 'secondary') ?>">
                        <?= ucfirst($viewQuarter['status']) ?>
                    </span>
                </div>
                <div class="col-md-6">
                    <?php if ($viewQuarter['submitted_at']): ?>
                        <strong>Submitted:</strong> <?= formatDate($viewQuarter['submitted_at']) ?><br>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="mt-4">
                <h6>Schedules</h6>
                <div class="list-group">
                    <?php
                    $config = require __DIR__ . '/../config/app.php';
                    foreach ($config['schedules'] as $key => $name):
                    ?>
                        <a href="<?= baseUrl('schedules/' . str_replace('_schedule', '', $key) . '.php?quarter_id=' . $viewQuarter['id']) ?>" 
                           class="list-group-item list-group-item-action">
                            <?= e($name) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <?php if ($viewQuarter['status'] === 'draft'): ?>
                <form method="POST" class="mt-4">
                    <?= csrfInput() ?>
                    <input type="hidden" name="action" value="submit">
                    <input type="hidden" name="quarter_id" value="<?= $viewQuarter['id'] ?>">
                    <button type="submit" class="btn btn-primary" onclick="return confirm('Submit this quarter?')">
                        Submit Quarter
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>
<?php else: ?>
    <!-- Quarters List -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Manage Quarters</h1>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createQuarterModal">
            <i class="bi bi-plus-circle"></i> Create Quarter
        </button>
    </div>
    
    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Company</label>
                    <select name="company_id" class="form-select">
                        <option value="">All Companies</option>
                        <?php foreach ($companies as $company): ?>
                            <option value="<?= $company['id'] ?>" <?= (isset($_GET['company_id']) && $_GET['company_id'] == $company['id']) ? 'selected' : '' ?>>
                                <?= e($company['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Year</label>
                    <input type="number" name="year" class="form-control" value="<?= $_GET['year'] ?? date('Y') ?>" min="2020" max="2030">
                </div>
                <div class="col-md-4">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-secondary d-block">Filter</button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Quarters Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Company</th>
                            <th>Quarter</th>
                            <th>Year</th>
                            <th>Status</th>
                            <th>Submitted</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($quarters)): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted">No quarters found.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($quarters as $q): ?>
                                <tr>
                                    <td><?= e($q['company_name']) ?></td>
                                    <td><?= getQuarterLabel($q['quarter']) ?></td>
                                    <td><?= $q['year'] ?></td>
                                    <td>
                                        <span class="badge bg-<?= $q['status'] === 'submitted' ? 'primary' : ($q['status'] === 'approved' ? 'success' : 'secondary') ?>">
                                            <?= ucfirst($q['status']) ?>
                                        </span>
                                    </td>
                                    <td><?= $q['submitted_at'] ? formatDate($q['submitted_at'], 'Y-m-d H:i') : '-' ?></td>
                                    <td>
                                        <a href="<?= baseUrl('quarters.php?view=' . $q['id']) ?>" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i> View
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Create Quarter Modal -->
    <div class="modal fade" id="createQuarterModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <?= csrfInput() ?>
                    <input type="hidden" name="action" value="create">
                    <div class="modal-header">
                        <h5 class="modal-title">Create New Quarter</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Company</label>
                            <select name="company_id" class="form-select" required>
                                <option value="">Select Company</option>
                                <?php foreach ($companies as $company): ?>
                                    <option value="<?= $company['id'] ?>"><?= e($company['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Quarter</label>
                            <select name="quarter" class="form-select" required>
                                <option value="">Select Quarter</option>
                                <option value="1">Q1 (Jan-Mar)</option>
                                <option value="2">Q2 (Apr-Jun)</option>
                                <option value="3">Q3 (Jul-Sep)</option>
                                <option value="4">Q4 (Oct-Dec)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Year</label>
                            <input type="number" name="year" class="form-control" value="<?= date('Y') ?>" min="2020" max="2030" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Create</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endif; ?>
<?php
$content = ob_get_clean();
require __DIR__ . '/../app/Views/layout.php';

