<?php
/**
 * PDF Export - Simple HTML to PDF (requires Dompdf or similar library)
 * For now, outputs printable HTML that can be saved as PDF using browser print
 */

require_once __DIR__ . '/../../app/bootstrap.php';

Auth::requireAuth();

$quarterId = isset($_GET['quarter_id']) ? (int)$_GET['quarter_id'] : null;
$schedule = $_GET['schedule'] ?? null;
$scheduleId = isset($_GET['id']) ? (int)$_GET['id'] : null;

if (!$quarterId) {
    die('Quarter ID required');
}

$quarterModel = new Quarter();
$quarter = $quarterModel->find($quarterId);

if (!$quarter) {
    die('Quarter not found');
}

$companyModel = new Company();
$company = $companyModel->find($quarter['company_id']);

$db = Database::getInstance()->getConnection();

// Get all schedule data for this quarter
$data = [
    'quarter' => $quarter,
    'company' => $company,
    'capital_investment' => null,
    'imports' => [],
    'exports' => [],
    'local_sales' => [],
    'employment' => [],
    'salary_wage' => [],
    'income_tax' => [],
    'social_security' => [],
    'environmental' => [],
    'factories_inspectorate' => [],
    'training' => [],
    'withholding_tax' => [],
    'vehicle_exemptions' => [],
];

// Fetch data
$stmt = $db->prepare("SELECT * FROM capital_investment WHERE quarter_id = ?");
$stmt->execute([$quarterId]);
$data['capital_investment'] = $stmt->fetch();

$stmt = $db->prepare("SELECT * FROM import_schedule WHERE quarter_id = ?");
$stmt->execute([$quarterId]);
$data['imports'] = $stmt->fetchAll();

$stmt = $db->prepare("SELECT * FROM export_schedule WHERE quarter_id = ?");
$stmt->execute([$quarterId]);
$data['exports'] = $stmt->fetchAll();

$stmt = $db->prepare("SELECT * FROM local_sales_schedule WHERE quarter_id = ?");
$stmt->execute([$quarterId]);
$data['local_sales'] = $stmt->fetchAll();

$stmt = $db->prepare("SELECT * FROM employment_schedule WHERE quarter_id = ? ORDER BY category");
$stmt->execute([$quarterId]);
$data['employment'] = $stmt->fetchAll();

$stmt = $db->prepare("SELECT * FROM salary_wage_schedule WHERE quarter_id = ? ORDER BY category");
$stmt->execute([$quarterId]);
$data['salary_wage'] = $stmt->fetchAll();

// Add more schedules as needed...

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quarterly Returns - <?= getQuarterLabel($quarter['quarter']) ?> <?= $quarter['year'] ?></title>
    <style>
        @media print {
            .no-print { display: none; }
            @page { margin: 1cm; }
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .company-info {
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table th, table td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        table th {
            background-color: #f0f0f0;
            font-weight: bold;
        }
        .signature-section {
            margin-top: 40px;
            border-top: 1px solid #000;
            padding-top: 20px;
        }
        .btn {
            padding: 10px 20px;
            background: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()" class="btn">Print / Save as PDF</button>
        <a href="<?= baseUrl('quarters.php?view=' . $quarterId) ?>" class="btn">Back</a>
    </div>
    
    <div class="header">
        <h1>QUARTERLY RETURNS</h1>
        <h2><?= e($company['name']) ?></h2>
        <p>Quarter: <?= getQuarterLabel($quarter['quarter']) ?> <?= $quarter['year'] ?></p>
        <p>Licence No: <?= e($company['licence_no'] ?? '') ?></p>
    </div>
    
    <?php if ($data['capital_investment']): ?>
        <h3>Capital Investment</h3>
        <table>
            <tr>
                <th>Current Quarter Investment (USD)</th>
                <td><?= formatCurrency($data['capital_investment']['capital_invested_current']) ?></td>
            </tr>
            <tr>
                <th>Cumulative Year Total (USD)</th>
                <td><?= formatCurrency($data['capital_investment']['capital_invested_cumulative']) ?></td>
            </tr>
            <tr>
                <th>Officer Name</th>
                <td><?= e($data['capital_investment']['officer_name']) ?></td>
            </tr>
            <tr>
                <th>Signature Date</th>
                <td><?= formatDate($data['capital_investment']['signature_date']) ?></td>
            </tr>
        </table>
    <?php endif; ?>
    
    <?php if (!empty($data['imports'])): ?>
        <h3>Import Schedule</h3>
        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>GFZB Form 9</th>
                    <th>Opening Stock</th>
                    <th>Additional Stock</th>
                    <th>Closing Stock</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data['imports'] as $import): ?>
                    <tr>
                        <td><?= e($import['product']) ?></td>
                        <td><?= e($import['gfzb_form9_serial_no']) ?></td>
                        <td><?= number_format($import['opening_stock_volume'], 3) ?> <?= e($import['opening_stock_unit']) ?></td>
                        <td><?= number_format($import['additional_stock_volume'], 3) ?> <?= e($import['additional_stock_unit']) ?></td>
                        <td><?= number_format($import['closing_stock_volume'], 3) ?> <?= e($import['closing_stock_unit']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
    
    <?php if (!empty($data['exports'])): ?>
        <h3>Export Schedule</h3>
        <table>
            <thead>
                <tr>
                    <th>GCNET Entry</th>
                    <th>Product</th>
                    <th>Volume (MT)</th>
                    <th>Value (USD)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data['exports'] as $export): ?>
                    <tr>
                        <td><?= e($export['gcnet_entry_number']) ?></td>
                        <td><?= e($export['product']) ?></td>
                        <td><?= number_format($export['volume_mt'], 3) ?></td>
                        <td><?= formatCurrency($export['value_usd']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
    
    <?php if (!empty($data['local_sales'])): ?>
        <h3>Local Sales Schedule</h3>
        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Importer</th>
                    <th>Volume (M/T)</th>
                    <th>Value (USD)</th>
                    <th>VAT/Duties</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data['local_sales'] as $sale): ?>
                    <tr>
                        <td><?= e($sale['product']) ?></td>
                        <td><?= e($sale['importer_name']) ?></td>
                        <td><?= number_format($sale['volume_mt'], 3) ?></td>
                        <td><?= formatCurrency($sale['value_usd']) ?></td>
                        <td><?= formatCurrency($sale['vat_duties_paid']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
    
    <?php if (!empty($data['employment'])): ?>
        <h3>Employment Schedule</h3>
        <table>
            <thead>
                <tr>
                    <th>Category</th>
                    <th>Male</th>
                    <th>Female</th>
                    <th>Total</th>
                    <th>Nationals</th>
                    <th>Expatriates</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data['employment'] as $emp): ?>
                    <tr>
                        <td><?= ucfirst(str_replace('_', ' ', $emp['category'])) ?></td>
                        <td><?= $emp['male_count'] ?></td>
                        <td><?= $emp['female_count'] ?></td>
                        <td><?= $emp['total_count'] ?></td>
                        <td><?= $emp['nationals_count'] ?></td>
                        <td><?= $emp['expatriates_count'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
    
    <div class="signature-section">
        <p><strong>Signature:</strong> _________________________________</p>
        <p><strong>Date:</strong> <?= date('Y-m-d') ?></p>
    </div>
    
    <script>
        // Auto-trigger print dialog (optional)
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>

