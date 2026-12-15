<?php
require __DIR__ . '/../includes/auth.php';
require_role('admin');
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/report-filters.php';
require_once __DIR__ . '/../includes/pens.php';

$pageTitle = 'Reports';
$today = new DateTimeImmutable('today');
$currentYear = $today->format('Y');
$currentMonth = $today->format('m');
$loadSalesPeriod = static function (PDO $pdo, array $periodRange, string $period, bool $includeReceipts = false, ?array $dateRange = null): array {
    $bucketExpression = $dateRange !== null
        ? 'DATE(sale_date)'
        : ($period === 'yearly'
        ? "DATE_FORMAT(sale_date, '%Y-%m')"
        : 'DATE(sale_date)');
    $filter = report_filter_sql(
        'sale_date',
        $dateRange ?? ['from' => null, 'to' => null],
        $dateRange === null ? $periodRange : null
    );
    $statement = $pdo->prepare(
        'SELECT ' . $bucketExpression . ' AS period_bucket,
                COUNT(*) AS sales_count,
                COALESCE(SUM(total_amount), 0) AS revenue
         FROM sales' . $filter['sql'] . '
         GROUP BY period_bucket
         ORDER BY period_bucket ASC'
    );
    $statement->execute($filter['parameters']);
    $salesByDate = [];
    foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $salesByDate[$row['period_bucket']] = [
            'sales_count' => (int) $row['sales_count'],
            'revenue' => (float) $row['revenue'],
        ];
    }

    $receiptsByPeriod = [];
    if ($includeReceipts) {
        $receiptStatement = $pdo->prepare(
            'SELECT ' . $bucketExpression . ' AS period_bucket, sale_id, buyer_name
             FROM sales' . $filter['sql'] . '
             ORDER BY sale_date ASC, sale_id ASC'
        );
        $receiptStatement->execute($filter['parameters']);
        foreach ($receiptStatement->fetchAll(PDO::FETCH_ASSOC) as $receipt) {
            $receiptsByPeriod[$receipt['period_bucket']][] = [
                'sale_id' => (int) $receipt['sale_id'],
                'reference' => sale_reference((int) $receipt['sale_id']),
                'buyer_name' => $receipt['buyer_name'],
                'url' => BASE_URL . '/sales/view.php?id=' . (int) $receipt['sale_id'],
            ];
        }
    }

    if ($dateRange !== null) {
        $buckets = [];
        $totalRevenue = 0.0;
        $totalTransactions = 0;
        foreach ($salesByDate as $dateValue => $sale) {
            $date = DateTimeImmutable::createFromFormat('!Y-m-d', $dateValue);
            $bucket = [
                'date' => $dateValue,
                'label' => $date->format('M j, Y'),
                'sales_count' => $sale['sales_count'],
                'revenue' => $sale['revenue'],
            ];
            if ($includeReceipts) {
                $bucket['receipts'] = $receiptsByPeriod[$dateValue] ?? [];
            }
            $buckets[] = $bucket;
            $totalRevenue += $sale['revenue'];
            $totalTransactions += $sale['sales_count'];
        }

        $formatRangeDate = static function (?string $value): ?string {
            return $value === null
                ? null
                : DateTimeImmutable::createFromFormat('!Y-m-d', $value)->format('M j, Y');
        };
        $fromLabel = $formatRangeDate($dateRange['from']);
        $toLabel = $formatRangeDate($dateRange['to']);
        $periodLabel = $fromLabel === null && $toLabel === null
            ? 'All dates'
            : ($fromLabel === null
                ? 'Through ' . $toLabel
                : ($toLabel === null ? 'From ' . $fromLabel : $fromLabel . ' – ' . $toLabel));

        return [
            'period' => 'custom',
            'period_label' => $periodLabel,
            'interval_label' => 'Daily totals',
            'buckets' => $buckets,
            'labels' => array_column($buckets, 'label'),
            'revenues' => array_column($buckets, 'revenue'),
            'total_revenue' => $totalRevenue,
            'transactions' => $totalTransactions,
            'average_sale' => $totalTransactions > 0 ? $totalRevenue / $totalTransactions : 0.0,
        ];
    }

    $periodStart = DateTimeImmutable::createFromFormat('!Y-m-d', $periodRange['from']);
    $buckets = [];
    $totalRevenue = 0.0;
    $totalTransactions = 0;
    $bucketCount = $period === 'yearly' ? 12 : (int) $periodStart->format('t');
    for ($bucketIndex = 0; $bucketIndex < $bucketCount; $bucketIndex++) {
        $date = $period === 'yearly'
            ? $periodStart->modify('+' . $bucketIndex . ' months')
            : $periodStart->modify('+' . $bucketIndex . ' days');
        $key = $period === 'yearly' ? $date->format('Y-m') : $date->format('Y-m-d');
        $sale = $salesByDate[$key] ?? ['sales_count' => 0, 'revenue' => 0.0];
        $bucket = [
            'date' => $key,
            'label' => $period === 'yearly'             ? $date->format('F') : $date->format('M j'),
            'sales_count' => $sale['sales_count'],
            'revenue' => $sale['revenue'],
        ];
        if ($includeReceipts) {
            $bucket['receipts'] = $receiptsByPeriod[$key] ?? [];
        }
        $buckets[] = $bucket;
        $totalRevenue += $sale['revenue'];
        $totalTransactions += $sale['sales_count'];
    }

    return [
        'period' => $period,
        'period_label' => $period === 'yearly' ? $periodStart->format('Y') : $periodStart->format('F Y'),
        'interval_label' => $period === 'yearly' ? 'Monthly totals' : 'Daily totals',
        'buckets' => $buckets,
        'labels' => array_column($buckets, 'label'),
        'revenues' => array_column($buckets, 'revenue'),
        'total_revenue' => $totalRevenue,
        'transactions' => $totalTransactions,
        'average_sale' => $totalTransactions > 0 ? $totalRevenue / $totalTransactions : 0.0,
    ];
};
$loadEnvironmentPeriod = static function (PDO $pdo, array $periodRange, string $period): array {
    $bucketExpression = $period === 'yearly'
        ? "DATE_FORMAT(recorded_at, '%Y-%m')"
        : 'DATE(recorded_at)';
    $filter = report_filter_sql('recorded_at', ['from' => null, 'to' => null], $periodRange);
    $statement = $pdo->prepare(
        'SELECT ' . $bucketExpression . ' AS period_bucket,
                ROUND(AVG(temperature), 1) AS temperature,
                ROUND(AVG(humidity), 1) AS humidity,
                COUNT(*) AS reading_count
         FROM sensor_logs' . $filter['sql'] . '
         GROUP BY period_bucket
         ORDER BY period_bucket ASC'
    );
    $statement->execute($filter['parameters']);
    $readingsByDate = [];
    foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $readingsByDate[$row['period_bucket']] = $row;
    }

    $periodStart = DateTimeImmutable::createFromFormat('!Y-m-d', $periodRange['from']);
    $buckets = [];
    $readingCount = 0;
    $bucketCount = $period === 'yearly' ? 12 : (int) $periodStart->format('t');
    for ($bucketIndex = 0; $bucketIndex < $bucketCount; $bucketIndex++) {
        $date = $period === 'yearly'
            ? $periodStart->modify('+' . $bucketIndex . ' months')
            : $periodStart->modify('+' . $bucketIndex . ' days');
        $key = $period === 'yearly' ? $date->format('Y-m') : $date->format('Y-m-d');
        $reading = $readingsByDate[$key] ?? null;
        $buckets[] = [
            'date' => $key,
            'label' => $period === 'yearly'             ? $date->format('F') : $date->format('M j'),
            'temperature' => $reading === null ? null : (float) $reading['temperature'],
            'humidity' => $reading === null ? null : (float) $reading['humidity'],
            'reading_count' => $reading === null ? 0 : (int) $reading['reading_count'],
        ];
        $readingCount += $reading === null ? 0 : (int) $reading['reading_count'];
    }

    return [
        'period' => $period,
        'period_label' => $period === 'yearly' ? $periodStart->format('Y') : $periodStart->format('F Y'),
        'interval_label' => $period === 'yearly' ? 'Monthly averages' : 'Daily averages',
        'labels' => array_column($buckets, 'label'),
        'temperatures' => array_column($buckets, 'temperature'),
        'humidities' => array_column($buckets, 'humidity'),
        'reading_count' => $readingCount,
        'buckets' => $buckets,
    ];
};

