<?php
require __DIR__ . '/../includes/auth.php';
require_role('admin');
require __DIR__ . '/../includes/db.php';

$pageTitle = 'Sales';
$search = is_string($_GET['search'] ?? null) ? trim($_GET['search']) : '';
$dateFromInput = $_GET['date_from'] ?? '';
$dateToInput = $_GET['date_to'] ?? '';
$dateFromInputIsValid = is_string($dateFromInput);
$dateToInputIsValid = is_string($dateToInput);
$dateFromInput = $dateFromInputIsValid ? trim($dateFromInput) : '';
$dateToInput = $dateToInputIsValid ? trim($dateToInput) : '';
$isValidDate = static function (string $date): bool {
    if ($date === '') {
        return true;
    }
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        return false;
    }
    return checkdate((int) substr($date, 5, 2), (int) substr($date, 8, 2), (int) substr($date, 0, 4));
};
$dateFrom = $dateFromInputIsValid && $isValidDate($dateFromInput) ? $dateFromInput : '';
$dateTo = $dateToInputIsValid && $isValidDate($dateToInput) ? $dateToInput : '';
$dateRangeError = null;
if (!$dateFromInputIsValid || !$dateToInputIsValid || !$isValidDate($dateFromInput) || !$isValidDate($dateToInput)) {
    $dateRangeError = 'Enter valid dates for the selected range.';
} elseif ($dateFrom !== '' && $dateTo !== '' && $dateFrom > $dateTo) {
    $dateRangeError = 'The start date must be on or before the end date.';
}
$sortOptions = [
    'newest' => ['label' => 'Newest first', 'order' => 's.sale_date DESC, s.sale_id DESC'],
    'oldest' => ['label' => 'Oldest first', 'order' => 's.sale_date ASC, s.sale_id ASC'],
    'buyer_asc' => ['label' => 'Buyer A-Z', 'order' => 's.buyer_name ASC, s.sale_id DESC'],
    'buyer_desc' => ['label' => 'Buyer Z-A', 'order' => 's.buyer_name DESC, s.sale_id DESC'],
    'total_desc' => ['label' => 'Total high-low', 'order' => 's.total_amount DESC, s.sale_id DESC'],
    'total_asc' => ['label' => 'Total low-high', 'order' => 's.total_amount ASC, s.sale_id ASC'],
];
$sort = is_string($_GET['sort'] ?? null) ? $_GET['sort'] : 'newest';
if (!isset($sortOptions[$sort])) {
    $sort = 'newest';
}

$sql = 'SELECT s.*, COUNT(si.sale_item_id) pig_count
        FROM sales s
        LEFT JOIN sale_items si ON si.sale_id = s.sale_id
        WHERE (:search = "" OR s.buyer_name LIKE :like_buyer OR LPAD(CASE WHEN s.sale_id >= 1031 THEN s.sale_id - 1030 ELSE s.sale_id END, 3, "0") LIKE :like_sale)';
