<?php
require __DIR__ . '/../includes/auth.php'; require_login(); require __DIR__ . '/../includes/db.php';
$pageTitle = 'Pig Inventory';
$role = $_SESSION['role'] ?? 'staff';
$search = trim($_GET['search'] ?? ''); $category = $_GET['category'] ?? ''; $status = $_GET['status'] ?? 'all';
$sortOptions = [
    'newest' => ['label' => 'Newest first', 'order' => 'date_added DESC, pig_id DESC'],
    'oldest' => ['label' => 'Oldest first', 'order' => 'date_added ASC, pig_id ASC'],
    'tag_asc' => ['label' => 'Tag A-Z', 'order' => 'tag_number ASC, pig_id ASC'],
    'tag_desc' => ['label' => 'Tag Z-A', 'order' => 'tag_number DESC, pig_id DESC'],
    'weight_asc' => ['label' => 'Weight low-high', 'order' => 'weight ASC, pig_id ASC'],
    'weight_desc' => ['label' => 'Weight high-low', 'order' => 'weight DESC, pig_id DESC'],
];
$sort = is_string($_GET['sort'] ?? null) ? $_GET['sort'] : 'newest';
if (!isset($sortOptions[$sort])) $sort = 'newest';
$penValues = $pdo->query('SELECT DISTINCT pen_number FROM pigs ORDER BY pen_number')->fetchAll(PDO::FETCH_COLUMN);
$pens = []; $hasUnassignedPen = false;
foreach ($penValues as $penValue) {
    $penValue = trim((string) $penValue);
    if ($penValue === '') { $hasUnassignedPen = true; continue; }
    $pens[] = $penValue;
}
$pens = array_values(array_unique($pens));
$pen = is_string($_GET['pen'] ?? null) ? trim($_GET['pen']) : 'all';
$statuses = ['all', 'active', 'dead', 'sold'];
if (!in_array($status, $statuses, true)) $status = 'all';
if ($pen !== 'all' && $pen !== '__unassigned__' && !in_array($pen, $pens, true)) {
    if (preg_match('/^Pen \d+$/i', $pen)) {
        $pens[] = $pen;
    } else {
        $pen = 'all';
    }
}
$inventoryReturnQuery = http_build_query([
    'search' => $search,
    'category' => $category,
    'pen' => $pen,
    'status' => $status,
    'sort' => $sort,
]);
$sql = 'SELECT pigs.*,
               EXISTS (SELECT 1 FROM sale_items WHERE sale_items.pig_id = pigs.pig_id) AS has_sale_records,
               EXISTS (SELECT 1 FROM sow_records WHERE sow_records.pig_id = pigs.pig_id) AS has_sow_records
        FROM pigs WHERE 1=1'; $params = [];
