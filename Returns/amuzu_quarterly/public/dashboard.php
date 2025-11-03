<?php
/**
 * Dashboard
 */

require_once __DIR__ . '/../app/bootstrap.php';

Auth::requireAuth();

$db = Database::getInstance()->getConnection();
$quarterModel = new Quarter();
$companyModel = new Company();

// Get summary statistics
$currentYear = date('Y');

// Count submissions by status
$stmt = $db->prepare("SELECT status, COUNT(*) as count FROM quarters GROUP BY status");
$stmt->execute();
$statusCounts = [];
while ($row = $stmt->fetch()) {
    $statusCounts[$row['status']] = $row['count'];
}

// Get total capital invested this year
$stmt = $db->prepare("SELECT SUM(capital_invested_cumulative) as total FROM capital_investment ci 
                      JOIN quarters q ON ci.quarter_id = q.id WHERE q.year = ?");
$stmt->execute([$currentYear]);
$capitalTotal = $stmt->fetch()['total'] ?? 0;

// Get total exports this year
$stmt = $db->prepare("SELECT SUM(value_usd) as total FROM export_schedule es 
                      JOIN quarters q ON es.quarter_id = q.id WHERE q.year = ?");
$stmt->execute([$currentYear]);
$exportTotal = $stmt->fetch()['total'] ?? 0;

// Get total local sales this year
$stmt = $db->prepare("SELECT SUM(value_usd) as total FROM local_sales_schedule lss 
                      JOIN quarters q ON lss.quarter_id = q.id WHERE q.year = ?");
$stmt->execute([$currentYear]);
$localSalesTotal = $stmt->fetch()['total'] ?? 0;

// Get latest quarters
$latestQuarters = $quarterModel->getWithCompany(['year' => $currentYear]);
if (count($latestQuarters) > 5) {
    $latestQuarters = array_slice($latestQuarters, 0, 5);
}

// Count by schedule type
$scheduleCounts = [];
$config = require __DIR__ . '/../config/app.php';
foreach ($config['schedules'] as $scheduleKey => $scheduleName) {
    $tableName = str_replace('_schedule', '', $scheduleKey);
    $tableName = str_replace('_', '_', $tableName);
    
    // Map to actual table names
    $tableMap = [
        'capital_investment' => 'capital_investment',
        'import' => 'import_schedule',
        'export' => 'export_schedule',
        'local_sales' => 'local_sales_schedule',
        'employment' => 'employment_schedule',
        'salary_wage' => 'salary_wage_schedule',
        'income_tax' => 'income_tax_schedule',
        'social_security' => 'social_security_schedule',
        'environmental_report' => 'environmental_report_schedule',
        'factories_inspectorate' => 'factories_inspectorate_schedule',
        'employees_training' => 'employees_training_schedule',
        'withholding_tax' => 'withholding_tax_schedule',
        'vehicle_exemptions' => 'vehicle_exemptions_schedule',
    ];
    
    $actualTable = $tableMap[$scheduleKey] ?? $scheduleKey;
    
    try {
        $stmt = $db->query("SELECT COUNT(*) as count FROM {$actualTable}");
        $scheduleCounts[$scheduleKey] = $stmt->fetch()['count'];
    } catch (PDOException $e) {
        $scheduleCounts[$scheduleKey] = 0;
    }
}

$pageTitle = 'Dashboard';
ob_start();
?>
<div class="container-fluid">
    <h1 class="mb-4">Dashboard</h1>
    
    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Total Capital Invested</h5>
                    <h3><?= formatCurrency($capitalTotal) ?></h3>
                    <small>Year <?= $currentYear ?></small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">Total Exports</h5>
                    <h3><?= formatCurrency($exportTotal) ?></h3>
                    <small>Year <?= $currentYear ?></small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h5 class="card-title">Total Local Sales</h5>
                    <h3><?= formatCurrency($localSalesTotal) ?></h3>
                    <small>Year <?= $currentYear ?></small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title">Submissions Status</h5>
                    <h3><?= $statusCounts['submitted'] ?? 0 ?></h3>
                    <small>Submitted this year</small>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Stats -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Submissions by Status</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Draft</span>
                        <span class="badge bg-secondary"><?= $statusCounts['draft'] ?? 0 ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Submitted</span>
                        <span class="badge bg-primary"><?= $statusCounts['submitted'] ?? 0 ?></span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Approved</span>
                        <span class="badge bg-success"><?= $statusCounts['approved'] ?? 0 ?></span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Quick Links</h5>
                </div>
                <div class="card-body">
                    <a href="<?= baseUrl('quarters.php') ?>" class="btn btn-primary btn-sm mb-2">
                        <i class="bi bi-calendar3"></i> Manage Quarters
                    </a>
                    <br>
                    <a href="<?= baseUrl('schedules/capital_investment.php') ?>" class="btn btn-outline-primary btn-sm mb-2">
                        <i class="bi bi-bank"></i> Capital Investment
                    </a>
                    <br>
                    <?php if (Auth::isAdmin()): ?>
                    <a href="<?= baseUrl('admin/reports.php') ?>" class="btn btn-outline-success btn-sm mb-2">
                        <i class="bi bi-graph-up"></i> View Reports
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Latest Quarters -->
    <div class="card">
        <div class="card-header">
            <h5>Recent Quarters</h5>
        </div>
        <div class="card-body">
            <?php if (empty($latestQuarters)): ?>
                <p class="text-muted">No quarters found. <a href="<?= baseUrl('quarters.php') ?>">Create one</a></p>
            <?php else: ?>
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
                            <?php foreach ($latestQuarters as $quarter): ?>
                                <tr>
                                    <td><?= e($quarter['company_name']) ?></td>
                                    <td><?= getQuarterLabel($quarter['quarter']) ?></td>
                                    <td><?= $quarter['year'] ?></td>
                                    <td>
                                        <span class="badge bg-<?= $quarter['status'] === 'submitted' ? 'primary' : ($quarter['status'] === 'approved' ? 'success' : 'secondary') ?>">
                                            <?= ucfirst($quarter['status']) ?>
                                        </span>
                                    </td>
                                    <td><?= $quarter['submitted_at'] ? formatDate($quarter['submitted_at'], 'Y-m-d H:i') : '-' ?></td>
                                    <td>
                                        <a href="<?= baseUrl('quarters.php?view=' . $quarter['id']) ?>" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i> View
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
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../app/Views/layout.php';