$resolveReportPeriod = static function (
    mixed $periodValue,
    mixed $yearValue,
    mixed $monthValue,
    string $reportName
) use ($currentYear, $currentMonth): array {
    $error = null;
    $period = is_string($periodValue) && in_array($periodValue, ['monthly', 'yearly'], true)
        ? $periodValue
        : 'monthly';
    if ($period !== $periodValue) {
        $error = 'Choose a valid period for the ' . $reportName . '.';
    }

    if ($yearValue === null && is_string($monthValue)
        && preg_match('/^(\d{4})-(0[1-9]|1[0-2])$/D', $monthValue, $legacyMonth) === 1) {
        $yearValue = $legacyMonth[1];
        $monthValue = $legacyMonth[2];
    }

    try {
        $yearRange = report_year_range($yearValue ?? $currentYear);
        if ($yearRange === null) {
            throw new InvalidArgumentException('Choose a valid year.');
        }
    } catch (InvalidArgumentException $exception) {
        $yearRange = report_year_range($currentYear);
        $error ??= 'Choose a valid year for the ' . $reportName . '.';
    }
    $year = $yearRange['year'];

    $defaultMonth = $year === $currentYear ? $currentMonth : '01';
    $month = $defaultMonth;
    if ($monthValue !== null) {
        if (is_scalar($monthValue) && preg_match('/^(0?[1-9]|1[0-2])$/D', (string) $monthValue) === 1) {
            $month = str_pad((string) $monthValue, 2, '0', STR_PAD_LEFT);
        } elseif ($period === 'monthly') {
            $error ??= 'Choose a valid month for the ' . $reportName . '.';
        }
    }

    $periodRange = $period === 'yearly'
        ? $yearRange
        : report_month_range($year . '-' . $month);
    return [$period, $periodRange, $year, $month, $error];
};