if ($status !== 'all') {
    $sql .= ' AND status = :status'; $params['status'] = $status;
}
if ($search !== '') {
    $sql .= ' AND (tag_number LIKE :tag_search OR pen_number LIKE :pen_search)';
    $params['tag_search'] = "%{$search}%";
    $params['pen_search'] = "%{$search}%";
}
if (in_array($category, ['boar','fattener','sow','piglet'], true)) { $sql .= ' AND category = :category'; $params['category'] = $category; }
if ($pen === '__unassigned__') {
    $sql .= " AND (pen_number IS NULL OR TRIM(pen_number) = '')";
} elseif ($pen !== 'all') {
    $sql .= ' AND TRIM(pen_number) = :pen'; $params['pen'] = $pen;
}
$sql .= ' ORDER BY ' . $sortOptions[$sort]['order']; $statement = $pdo->prepare($sql); $statement->execute($params); $pigs = $statement->fetchAll();
if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest') {
    require __DIR__ . '/_results.php';
    exit;
}
$duePiglets = $pdo->query(
    "SELECT pig_id, tag_number, birth_date, DATEDIFF(CURDATE(), birth_date) AS age_days, weight, pen_number
     FROM pigs
     WHERE category = 'piglet'
       AND status = 'active'
       AND birth_date <= DATE_SUB(CURDATE(), INTERVAL 60 DAY)
     ORDER BY birth_date ASC, pig_id ASC"
)->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<div class="page-heading"><div><p class="eyebrow">Herd register</p><h2>Pig inventory</h2><p>All pigs are shown by default; use the status filter to narrow the inventory.</p></div><a class="btn btn-primary primary-action" href="add.php">+ Add pig</a></div>
<?php if ($duePiglets): ?>
    <section class="card piglet-transition-queue mb-3" aria-labelledby="piglet-transition-title">
        <div class="piglet-transition-heading">
            <div>
                <h3 class="section-title" id="piglet-transition-title">Piglets ready for category change</h3>
                <p class="section-note mb-0">These active piglets are at least 60 days old. Choose the next category to update each pig's tag prefix while keeping its unique number.</p>
            </div>
            <span class="chip chip-warning"><?= number_format(count($duePiglets)) ?> due</span>
        </div>
        <div class="piglet-transition-list">
            <?php foreach ($duePiglets as $duePiglet): ?>
                <article class="piglet-transition-item">
                    <div class="piglet-transition-summary">
                        <strong id="piglet-transition-pig-<?= (int) $duePiglet['pig_id'] ?>"><?= e($duePiglet['tag_number']) ?></strong>
                        <span><?= number_format((float) $duePiglet['weight'], 2) ?> kg · <?= e($duePiglet['pen_number'] ?: 'No pen') ?></span>
                        <span>Born <?= e($duePiglet['birth_date']) ?> · <?= number_format((int) $duePiglet['age_days']) ?> days old</span>
                    </div>
                    <form class="piglet-transition-form" method="post" action="change-category.php" aria-labelledby="piglet-transition-pig-<?= (int) $duePiglet['pig_id'] ?>">
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="pig_id" value="<?= (int) $duePiglet['pig_id'] ?>">
                        <fieldset class="piglet-category-options">
                            <legend>Choose the new category</legend>
                            <?php foreach (['boar' => 'Boar', 'fattener' => 'Fattener', 'sow' => 'Sow'] as $categoryValue => $categoryLabel): ?>
                                <?php $categoryInputId = 'piglet-category-' . (int) $duePiglet['pig_id'] . '-' . $categoryValue; ?>
                                <label for="<?= e($categoryInputId) ?>">
                                    <input id="<?= e($categoryInputId) ?>" type="radio" name="category" value="<?= e($categoryValue) ?>" required>
                                    <span><?= e($categoryLabel) ?></span>
                                </label>
                            <?php endforeach; ?>
                        </fieldset>
                        <div class="form-field piglet-transition-weight">
                            <?php $weightInputId = 'piglet-weight-' . (int) $duePiglet['pig_id']; ?>
                            <?php $weightHintId = $weightInputId . '-hint'; ?>
                            <label class="form-label" for="<?= e($weightInputId) ?>">Last recorded weight (kg) <span class="text-muted fw-normal">(optional)</span></label>
                            <input class="form-control" id="<?= e($weightInputId) ?>" type="number" name="weight" min="0" max="99999999.99" step="0.01" inputmode="decimal" aria-describedby="<?= e($weightHintId) ?>">
                            <div class="form-text" id="<?= e($weightHintId) ?>">Leave blank to keep <?= number_format((float) $duePiglet['weight'], 2) ?> kg.</div>
                        </div>
                        <button class="btn btn-primary primary-action" type="submit">Confirm category</button>
                    </form>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>