$params = [
    'search' => $search,
    'like_buyer' => "%{$search}%",
    'like_sale' => "%{$search}%",
];
if ($dateRangeError !== null) {
    $sql .= ' AND 1 = 0';
} else {
    if ($dateFrom !== '') {
        $sql .= ' AND s.sale_date >= :date_from';
        $params['date_from'] = $dateFrom;
    }
    if ($dateTo !== '') {
        $sql .= ' AND s.sale_date <= :date_to';
        $params['date_to'] = $dateTo;
    }
}
$sql .= ' GROUP BY s.sale_id ORDER BY ' . $sortOptions[$sort]['order'];
$statement = $pdo->prepare($sql);
$statement->execute($params);
$sales = $statement->fetchAll();
$revenue = (float) $pdo->query("SELECT COALESCE(SUM(total_amount),0) FROM sales WHERE YEAR(sale_date)=YEAR(CURDATE()) AND MONTH(sale_date)=MONTH(CURDATE())")->fetchColumn();
$overallSales = 0.0;
$overallSalesNote = 'Across all recorded sales';
if ($dateRangeError !== null) {
    $overallSalesNote = 'Invalid date range';
} else {
    $overallSalesSql = 'SELECT COALESCE(SUM(total_amount), 0) FROM sales';
    $overallSalesParams = [];
    if ($dateFrom !== '') {
        $overallSalesSql .= ' WHERE sale_date >= :date_from';
        $overallSalesParams['date_from'] = $dateFrom;
    }
    if ($dateTo !== '') {
        $overallSalesSql .= $dateFrom === '' ? ' WHERE' : ' AND';
        $overallSalesSql .= ' sale_date <= :date_to';
        $overallSalesParams['date_to'] = $dateTo;
    }
    $overallSalesStatement = $pdo->prepare($overallSalesSql);
    $overallSalesStatement->execute($overallSalesParams);
    $overallSales = (float) $overallSalesStatement->fetchColumn();

    if ($dateFrom !== '' || $dateTo !== '') {
        $formatDate = static fn (string $date): string => DateTimeImmutable::createFromFormat('!Y-m-d', $date)->format('M j, Y');
        $fromLabel = $dateFrom !== '' ? $formatDate($dateFrom) : null;
        $toLabel = $dateTo !== '' ? $formatDate($dateTo) : null;
        $overallSalesNote = $fromLabel !== null && $toLabel !== null
            ? $fromLabel . ' – ' . $toLabel
            : ($fromLabel !== null ? 'From ' . $fromLabel : 'Through ' . $toLabel);
    }
}
$salesSummary = $pdo->query(
    'SELECT COUNT(*) AS pigs_sold, COALESCE(SUM(sold_weight), 0) AS weight_sold
     FROM sale_items'
)->fetch();
if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest') {
    require __DIR__ . '/_results.php';
    exit;
}
require __DIR__.'/../includes/header.php';
?>
<div class="page-heading"><div><p class="eyebrow">Transactions</p><h2>Sales</h2><p>Track peso revenue, buyers, and printable receipts.</p></div><a class="btn btn-primary primary-action" href="add.php">+ Create sale</a></div>
<div class="row g-3 mb-3">
    <div class="col-sm-6 col-xl-3"><div class="card stat-card dashboard-stat h-100"><div class="stat-top"><span class="metric-icon metric-brand"><i data-lucide="coins" aria-hidden="true"></i></span><span class="stat-label">Overall sales</span></div><div class="stat-value" id="sales-overall-sales">₱<?= number_format($overallSales, 2) ?></div><div class="stat-note" id="sales-overall-sales-note"><?= e($overallSalesNote) ?></div></div></div>
    <div class="col-sm-6 col-xl-3"><div class="card stat-card dashboard-stat h-100"><div class="stat-top"><span class="metric-icon metric-success"><i data-lucide="banknote" aria-hidden="true"></i></span><span class="stat-label">Sales this month</span></div><div class="stat-value">₱<?= number_format($revenue, 2) ?></div><div class="stat-note">From completed transactions</div></div></div>
    <div class="col-sm-6 col-xl-3"><div class="card stat-card dashboard-stat h-100"><div class="stat-top"><span class="metric-icon metric-brand"><i data-lucide="piggy-bank" aria-hidden="true"></i></span><span class="stat-label">Total pigs sold</span></div><div class="stat-value"><?= number_format((int) $salesSummary['pigs_sold']) ?></div><div class="stat-note">Across all recorded sales</div></div></div>
    <div class="col-sm-6 col-xl-3"><div class="card stat-card dashboard-stat h-100"><div class="stat-top"><span class="metric-icon metric-olive"><i data-lucide="scale" aria-hidden="true"></i></span><span class="stat-label">Total weight sold</span></div><div class="stat-value"><?= number_format((float) $salesSummary['weight_sold'], 2) ?> kg</div><div class="stat-note">Across all recorded sales</div></div></div>
</div>
<search class="sales-search-region">
<form class="filter-bar sales-filter-bar mb-3" method="get" action="index.php" data-ajax-filter data-results="#sales-results" data-summary-value="#sales-overall-sales" data-summary-note="#sales-overall-sales-note">
    <div class="sales-search"><label class="visually-hidden" for="sales-search">Search sales</label><input id="sales-search" class="form-control" type="search" name="search" value="<?= e($search) ?>" placeholder="Search buyer or sale ID" autocomplete="off"></div>
    <div class="sales-filter-controls">
        <div class="sales-filter-field"><label for="sales-date-from">From date</label><input id="sales-date-from" class="form-control" type="date" name="date_from" value="<?= e($dateFrom) ?>" max="<?= e($dateTo) ?>"></div>
        <div class="sales-filter-field"><label for="sales-date-to">To date</label><input id="sales-date-to" class="form-control" type="date" name="date_to" value="<?= e($dateTo) ?>" min="<?= e($dateFrom) ?>"></div>
        <button class="btn btn-sm btn-outline-secondary sales-reset-date" type="button" data-reset-date-filters><i data-lucide="rotate-ccw" aria-hidden="true"></i><span>Reset dates</span></button>
        <div class="sales-filter-field"><span class="sales-filter-label" id="sales-sort-label">Sort by</span><div class="filter-select" data-filter-select><input type="hidden" id="sales-sort" name="sort" value="<?= e($sort) ?>"><button class="filter-select-toggle" type="button" aria-labelledby="sales-sort-label sales-sort-current" aria-haspopup="listbox" aria-expanded="false" aria-controls="sales-sort-options" data-filter-select-toggle><span id="sales-sort-current" data-filter-select-label><?= e($sortOptions[$sort]['label']) ?></span><i data-lucide="chevron-down" aria-hidden="true"></i></button><div class="filter-select-menu" id="sales-sort-options" role="listbox" hidden><?php foreach ($sortOptions as $value => $option): ?><button type="button" role="option" aria-selected="<?= $sort === $value ? 'true' : 'false' ?>" data-filter-option="<?= e($value) ?>"><?= e($option['label']) ?></button><?php endforeach; ?></div></div></div>
    </div>
</form>
</search>
<?php require __DIR__ . '/_results.php'; ?>
<?php require __DIR__.'/../includes/footer.php'; ?>