if (isset($_GET['trend_data'])) {
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    $trendType = $_GET['trend_data'];
    if (!is_string($trendType) || !in_array($trendType, ['sales', 'environment', 'sales-detail'], true)) {
        http_response_code(400);
        echo json_encode(['error' => 'Choose a valid report trend.']);
        exit;
    }
    if ($trendType === 'sales-detail') {
        try {
            $requestedRange = report_date_range([
                'from' => $_GET['from'] ?? '',
                'to' => $_GET['to'] ?? '',
            ]);
        } catch (InvalidArgumentException $exception) {
            http_response_code(422);
            echo json_encode(['error' => $exception->getMessage()]);
            exit;
        }
        $trendData = $loadSalesPeriod($pdo, [], 'custom', true, $requestedRange);
        echo json_encode($trendData, JSON_THROW_ON_ERROR | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
        exit;
    }
    $requestedPeriodValue = $_GET['period'] ?? null;
    $requestedYearValue = $_GET['year'] ?? null;
    $requestedMonthValue = $_GET['month'] ?? null;
    if (!is_string($requestedPeriodValue) || !in_array($requestedPeriodValue, ['monthly', 'yearly'], true)
        || $requestedYearValue === null
        || $requestedPeriodValue === 'monthly' && $requestedMonthValue === null) {
        http_response_code(422);
        echo json_encode(['error' => 'Choose a valid report period, year, and month.']);
        exit;
    }
    try {
        [$requestedPeriod, $requestedRange, , , $periodError] = $resolveReportPeriod(
            $requestedPeriodValue,
            $requestedYearValue,
            $requestedMonthValue,
            'report'
        );
        if ($periodError !== null) {
            throw new InvalidArgumentException($periodError);
        }
    } catch (InvalidArgumentException $exception) {
        http_response_code(422);
        echo json_encode(['error' => $exception->getMessage()]);
        exit;
    }
    $trendData = $trendType === 'environment'
        ? $loadEnvironmentPeriod($pdo, $requestedRange, $requestedPeriod)
        : $loadSalesPeriod($pdo, $requestedRange, $requestedPeriod, $trendType === 'sales-detail');
    echo json_encode($trendData, JSON_THROW_ON_ERROR | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
    exit;
}

$resolveReportFilter = static function (string $periodParam, string $yearParam, string $monthParam, string $reportName) use ($resolveReportPeriod): array {
    return $resolveReportPeriod(
        $_GET[$periodParam] ?? 'monthly',
        $_GET[$yearParam] ?? null,
        $_GET[$monthParam] ?? null,
        $reportName
    );
};
[$salesTrendPeriod, $salesTrendRange, $salesTrendYear, $salesTrendMonth, $salesTrendError] = $resolveReportFilter(
    'sales_period',
    'sales_year',
    'sales_month',
    'revenue trend'
);
[$environmentPeriod, $environmentRange, $environmentYear, $environmentMonth, $environmentError] = $resolveReportFilter(
    'environment_period',
    'environment_year',
    'environment_month',
    'barn environment trend'
);
[$salesDetailPeriod, $salesDetailRange, $salesDetailYear, $salesDetailMonth, $salesDetailError] = $resolveReportFilter(
    'sales_detail_period',
    'sales_detail_year',
    'sales_detail_month',
    'monthly sales detail'
);
$hasSalesDetailDates = array_key_exists('sales_detail_from', $_GET)
    || array_key_exists('sales_detail_to', $_GET);
$defaultSalesDetailFrom = $salesDetailRange['from'];
$defaultSalesDetailTo = DateTimeImmutable::createFromFormat('!Y-m-d', $salesDetailRange['to_exclusive'])
    ->modify('-1 day')
    ->format('Y-m-d');
try {
    $salesDetailDateRange = report_date_range([
        'from' => $hasSalesDetailDates ? ($_GET['sales_detail_from'] ?? '') : $defaultSalesDetailFrom,
        'to' => $hasSalesDetailDates ? ($_GET['sales_detail_to'] ?? '') : $defaultSalesDetailTo,
    ]);
} catch (InvalidArgumentException $exception) {
    $salesDetailDateRange = ['from' => $defaultSalesDetailFrom, 'to' => $defaultSalesDetailTo];
    $salesDetailError = $exception->getMessage();
}
$salesDetailExportRange = [
    'from' => $salesDetailDateRange['from'],
    'to_exclusive' => $salesDetailDateRange['to'] === null
        ? null
        : DateTimeImmutable::createFromFormat('!Y-m-d', $salesDetailDateRange['to'])->modify('+1 day')->format('Y-m-d'),
];
$salesTrendData = $loadSalesPeriod($pdo, $salesTrendRange, $salesTrendPeriod);
$environmentData = $loadEnvironmentPeriod($pdo, $environmentRange, $environmentPeriod);
$salesDetailData = $loadSalesPeriod($pdo, [], 'custom', true, $salesDetailDateRange);

$monthOptions = [];
for ($monthIndex = 1; $monthIndex <= 12; $monthIndex++) {
    $monthValue = str_pad((string) $monthIndex, 2, '0', STR_PAD_LEFT);
    $monthOptions[$monthValue] = DateTimeImmutable::createFromFormat('!m', $monthValue)->format('M');
}
$salesYearOptions = [$currentYear => $currentYear];
$environmentYearOptions = [$currentYear => $currentYear];
$salesYears = $pdo->query('SELECT DISTINCT YEAR(sale_date) AS report_year FROM sales ORDER BY report_year DESC')->fetchAll(PDO::FETCH_COLUMN);
$environmentYears = $pdo->query('SELECT DISTINCT YEAR(recorded_at) AS report_year FROM sensor_logs ORDER BY report_year DESC')->fetchAll(PDO::FETCH_COLUMN);
foreach ($salesYears as $recordedYear) {
    if (is_numeric($recordedYear) && (int) $recordedYear > 0) {
        $yearValue = sprintf('%04d', (int) $recordedYear);
        $salesYearOptions[$yearValue] = $yearValue;
    }
}
foreach ($environmentYears as $recordedYear) {
    if (is_numeric($recordedYear) && (int) $recordedYear > 0) {
        $yearValue = sprintf('%04d', (int) $recordedYear);
        $environmentYearOptions[$yearValue] = $yearValue;
    }
}
$salesYearOptions[$salesTrendYear] = $salesTrendYear;
$salesYearOptions[$salesDetailYear] = $salesDetailYear;
$environmentYearOptions[$environmentYear] = $environmentYear;
krsort($salesYearOptions);
krsort($environmentYearOptions);

$reportExportUrl = static function (string $type, ?array $periodRange = null, array $reportRanges = []): string {
    $parameters = ['type' => $type];
    if ($type === 'all') {
        foreach (['sales_trend', 'sales_detail', 'environment'] as $rangeName) {
            $range = $reportRanges[$rangeName] ?? null;
            if ($range === null) {
                continue;
            }
            if ($range['from'] !== null) {
                $parameters[$rangeName . '_from'] = $range['from'];
            }
            if ($range['to_exclusive'] !== null) {
                $parameters[$rangeName . '_to'] = DateTimeImmutable::createFromFormat('!Y-m-d', $range['to_exclusive'])
                    ->modify('-1 day')
                    ->format('Y-m-d');
            }
        }
    } elseif (in_array($type, ['sales', 'environment'], true) && $periodRange !== null) {
        if ($periodRange['from'] !== null) {
            $parameters['from'] = $periodRange['from'];
        }
        if ($periodRange['to_exclusive'] !== null) {
            $parameters['to'] = DateTimeImmutable::createFromFormat('!Y-m-d', $periodRange['to_exclusive'])
                ->modify('-1 day')
                ->format('Y-m-d');
        }
    }
    return 'export.php?' . http_build_query($parameters);
};
$pageScript = 'reports.js';
$activeHerd = $pdo->query("SELECT COUNT(*) FROM pigs WHERE status = 'active'")->fetchColumn();
$totalHerd = (int) $pdo->query('SELECT COUNT(*) FROM pigs')->fetchColumn();
$totalWeight = (float) $pdo->query("SELECT COALESCE(SUM(weight), 0) FROM pigs WHERE status = 'active'")->fetchColumn();
$averageWeight = (float) $pdo->query("SELECT COALESCE(AVG(weight), 0) FROM pigs WHERE status = 'active'")->fetchColumn();
$sales30 = $pdo->query("SELECT COUNT(*), COALESCE(SUM(total_amount), 0) FROM sales WHERE sale_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)")->fetch(PDO::FETCH_NUM);
$overallSales = (float) $pdo->query('SELECT COALESCE(SUM(total_amount), 0) FROM sales')->fetchColumn();
$population = $pdo->query("SELECT category, COUNT(*) total FROM pigs WHERE status = 'active' GROUP BY category ORDER BY FIELD(category, 'sow', 'fattener', 'boar', 'piglet')")->fetchAll();
$salesSummary = $pdo->query(
    'SELECT COUNT(*) AS pigs_sold, COALESCE(SUM(sold_weight), 0) AS weight_sold
     FROM sale_items'
)->fetch();
$penStats = pen_capacity_stats($pdo);
$penMetricCards = [
    ['Active pens', $penStats['active_pens']],
    ['Archived pens', $penStats['archived_pens']],
    ['Available pens', $penStats['available_pens']],
    ['Almost full', $penStats['almost_full']],
    ['Full', $penStats['full']],
    ['Available spaces', $penStats['available_spaces']],
];
$populationLabels = array_map(static fn (array $row): string => ucfirst($row['category']), $population);
$populationValues = array_map(static fn (array $row): int => (int) $row['total'], $population);
$maxPeriodRevenue = max(1, ...array_column($salesDetailData['buckets'], 'revenue'));
require __DIR__ . '/../includes/header.php';
?>
<div class="page-heading report-page-heading">
    <div><p class="eyebrow">Farm intelligence</p><h2>Reports & analytics</h2><p>Make decisions from herd, pen capacity, sales, and barn-environment trends.</p></div>
    <div class="report-page-actions no-print">
        <button class="btn btn-outline-secondary" type="button" id="report-print"><i data-lucide="printer" aria-hidden="true"></i> Print</button>
        <a class="btn btn-primary primary-action" href="<?= e($reportExportUrl('all', null, [
            'sales_trend' => $salesTrendRange,
            'sales_detail' => $salesDetailExportRange,
            'environment' => $environmentRange,
        ])) ?>" data-all-reports-export><i data-lucide="archive" aria-hidden="true"></i> Export all reports</a>
    </div>