<form class="filter-bar row g-2 mb-3 pig-filter-bar" method="get" action="index.php" data-pig-filter>
    <div class="col-12 col-xl-4"><label class="visually-hidden" for="pig-search">Search pigs</label><input id="pig-search" class="form-control" name="search" value="<?= e($search) ?>" placeholder="Search tag number or pen" autocomplete="off"></div>
    <div class="col-6 col-md-3 col-xl-2"><div class="filter-select pig-filter-select" data-filter-select><label class="visually-hidden" for="pig-category">Pig category</label><input type="hidden" id="pig-category" name="category" value="<?= e($category) ?>"><button class="filter-select-toggle" type="button" aria-haspopup="listbox" aria-expanded="false" aria-controls="pig-category-options" data-filter-select-toggle><?= e($category !== '' ? ucfirst($category) : 'All categories') ?><i data-lucide="chevron-down" aria-hidden="true"></i></button><div class="filter-select-menu" id="pig-category-options" role="listbox" hidden><?php foreach(['','boar','fattener','sow','piglet'] as $item): ?><button type="button" role="option" aria-selected="<?= $category === $item ? 'true' : 'false' ?>" data-filter-option="<?= e($item) ?>"><?= e($item !== '' ? ucfirst($item) : 'All categories') ?></button><?php endforeach; ?></div></div></div>
    <div class="col-6 col-md-3 col-xl-2"><div class="filter-select pig-filter-select" data-filter-select><label class="visually-hidden" for="pig-pen">Pig pen</label><input type="hidden" id="pig-pen" name="pen" value="<?= e($pen) ?>"><button class="filter-select-toggle" type="button" aria-label="Filter by pen" aria-haspopup="listbox" aria-expanded="false" aria-controls="pig-pen-options" data-filter-select-toggle><?= e($pen === 'all' ? 'All pens' : ($pen === '__unassigned__' ? 'Unassigned' : $pen)) ?><i data-lucide="chevron-down" aria-hidden="true"></i></button><div class="filter-select-menu" id="pig-pen-options" role="listbox" hidden><button type="button" role="option" aria-selected="<?= $pen === 'all' ? 'true' : 'false' ?>" data-filter-option="all">All pens</button><?php if ($hasUnassignedPen || $pen === '__unassigned__'): ?><button type="button" role="option" aria-selected="<?= $pen === '__unassigned__' ? 'true' : 'false' ?>" data-filter-option="__unassigned__">Unassigned</button><?php endif; ?><?php foreach ($pens as $penValue): ?><button type="button" role="option" aria-selected="<?= $pen === $penValue ? 'true' : 'false' ?>" data-filter-option="<?= e($penValue) ?>"><?= e($penValue) ?></button><?php endforeach; ?></div></div></div>
    <div class="col-6 col-md-3 col-xl-2"><div class="filter-select pig-filter-select" data-filter-select><label class="visually-hidden" for="pig-status">Pig status</label><input type="hidden" id="pig-status" name="status" value="<?= e($status) ?>"><button class="filter-select-toggle" type="button" aria-haspopup="listbox" aria-expanded="false" aria-controls="pig-status-options" data-filter-select-toggle><?= e($status === 'all' ? 'Show all' : ucfirst($status)) ?><i data-lucide="chevron-down" aria-hidden="true"></i></button><div class="filter-select-menu" id="pig-status-options" role="listbox" hidden><?php foreach ($statuses as $item): ?><button type="button" role="option" aria-selected="<?= $status === $item ? 'true' : 'false' ?>" data-filter-option="<?= e($item) ?>"><?= e($item === 'all' ? 'Show all' : ucfirst($item)) ?></button><?php endforeach; ?></div></div></div>
    <div class="col-6 col-md-3 col-xl-2"><div class="filter-select pig-filter-select" data-filter-select><label class="visually-hidden" for="pig-sort">Sort pigs</label><input type="hidden" id="pig-sort" name="sort" value="<?= e($sort) ?>"><button class="filter-select-toggle" type="button" aria-haspopup="listbox" aria-expanded="false" aria-controls="pig-sort-options" data-filter-select-toggle><?= e($sortOptions[$sort]['label']) ?><i data-lucide="chevron-down" aria-hidden="true"></i></button><div class="filter-select-menu" id="pig-sort-options" role="listbox" hidden><?php foreach ($sortOptions as $value => $option): ?><button type="button" role="option" aria-selected="<?= $sort === $value ? 'true' : 'false' ?>" data-filter-option="<?= e($value) ?>"><?= e($option['label']) ?></button><?php endforeach; ?></div></div></div>
    <div class="col-12"><span class="filter-status text-muted small" data-pig-filter-status role="status" aria-live="polite"></span></div>
</form>
<?php require __DIR__ . '/_results.php'; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
