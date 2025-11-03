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
    $stmt = $db->prepare("DELETE FROM vehicle_exemptions_schedule WHERE id = ?");
    $stmt->execute([$deleteId]);
    header('Location: ' . baseUrl('schedules/vehicle_exemptions.php?quarter_id=' . $quarterId));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $quarter && Auth::verifyCsrf($_POST['csrf_token'] ?? '')) {
    $data = [
        'quarter_id' => $quarter['id'],
        'vehicle_make' => trim($_POST['vehicle_make'] ?? ''),
        'chassis_number' => trim($_POST['chassis_number'] ?? ''),
        'engine_number' => trim($_POST['engine_number'] ?? ''),
        'registration_number' => trim($_POST['registration_number'] ?? ''),
        'date_of_exemption' => $_POST['date_of_exemption'] ?? null,
        'gfzb_form9_no' => trim($_POST['gfzb_form9_no'] ?? ''),
        'consignor_info' => trim($_POST['consignor_info'] ?? ''),
        'purchase_date' => $_POST['purchase_date'] ?? null,
        'issuing_officer' => trim($_POST['issuing_officer'] ?? ''),
        'created_by' => Auth::userId(),
    ];
    
    if ($editId) {
        $stmt = $db->prepare("UPDATE vehicle_exemptions_schedule SET vehicle_make = ?, chassis_number = ?, engine_number = ?, registration_number = ?, date_of_exemption = ?, gfzb_form9_no = ?, consignor_info = ?, purchase_date = ?, issuing_officer = ?, updated_at = NOW() WHERE id = ?");
        $stmt->execute([$data['vehicle_make'], $data['chassis_number'], $data['engine_number'], $data['registration_number'], $data['date_of_exemption'], $data['gfzb_form9_no'], $data['consignor_info'], $data['purchase_date'], $data['issuing_officer'], $editId]);
    } else {
        $fields = array_keys($data);
        $sql = "INSERT INTO vehicle_exemptions_schedule (" . implode(', ', $fields) . ") VALUES (" . implode(', ', array_fill(0, count($fields), '?')) . ")";
        $stmt = $db->prepare($sql);
        $stmt->execute(array_values($data));
    }
    header('Location: ' . baseUrl('schedules/vehicle_exemptions.php?quarter_id=' . $quarterId));
    exit;
}

$entries = [];
if ($quarter) {
    $stmt = $db->prepare("SELECT * FROM vehicle_exemptions_schedule WHERE quarter_id = ? ORDER BY id DESC");
    $stmt->execute([$quarter['id']]);
    $entries = $stmt->fetchAll();
}

$editEntry = null;
if ($editId) {
    $stmt = $db->prepare("SELECT * FROM vehicle_exemptions_schedule WHERE id = ?");
    $stmt->execute([$editId]);
    $editEntry = $stmt->fetch();
}

$pageTitle = 'Vehicle Exemptions Schedule';
ob_start();
?>
<div class="container-fluid">
    <h1>Vehicle Exemptions Schedule</h1>
    <?php if (!$quarter): ?>
        <div class="alert alert-warning">Please select a quarter first. <a href="<?= baseUrl('quarters.php') ?>">Go to Quarters</a></div>
    <?php else: ?>
        <div class="card mb-4">
            <div class="card-body">
                <form method="POST"><?= csrfInput() ?>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Vehicle Make *</label>
                            <input type="text" name="vehicle_make" class="form-control" value="<?= e($editEntry['vehicle_make'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Chassis Number *</label>
                            <input type="text" name="chassis_number" class="form-control" value="<?= e($editEntry['chassis_number'] ?? '') ?>" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Engine Number</label>
                            <input type="text" name="engine_number" class="form-control" value="<?= e($editEntry['engine_number'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Registration Number</label>
                            <input type="text" name="registration_number" class="form-control" value="<?= e($editEntry['registration_number'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Date of Exemption</label>
                            <input type="date" name="date_of_exemption" class="form-control" value="<?= e($editEntry['date_of_exemption'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">GFZB Form 9 No</label>
                            <input type="text" name="gfzb_form9_no" class="form-control" value="<?= e($editEntry['gfzb_form9_no'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Purchase Date</label>
                            <input type="date" name="purchase_date" class="form-control" value="<?= e($editEntry['purchase_date'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Consignor Info</label>
                            <input type="text" name="consignor_info" class="form-control" value="<?= e($editEntry['consignor_info'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Issuing Officer</label>
                            <input type="text" name="issuing_officer" class="form-control" value="<?= e($editEntry['issuing_officer'] ?? '') ?>">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary"><?= $editEntry ? 'Update' : 'Add' ?> Entry</button>
                    <?php if ($editEntry): ?><a href="<?= baseUrl('schedules/vehicle_exemptions.php?quarter_id=' . $quarterId) ?>" class="btn btn-secondary">Cancel</a><?php endif; ?>
                </form>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <?php if (empty($entries)): ?><p class="text-muted">No entries yet.</p>
                <?php else: ?>
                    <table class="table table-hover">
                        <thead><tr><th>Vehicle Make</th><th>Chassis No</th><th>Registration No</th><th>Date of Exemption</th><th>GFZB Form 9</th><th>Actions</th></tr></thead>
                        <tbody>
                            <?php foreach ($entries as $entry): ?>
                                <tr>
                                    <td><?= e($entry['vehicle_make']) ?></td>
                                    <td><?= e($entry['chassis_number']) ?></td>
                                    <td><?= e($entry['registration_number']) ?></td>
                                    <td><?= formatDate($entry['date_of_exemption']) ?></td>
                                    <td><?= e($entry['gfzb_form9_no']) ?></td>
                                    <td>
                                        <a href="<?= baseUrl('schedules/vehicle_exemptions.php?quarter_id=' . $quarterId . '&edit=' . $entry['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Edit</a>
                                        <?php if (Auth::isAdmin()): ?>
                                            <a href="<?= baseUrl('schedules/vehicle_exemptions.php?quarter_id=' . $quarterId . '&delete=' . $entry['id']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?')"><i class="bi bi-trash"></i></a>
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