</div>
<div class="row g-3 mb-3">
    <?php foreach ([
        ['Active herd', $activeHerd, 'piggy-bank', 'metric-brand', $totalHerd . ' total records'],
        ['Live herd weight', number_format($totalWeight, 1) . ' kg', 'scale', 'metric-success', 'Average ' . number_format($averageWeight, 1) . ' kg per active pig'],
        ['Sales, last 30 days', '₱' . number_format((float) $sales30[1], 2), 'wallet', 'metric-warning', $sales30[0] . ' transactions'],
        ['Overall sales', '₱' . number_format($overallSales, 2), 'circle-dollar-sign', 'metric-success', 'Across all recorded sales'],
        ['Total pigs sold', (int) $salesSummary['pigs_sold'], 'shopping-cart', 'metric-brand', 'Across all recorded sales'],
        ['Total weight sold', number_format((float) $salesSummary['weight_sold'], 2) . ' kg', 'package-check', 'metric-success', 'Across all recorded sales'],
    ] as $metric): ?>
    <div class="col-sm-6 col-xl-4"><div class="card stat-card dashboard-stat h-100"><div class="stat-top"><span class="metric-icon <?= $metric[3] ?>"><i data-lucide="<?= $metric[2] ?>" aria-hidden="true"></i></span><span class="stat-label"><?= e($metric[0]) ?></span></div><div class="stat-value"><?= e($metric[1]) ?></div><div class="stat-note"><?= e($metric[4]) ?></div></div></div>
    <?php endforeach; ?>
