<?php
/**
 * Capital Investment Schedule
 */

require_once __DIR__ . '/../../app/bootstrap.php';

Auth::requireAuth();

$quarterModel = new Quarter();
$quarterId = isset($_GET['quarter_id']) ? (int)$_GET['quarter_id'] : null;
$errorMessage = '';
$successMessage = '';
$auditLog = new AuditLog();

// Get quarter info
$quarter = null;
if ($quarterId) {
    $quarter = $quarterModel->find($quarterId);
}

if (!$quarter && !isset($_GET['create'])) {
    $errorMessage = 'Please select a quarter first.';
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $quarter) {
    $csrfToken = $_POST['csrf_token'] ?? '';
    $action = $_POST['action'] ?? '';
    
    if (!Auth::verifyCsrf($csrfToken)) {
        $errorMessage = 'Invalid security token.';
    } elseif ($action === 'save' || $action === 'submit') {
        $db = Database::getInstance()->getConnection();
        
        $capitalInvestedCurrent = (float)($_POST['capital_invested_current'] ?? 0);
        $capitalInvestedCumulative = (float)($_POST['capital_invested_cumulative'] ?? 0);
        $officerName = trim($_POST['officer_name'] ?? '');
        $signatureDate = $_POST['signature_date'] ?? null;
        
        // Handle file upload
        $signaturePath = null;
        if (isset($_FILES['officer_signature']) && $_FILES['officer_signature']['error'] === UPLOAD_ERR_OK) {
            $validation = validateFileUpload($_FILES['officer_signature'], ['image/jpeg', 'image/png', 'image/jpg']);
            if ($validation['success']) {
                $uploadResult = uploadFile($_FILES['officer_signature'], 'signatures');
                if ($uploadResult['success']) {
                    $signaturePath = $uploadResult['file_path'];
                }
            }
        }
        
        $data = [
            'quarter_id' => $quarter['id'],
            'company_id' => $quarter['company_id'],
            'quarter' => $quarter['quarter'],
            'year' => $quarter['year'],
            'capital_invested_current' => $capitalInvestedCurrent,
            'capital_invested_cumulative' => $capitalInvestedCumulative,
            'officer_name' => $officerName,
            'signature_date' => $signatureDate ?: null,
            'status' => $action === 'submit' ? 'submitted' : 'draft',
            'created_by' => Auth::userId(),
        ];
        
        if ($signaturePath) {
            $data['officer_signature_path'] = $signaturePath;
        }
        
        // Check if record exists
        $stmt = $db->prepare("SELECT id FROM capital_investment WHERE quarter_id = ?");
        $stmt->execute([$quarter['id']]);
        $existing = $stmt->fetch();
        
        if ($existing) {
            // Update
            $stmt = $db->prepare("UPDATE capital_investment SET 
                capital_invested_current = ?,
                capital_invested_cumulative = ?,
                officer_name = ?,
                officer_signature_path = COALESCE(?, officer_signature_path),
                signature_date = ?,
                status = ?,
                updated_at = NOW()
                WHERE id = ?");
            $stmt->execute([
                $capitalInvestedCurrent,
                $capitalInvestedCumulative,
                $officerName,
                $signaturePath,
                $signatureDate,
                $data['status'],
                $existing['id']
            ]);
            $recordId = $existing['id'];
            $auditLog->log('update', 'capital_investment', $recordId, 'Updated capital investment');
        } else {
            // Create
            $fields = array_keys($data);
            $placeholders = array_fill(0, count($fields), '?');
            $sql = "INSERT INTO capital_investment (" . implode(', ', $fields) . ") VALUES (" . implode(', ', $placeholders) . ")";
            $stmt = $db->prepare($sql);
            $stmt->execute(array_values($data));
            $recordId = $db->lastInsertId();
            $auditLog->log('create', 'capital_investment', $recordId, 'Created capital investment');
        }
        
        if ($action === 'submit') {
            $auditLog->log('submit', 'capital_investment', $recordId, 'Submitted capital investment');
        }
        
        $successMessage = $action === 'submit' ? 'Capital investment submitted successfully.' : 'Capital investment saved as draft.';
    }
}

// Get existing record
$record = null;
if ($quarter) {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT * FROM capital_investment WHERE quarter_id = ?");
    $stmt->execute([$quarter['id']]);
    $record = $stmt->fetch();
}

$pageTitle = 'Capital Investment Schedule';
ob_start();
?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Capital Investment Schedule</h1>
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
                <h5>Quarter Information</h5>
            </div>
            <div class="card-body">
                <p><strong>Quarter:</strong> <?= getQuarterLabel($quarter['quarter']) ?> <?= $quarter['year'] ?></p>
                <p><strong>Status:</strong> 
                    <span class="badge bg-<?= $quarter['status'] === 'submitted' ? 'primary' : 'secondary' ?>">
                        <?= ucfirst($quarter['status']) ?>
                    </span>
                </p>
            </div>
        </div>
        
        <form method="POST" enctype="multipart/form-data" class="card">
            <div class="card-header">
                <h5>Capital Investment Details</h5>
            </div>
            <div class="card-body">
                <?= csrfInput() ?>
                <input type="hidden" name="action" value="save" id="form-action">
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Capital Invested - Current Quarter (USD)</label>
                        <input type="number" name="capital_invested_current" class="form-control" 
                               step="0.01" min="0" value="<?= e($record['capital_invested_current'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Capital Invested - Cumulative Year Total (USD)</label>
                        <input type="number" name="capital_invested_cumulative" class="form-control" 
                               step="0.01" min="0" value="<?= e($record['capital_invested_cumulative'] ?? '') ?>" required>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Officer Name</label>
                        <input type="text" name="officer_name" class="form-control" 
                               value="<?= e($record['officer_name'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Signature Date</label>
                        <input type="date" name="signature_date" class="form-control" 
                               value="<?= e($record['signature_date'] ?? date('Y-m-d')) ?>">
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Officer Signature (Image)</label>
                    <input type="file" name="officer_signature" class="form-control" 
                           accept="image/jpeg,image/png,image/jpg">
                    <?php if ($record && $record['officer_signature_path']): ?>
                        <small class="text-muted">Current: <?= basename($record['officer_signature_path']) ?></small>
                    <?php endif; ?>
                </div>
                
                <div class="mt-4">
                    <button type="button" class="btn btn-secondary" onclick="saveDraft()">
                        <i class="bi bi-save"></i> Save Draft
                    </button>
                    <button type="button" class="btn btn-primary" onclick="submitForm()">
                        <i class="bi bi-check-circle"></i> Submit Final
                    </button>
                    <?php if ($record): ?>
                        <a href="<?= baseUrl('schedules/view_pdf.php?schedule=capital_investment&id=' . $record['id']) ?>" 
                           class="btn btn-outline-info" target="_blank">
                            <i class="bi bi-file-pdf"></i> Export PDF
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </form>
    <?php endif; ?>
</div>

<script>
function saveDraft() {
    document.getElementById('form-action').value = 'save';
    document.querySelector('form').submit();
}

function submitForm() {
    if (confirm('Are you sure you want to submit this capital investment? You will not be able to edit it after submission.')) {
        document.getElementById('form-action').value = 'submit';
        document.querySelector('form').submit();
    }
}
</script>
<?php
$content = ob_get_clean();
require __DIR__ . '/../../app/Views/layout.php';

