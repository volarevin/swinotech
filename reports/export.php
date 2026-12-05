<?php
require __DIR__ . '/../includes/auth.php';
require_role('admin');
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/report-filters.php';

$type = $_GET['type'] ?? 'sales';
if (!is_string($type)) {
    http_response_code(400);
    exit('Unknown report type.');
}

try {
    $dateRange = report_date_range($_GET);
    $environmentMonthRange = ($type === 'environment' || $type === 'all')
        ? report_month_range($_GET['environment_month'] ?? '')
        : null;
} catch (InvalidArgumentException $exception) {
    http_response_code(400);
    header('Content-Type: text/plain; charset=utf-8');
    exit($exception->getMessage());
}

$reports = [
    'herd' => [
        'filename' => 'herd-inventory',
        'headers' => ['Tag number', 'Category', 'Weight (kg)', 'Pen', 'Status', 'Date added'],
        'query' => "SELECT tag_number, category, weight, COALESCE(pen_number, ''), status, date_added FROM pigs",
        'date_column' => 'date_added',
        'order' => ' ORDER BY category, tag_number',
    ],
    'sales' => [
        'filename' => 'sales-summary',
        'headers' => ['Sale ID', 'Buyer', 'Sale date', 'Total amount'],
        'query' => 'SELECT sale_id, buyer_name, sale_date, total_amount FROM sales',
        'date_column' => 'sale_date',
        'order' => ' ORDER BY sale_date DESC, sale_id DESC',
    ],
    'breeding' => [
        'filename' => 'breeding-performance',
        'headers' => ['Tag number', 'Mating date', 'Expected farrowing', 'Status', 'Piglets born'],
        'query' => 'SELECT p.tag_number, s.mating_date, s.expected_farrowing_date, s.status, s.piglets_born FROM sow_records s JOIN pigs p ON p.pig_id = s.pig_id',
        'date_column' => 's.mating_date',
        'order' => ' ORDER BY s.mating_date DESC, s.sow_record_id DESC',
    ],
    'environment' => [
        'filename' => 'environment-readings',
        'headers' => ['Recorded at', 'Device', 'Temperature (°C)', 'Humidity (%)'],
        'query' => 'SELECT recorded_at, device_id, temperature, humidity FROM sensor_logs',
        'date_column' => 'recorded_at',
        'order' => ' ORDER BY recorded_at ASC, log_id ASC',
    ],
];

if ($type !== 'all' && !isset($reports[$type])) {
    http_response_code(400);
    exit('Unknown report type.');
}

$fetchReport = static function (array $report) use ($pdo, $dateRange, $environmentMonthRange): array {
    $periodRange = $report['date_column'] === 'recorded_at' ? $environmentMonthRange : null;
    $filters = report_filter_sql($report['date_column'], $dateRange, $periodRange);
    $statement = $pdo->prepare($report['query'] . $filters['sql'] . $report['order']);
    $statement->execute($filters['parameters']);

    return $statement->fetchAll(PDO::FETCH_NUM);
};
$escapeCsvRow = static function (array $row): array {
    return array_map(static function ($value): string {
        $value = (string) $value;
        return preg_match('/^[=+\-@]/', $value) === 1 ? "'" . $value : $value;
    }, $row);
};

if ($type === 'all') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="swinotech-reports-' . date('Y-m-d') . '.csv"');
    header('Cache-Control: no-store, no-cache, must-revalidate');
    $output = fopen('php://output', 'w');
    if ($output === false) {
        http_response_code(500);
        exit('Unable to create the combined report export.');
    }
    foreach ($reports as $report) {
        fputcsv($output, []);
        fputcsv($output, [$report['filename']]);
        fputcsv($output, $report['headers']);
        foreach ($fetchReport($report) as $row) {
            fputcsv($output, $escapeCsvRow($row));
        }
    }
    fclose($output);
    exit;
}

$report = $reports[$type];
$rows = $fetchReport($report);
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $report['filename'] . '-' . date('Y-m-d') . '.csv"');
header('Cache-Control: no-store, no-cache, must-revalidate');
$output = fopen('php://output', 'w');
if ($output === false) {
    http_response_code(500);
    exit('Unable to create the CSV export.');
}
fputcsv($output, $report['headers']);
foreach ($rows as $row) {
    fputcsv($output, $escapeCsvRow($row));
}
fclose($output);