</div>
<div class="row g-3 mb-3">
    <div class="col-xl-7">
        <div class="card report-chart-card" id="report-sales-trend-results" aria-busy="false">
            <div class="report-card-heading">
                <div><h3 class="section-title">Revenue trend</h3><div class="section-note"><span id="report-sales-trend-interval"><?= e($salesTrendData['interval_label']) ?></span> for <span id="report-sales-trend-period"><?= e($salesTrendData['period_label']) ?></span></div></div>
                <div class="report-heading-controls" role="region" aria-label="Revenue trend controls" tabindex="0">
                    <search class="report-month-search">
                        <form method="get" action="index.php" class="report-month-filter" id="report-sales-trend-form" data-report-period="<?= e($salesTrendPeriod) ?>" aria-label="Choose revenue trend period">
                            <fieldset class="report-period-toggle">
                                <legend>Show by</legend>
                                <label><input type="radio" name="sales_period" value="monthly" <?= $salesTrendPeriod === 'monthly' ? 'checked' : '' ?>><span>Monthly</span></label>
                                <label><input type="radio" name="sales_period" value="yearly" <?= $salesTrendPeriod === 'yearly' ? 'checked' : '' ?>><span>Yearly</span></label>
                            </fieldset>
                            <div class="report-filter-select report-month-control" data-report-month-control aria-hidden="<?= $salesTrendPeriod === 'yearly' ? 'true' : 'false' ?>">
                                <label for="report-sales-trend-month">Month</label>
                                <div class="monitoring-period-select"><select class="form-select" id="report-sales-trend-month" name="sales_month" <?= $salesTrendPeriod === 'yearly' ? 'disabled' : '' ?>><?php foreach ($monthOptions as $monthValue => $monthLabel): ?><option value="<?= e($monthValue) ?>" <?= $salesTrendMonth === $monthValue ? 'selected' : '' ?>><?= e($monthLabel) ?></option><?php endforeach; ?></select><i data-lucide="chevron-down" aria-hidden="true"></i></div>
                            </div>
                            <div class="report-filter-select">
                                <label for="report-sales-trend-year">Year</label>
                                <div class="monitoring-period-select"><select class="form-select" id="report-sales-trend-year" name="sales_year"><?php foreach ($salesYearOptions as $yearValue => $yearLabel): ?><option value="<?= e($yearValue) ?>" <?= $salesTrendYear === (string) $yearValue ? 'selected' : '' ?>><?= e($yearLabel) ?></option><?php endforeach; ?></select><i data-lucide="chevron-down" aria-hidden="true"></i></div>
                            </div>
                            <noscript><button class="btn btn-outline-secondary" type="submit">Apply filters</button></noscript>
                        </form>
                    </search>
                    <a class="btn btn-outline-secondary report-icon-action" href="<?= e($reportExportUrl('sales', $salesTrendRange)) ?>" data-sales-trend-export aria-label="Download revenue report CSV" title="Download revenue report CSV"><i data-lucide="download" aria-hidden="true"></i></a>
                </div>
            </div>
            <p class="report-filter-status" id="report-sales-trend-status" role="status" aria-live="polite"><?= $salesTrendError !== null ? e($salesTrendError) : 'Changing the period refreshes this chart.' ?></p>
            <div class="report-chart-wrap"><canvas id="revenue-chart" aria-label="Revenue trend chart"></canvas></div>
        </div>
    </div>
    <div class="col-xl-5">
        <div class="card report-chart-card h-100">
            <div class="report-card-heading"><div><h3 class="section-title">Active herd mix</h3><div class="section-note">Population by category</div></div><a class="btn btn-outline-secondary report-icon-action" href="<?= e($reportExportUrl('herd')) ?>" aria-label="Download herd report" title="Download herd report"><i data-lucide="download" aria-hidden="true"></i></a></div>
            <div class="report-chart-wrap report-donut-wrap"><canvas id="population-chart" aria-label="Active herd category chart"></canvas></div>
        </div>
    </div>
