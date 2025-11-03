<?php
/**
 * Admin Reports
 */

require_once __DIR__ . '/../../app/bootstrap.php';

Auth::requireAdmin();

$db = Database::getInstance()->getConnection();
$quarterModel = new Quarter();
$companyModel = new Company();

$filters = [
    'year' => $_GET['year'] ?? date('Y'),
    'quarter' => $_GET['quarter'] ?? null,
    'company_id' => $_GET['company_id'] ?? null,
];

$companies = $companyModel->getAllActive();
$quarters = $quarterModel->getWithCompany($filters);

$pageTitle = 'Reports';
ob_start();
?>
<div class="container-fluid">
    <h1>Quarterly Reports</h1>
    
    <div class="card mb-4">
        <div class="card-header"><h5>Filters</h5></div>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Year</label>
                    <input type="number" name="year" class="form-control" value="<?= $filters['year'] ?>" min="2020" max="2030">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Quarter</label>
                    <select name="quarter" class="form-select">
                        <option value="">All Quarters</option>
                        <option value="1" <?= $filters['quarter'] == 1 ? 'selected' : '' ?>>Q1</option>
                        <option value="2" <?= $filters['quarter'] == 2 ? 'selected' : '' ?>>Q2</option>
                        <option value="3" <?= $filters['quarter'] == 3 ? 'selected' : '' ?>>Q3</option>
                        <option value="4" <?= $filters['quarter'] == 4 ? 'selected' : '' ?>>Q4</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Company</label>
                    <select name="company_id" class="form-select">
                        <option value="">All Companies</option>
                        <?php foreach ($companies as $company): ?>
                            <option value="<?= $company['id'] ?>" <?= $filters['company_id'] == $company['id'] ? 'selected' : '' ?>>
                                <?= e($company['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary d-block">Filter</button>
                </div>
            </form>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h5>Quarterly Summary</h5>
            <a href="<?= baseUrl('admin/export_csv.php?' . http_build_query($filters)) ?>" class="btn btn-sm btn-outline-success">
                <i class="bi bi-file-earmark-spreadsheet"></i> Export CSV
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Company</th>
                            <th>Quarter</th>
                            <th>Year</th>
                            <th>Status</th>
                            <th>Capital Invested</th>
                            <th>Total Exports (USD)</th>
                            <th>Total Local Sales (USD)</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($quarters as $q): ?>
                            <?php
                            // Get capital investment
                            $stmt = $db->prepare("SELECT capital_invested_cumulative FROM capital_investment WHERE quarter_id = ?");
                            $stmt->execute([$q['id']]);
                            $capital = $stmt->fetchColumn() ?: 0;
                            
                            // Get export total
                            $stmt = $db->prepare("SELECT SUM(value_usd) FROM export_schedule WHERE quarter_id = ?");
                            $stmt->execute([$q['id']]);
                            $exports = $stmt->fetchColumn() ?: 0;
                            
                            // Get local sales total
                            $stmt = $db->prepare("SELECT SUM(value_usd) FROM local_sales_schedule WHERE quarter_id = ?");
                            $stmt->execute([$q['id']]);
                            $localSales = $stmt->fetchColumn() ?: 0;
                            ?>
                            <tr>
                                <td><?= e($q['company_name']) ?></td>
                                <td><?= getQuarterLabel($q['quarter']) ?></td>
                                <td><?= $q['year'] ?></td>
                                <td>
                                    <span class="badge bg-<?= $q['status'] === 'submitted' ? 'primary' : ($q['status'] === 'approved' ? 'success' : 'secondary') ?>">
                                        <?= ucfirst($q['status']) ?>
                                    </span>
                                </td>
                                <td><?= formatCurrency($capital) ?></td>
                                <td><?= formatCurrency($exports) ?></td>
                                <td><?= formatCurrency($localSales) ?></td>
                                <td>
                                    <a href="<?= baseUrl('quarters.php?view=' . $q['id']) ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                    <a href="<?= baseUrl('schedules/view_pdf.php?quarter_id=' . $q['id']) ?>" 
                                       class="btn btn-sm btn-outline-info" target="_blank">
                                        <i class="bi bi-file-pdf"></i> PDF
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../../app/Views/layout.php';

