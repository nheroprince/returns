<?php
/**
 * Export Reports to CSV
 */

require_once __DIR__ . '/../../app/bootstrap.php';

Auth::requireAdmin();

$db = Database::getInstance()->getConnection();
$filters = [
    'year' => $_GET['year'] ?? date('Y'),
    'quarter' => $_GET['quarter'] ?? null,
    'company_id' => $_GET['company_id'] ?? null,
];

$where = ['q.year = ?'];
$params = [$filters['year']];

if ($filters['quarter']) {
    $where[] = 'q.quarter = ?';
    $params[] = $filters['quarter'];
}

if ($filters['company_id']) {
    $where[] = 'q.company_id = ?';
    $params[] = $filters['company_id'];
}

$sql = "SELECT q.*, c.name as company_name,
        (SELECT capital_invested_cumulative FROM capital_investment WHERE quarter_id = q.id LIMIT 1) as capital_invested,
        (SELECT SUM(value_usd) FROM export_schedule WHERE quarter_id = q.id) as total_exports,
        (SELECT SUM(value_usd) FROM local_sales_schedule WHERE quarter_id = q.id) as total_local_sales
        FROM quarters q
        JOIN companies c ON q.company_id = c.id
        WHERE " . implode(' AND ', $where) . "
        ORDER BY q.year DESC, q.quarter DESC";

$stmt = $db->prepare($sql);
$stmt->execute($params);
$results = $stmt->fetchAll();

$filename = 'quarterly_report_' . date('Y-m-d') . '.csv';

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$output = fopen('php://output', 'w');

// Headers
fputcsv($output, ['Company', 'Quarter', 'Year', 'Status', 'Capital Invested (USD)', 'Total Exports (USD)', 'Total Local Sales (USD)', 'Submitted Date']);

// Data
foreach ($results as $row) {
    fputcsv($output, [
        $row['company_name'],
        getQuarterLabel($row['quarter']),
        $row['year'],
        $row['status'],
        $row['capital_invested'] ?? 0,
        $row['total_exports'] ?? 0,
        $row['total_local_sales'] ?? 0,
        $row['submitted_at'] ?? ''
    ]);
}

fclose($output);
exit;