</div>
<div class="row g-3 mb-3">
    <div class="col-xl-7">
        <div class="card report-chart-card h-100" id="report-environment-results" aria-busy="false">
            <div class="report-card-heading">
                <div><h3 class="section-title">Barn environment trend</h3><div class="section-note"><span id="report-environment-interval"><?= e($environmentData['interval_label']) ?></span> for <span id="report-environment-period"><?= e($environmentData['period_label']) ?></span></div></div>
                <div class="report-heading-controls" role="region" aria-label="Barn environment controls" tabindex="0">
                    <search class="report-month-search">
                        <form method="get" action="index.php" class="report-month-filter" id="report-environment-form" data-report-period="<?= e($environmentPeriod) ?>" aria-label="Choose environment trend period">
                            <fieldset class="report-period-toggle">
                                <legend>Show by</legend>
                                <label><input type="radio" name="environment_period" value="monthly" <?= $environmentPeriod === 'monthly' ? 'checked' : '' ?>><span>Monthly</span></label>
                                <label><input type="radio" name="environment_period" value="yearly" <?= $environmentPeriod === 'yearly' ? 'checked' : '' ?>><span>Yearly</span></label>
                            </fieldset>
                            <div class="report-filter-select report-month-control" data-report-month-control aria-hidden="<?= $environmentPeriod === 'yearly' ? 'true' : 'false' ?>">
                                <label for="report-environment-month">Month</label>
                                <div class="monitoring-period-select"><select class="form-select" id="report-environment-month" name="environment_month" <?= $environmentPeriod === 'yearly' ? 'disabled' : '' ?>><?php foreach ($monthOptions as $monthValue => $monthLabel): ?><option value="<?= e($monthValue) ?>" <?= $environmentMonth === $monthValue ? 'selected' : '' ?>><?= e($monthLabel) ?></option><?php endforeach; ?></select><i data-lucide="chevron-down" aria-hidden="true"></i></div>
                            </div>
                            <div class="report-filter-select">
                                <label for="report-environment-year">Year</label>
                                <div class="monitoring-period-select"><select class="form-select" id="report-environment-year" name="environment_year"><?php foreach ($environmentYearOptions as $yearValue => $yearLabel): ?><option value="<?= e($yearValue) ?>" <?= $environmentYear === (string) $yearValue ? 'selected' : '' ?>><?= e($yearLabel) ?></option><?php endforeach; ?></select><i data-lucide="chevron-down" aria-hidden="true"></i></div>
                            </div>
                            <noscript><button class="btn btn-outline-secondary" type="submit">Apply filters</button></noscript>
                        </form>
                    </search>
                    <a class="btn btn-outline-secondary report-icon-action" href="<?= e($reportExportUrl('environment', $environmentRange)) ?>" data-environment-export aria-label="Download environment report CSV" title="Download environment report CSV"><i data-lucide="download" aria-hidden="true"></i></a>
                </div>
            </div>
            <p class="report-filter-status" id="report-environment-status" role="status" aria-live="polite"><?= $environmentError !== null ? e($environmentError) : 'Changing the period refreshes this chart.' ?></p>
            <p class="text-muted py-3 mb-0" id="report-environment-empty" <?= $environmentData['reading_count'] > 0 ? 'hidden' : '' ?>>No environment readings for this period.</p>
            <div class="report-chart-wrap"><canvas id="environment-chart" aria-label="Temperature and humidity trend chart"></canvas></div>
        </div>
    </div>
    <div class="col-xl-5">
        <article class="card h-100 report-pen-card" aria-labelledby="report-pen-card-title">
            <header class="report-card-heading">
                <div><h3 class="section-title" id="report-pen-card-title">Pen statistics</h3><div class="section-note">Current occupancy and pen status</div></div>
                <a class="btn btn-outline-secondary report-icon-action" href="<?= e($reportExportUrl('pens')) ?>" aria-label="Download pen statistics report CSV" title="Download pen statistics report CSV"><i data-lucide="download" aria-hidden="true"></i></a>
            </header>
            <div class="report-pen-capacity">
                <div class="report-pen-capacity-heading">
                    <span>Occupied capacity</span>
                    <strong><?= number_format($penStats['occupied']) ?> / <?= number_format($penStats['capacity']) ?></strong>
                </div>
                <div class="report-pen-meter" role="progressbar" aria-label="Active pen capacity" aria-valuemin="0" aria-valuemax="<?= max(1, $penStats['capacity']) ?>" aria-valuenow="<?= min($penStats['occupied'], max(1, $penStats['capacity'])) ?>" aria-valuetext="<?= e($penStats['capacity'] > 0 ? number_format($penStats['occupied']) . ' of ' . number_format($penStats['capacity']) . ' active pen spaces occupied' : 'No active pens registered') ?>">
                    <span style="width: <?= e((string) $penStats['occupancy_percent']) ?>%"></span>
                </div>
                <span class="report-pen-utilization"><?= $penStats['capacity'] > 0 ? number_format($penStats['occupancy_percent'], 1) . '% utilized' : 'No active pens registered' ?></span>
            </div>
            <dl class="report-pen-stats">
                <?php foreach ($penMetricCards as [$label, $value]): ?>
                    <div><dt><?= e($label) ?></dt><dd><?= number_format($value) ?></dd></div>
                <?php endforeach; ?>
            </dl>
        </article>
    </div>
</div>
<section class="card report-sales-detail" id="report-sales-detail-results" aria-busy="false" aria-labelledby="report-sales-detail-title">
    <div class="report-card-heading">
        <div><h3 class="section-title" id="report-sales-detail-title">Sales detail</h3><div class="section-note"><span id="report-sales-detail-interval"><?= e($salesDetailData['interval_label']) ?></span> for <span id="report-sales-detail-period"><?= e($salesDetailData['period_label']) ?></span></div></div>
        <div class="report-heading-controls" aria-label="Sales detail controls">
            <form method="get" action="index.php" class="report-date-filter" id="report-sales-detail-form" aria-label="Choose sales detail date range">
                <div class="report-date-field">
                    <label for="report-sales-detail-from">From</label>
                    <input class="form-control" type="date" id="report-sales-detail-from" name="sales_detail_from" value="<?= e($salesDetailDateRange['from'] ?? '') ?>">
                </div>
                <div class="report-date-field">
                    <label for="report-sales-detail-to">To</label>
                    <input class="form-control" type="date" id="report-sales-detail-to" name="sales_detail_to" value="<?= e($salesDetailDateRange['to'] ?? '') ?>">
                </div>
                <a class="btn btn-outline-secondary report-clear-dates" href="index.php?sales_detail_from=&amp;sales_detail_to=" id="report-sales-detail-clear">Clear dates</a>
                <noscript><button class="btn btn-outline-secondary" type="submit">Apply dates</button></noscript>
            </form>
            <a class="btn btn-outline-secondary report-icon-action" href="<?= e($reportExportUrl('sales', $salesDetailExportRange)) ?>" data-sales-detail-export aria-label="Download sales report CSV" title="Download sales report CSV"><i data-lucide="download" aria-hidden="true"></i></a>
        </div>
    </div>
    <p class="report-filter-status" id="report-sales-detail-status" role="status" aria-live="polite"><?= $salesDetailError !== null ? e($salesDetailError) : 'Changing either date updates these sales details.' ?></p>
    <div class="report-sales-summary" id="report-sales-summary">
        <div><span>Total revenue</span><strong id="report-sales-total">₱<?= number_format($salesDetailData['total_revenue'], 2) ?></strong></div>
        <div><span>Transactions</span><strong id="report-sales-transactions"><?= number_format($salesDetailData['transactions']) ?></strong></div>
        <div><span>Average sale</span><strong id="report-sales-average">₱<?= number_format($salesDetailData['average_sale'], 2) ?></strong></div>
    </div>
    <div class="report-sales-day-list" id="report-sales-day-list" role="list">
        <?php foreach ($salesDetailData['buckets'] as $day): ?>
            <?php if ($day['sales_count'] > 0): ?>
                <?php if (count($day['receipts']) === 1): ?>
                    <?php $receipt = $day['receipts'][0]; ?>
                    <a class="report-sales-day" role="listitem" href="<?= e(BASE_URL . '/sales/view.php?id=' . $receipt['sale_id']) ?>" aria-label="View receipt #<?= e($receipt['reference']) ?> for <?= e($day['label']) ?>">
                        <div class="report-sales-day-heading"><strong><?= e($day['label']) ?></strong><span>1 sale</span><strong>₱<?= number_format($day['revenue'], 2) ?></strong></div>
                        <div class="report-sales-day-track" aria-hidden="true"><span style="width: <?= $day['revenue'] / $maxPeriodRevenue * 100 ?>%"></span></div>
                    </a>
                <?php else: ?>
                    <details class="report-sales-day" role="listitem">
                        <summary class="report-sales-day-summary">
                            <div class="report-sales-day-heading"><strong><?= e($day['label']) ?></strong><span><?= e($day['sales_count']) ?> sales · View receipts</span><strong>₱<?= number_format($day['revenue'], 2) ?></strong></div>
                            <div class="report-sales-day-track" aria-hidden="true"><span style="width: <?= $day['revenue'] / $maxPeriodRevenue * 100 ?>%"></span></div>
                        </summary>
                        <div class="report-sales-receipts"><?php foreach ($day['receipts'] as $receipt): ?><a href="<?= e(BASE_URL . '/sales/view.php?id=' . $receipt['sale_id']) ?>">Receipt #<?= e($receipt['reference']) ?> · <?= e($receipt['buyer_name']) ?></a><?php endforeach; ?></div>
                    </details>
                <?php endif; ?>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
    <p class="text-muted py-4 mb-0" id="report-sales-detail-empty" <?= $salesDetailData['transactions'] > 0 ? 'hidden' : '' ?>>No sales recorded for this period.</p>
</section>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
const labels = <?= json_encode(['population' => $populationLabels, 'sales' => $salesTrendData['labels'], 'environment' => $environmentData['labels']], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
const values = <?= json_encode(['population' => $populationValues, 'revenue' => $salesTrendData['revenues'], 'temperature' => $environmentData['temperatures'], 'humidity' => $environmentData['humidities']]) ?>;
const readReportTheme = () => {
    const styles = getComputedStyle(document.documentElement);
    const token = (name) => styles.getPropertyValue(name).trim();
    return {
        grid: token('--chart-grid'),
        muted: token('--muted'),
        revenue: token('--chart-revenue'),
        temperature: token('--chart-temperature'),
        temperatureFill: token('--chart-temperature-fill'),
        humidity: token('--chart-humidity'),
        humidityFill: token('--chart-humidity-fill'),
        population: {
            sow: token('--chart-sow'),
            fattener: token('--chart-fattener'),
            boar: token('--chart-boar'),
            piglet: token('--chart-piglet')
        }
    };
};
let reportTheme = readReportTheme();
const populationColors = () => labels.population.map((label) => {
    const color = reportTheme.population[label.toLowerCase()];
    if (!color) throw new Error(`Missing chart color token for ${label}`);
    return color;
});
const axis = { ticks: { color: reportTheme.muted }, grid: { color: reportTheme.grid } };
window.reportCharts = {};
window.reportCharts.revenue = new Chart(document.getElementById('revenue-chart'), { type: 'bar', data: { labels: labels.sales, datasets: [{ data: values.revenue, backgroundColor: reportTheme.revenue, borderRadius: 7 }] }, options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false }, tooltip: { callbacks: { label: c => `₱${Number(c.parsed.y).toLocaleString()}` } } }, scales: { x: { ...axis, grid: { display: false }, ticks: { color: reportTheme.muted, maxTicksLimit: <?= $salesTrendPeriod === 'yearly' ? 12 : 8 ?>, maxRotation: 0 } }, y: axis } } });
window.reportCharts.population = new Chart(document.getElementById('population-chart'), {
    type: 'doughnut',
    data: { labels: labels.population, datasets: [{ data: values.population, backgroundColor: populationColors(), borderWidth: 0 }] },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '66%',
        plugins: {
            tooltip: { enabled: false },
            legend: {
                position: 'bottom',
                labels: {
                    color: reportTheme.muted,
                    usePointStyle: true,
                    padding: 16,
                    generateLabels(chart) {
                        const legendItems = Chart.overrides.doughnut.plugins.legend.labels.generateLabels(chart);
                        return legendItems.map((item) => ({
                            ...item,
                            text: `${item.text} (${chart.data.datasets[0].data[item.index]})`,
                        }));
                    },
                },
            },
        },
    },
});
window.reportCharts.environment = new Chart(document.getElementById('environment-chart'), { type: 'line', data: { labels: labels.environment, datasets: [{ label: 'Temperature °C', data: values.temperature, borderColor: reportTheme.temperature, backgroundColor: reportTheme.temperatureFill, fill: true, tension: .35, spanGaps: false, yAxisID: 'temperature' }, { label: 'Humidity %', data: values.humidity, borderColor: reportTheme.humidity, backgroundColor: reportTheme.humidityFill, fill: true, tension: .35, spanGaps: false, yAxisID: 'humidity' }] }, options: { responsive: true, maintainAspectRatio: false, interaction: { mode: 'index', intersect: false }, scales: { x: { ...axis, grid: { display: false }, ticks: { color: reportTheme.muted, maxTicksLimit: <?= $environmentPeriod === 'yearly' ? 12 : 8 ?>, maxRotation: 0 } }, temperature: { ...axis, position: 'left', suggestedMin: 0, suggestedMax: 60 }, humidity: { ...axis, position: 'right', suggestedMin: 0, suggestedMax: 100, grid: { drawOnChartArea: false } } } } });
const refreshReportTheme = () => {
    reportTheme = readReportTheme();
    window.reportCharts.revenue.data.datasets[0].backgroundColor = reportTheme.revenue;
    window.reportCharts.population.data.datasets[0].backgroundColor = populationColors();
    window.reportCharts.population.options.plugins.legend.labels.color = reportTheme.muted;
    const environment = window.reportCharts.environment;
    environment.data.datasets[0].borderColor = reportTheme.temperature;
    environment.data.datasets[0].backgroundColor = reportTheme.temperatureFill;
    environment.data.datasets[1].borderColor = reportTheme.humidity;
    environment.data.datasets[1].backgroundColor = reportTheme.humidityFill;
    Object.values(window.reportCharts).forEach((chart) => {
        Object.values(chart.options.scales || {}).forEach((scale) => {
            if (scale.ticks) scale.ticks.color = reportTheme.muted;
            if (scale.grid) scale.grid.color = reportTheme.grid;
        });
        chart.update('none');
    });
};
window.addEventListener('swinotech:themechange', refreshReportTheme);
</script>
<?php require __DIR__ . '/../includes/footer.php'; ?>
