<?php
require __DIR__ . '/../includes/auth.php'; require_login(); require __DIR__ . '/../includes/db.php'; require_once __DIR__ . '/../includes/pens.php';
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
$pens = pen_summaries($pdo);
$pensById = [];
foreach ($pens as $penRecord) {
    $pensById[(string) $penRecord['pen_id']] = $penRecord;
}
$hasUnassignedPen = (int) $pdo->query("SELECT COUNT(*) FROM pigs WHERE pen_id IS NULL AND status = 'active'")->fetchColumn() > 0;
$pen = is_string($_GET['pen'] ?? null) ? trim($_GET['pen']) : 'all';
$statuses = ['all', 'active', 'dead', 'sold'];
if (!in_array($status, $statuses, true)) $status = 'all';
if (
    $pen !== 'all'
    && $pen !== '__unassigned__'
    && !isset($pensById[$pen])
    && preg_match('/^Pen\s+([0-9]+)$/i', $pen, $legacyPenNumber) === 1
) {
    foreach ($pens as $penRecord) {
        if ((string) $penRecord['pen_name'] === $legacyPenNumber[1]) {
            $pen = (string) $penRecord['pen_id'];
            break;
        }
    }
}
if ($pen !== 'all' && $pen !== '__unassigned__' && !isset($pensById[$pen])) {
    $pen = 'all';
}
$inventoryReturnQuery = http_build_query([
    'search' => $search,
    'category' => $category,
    'pen' => $pen,
    'status' => $status,
    'sort' => $sort,
]);
$sql = 'SELECT pigs.*, pen.pen_name, pen.pen_label,
               EXISTS (SELECT 1 FROM sale_items WHERE sale_items.pig_id = pigs.pig_id) AS has_sale_records,
               EXISTS (SELECT 1 FROM sow_records WHERE sow_records.pig_id = pigs.pig_id) AS has_sow_records
        FROM pigs
        LEFT JOIN pens pen ON pen.pen_id = pigs.pen_id
        WHERE 1=1'; $params = [];
if ($status !== 'all') {
    $sql .= ' AND status = :status'; $params['status'] = $status;
}
if ($search !== '') {
    $sql .= ' AND (pigs.tag_number LIKE :tag_search OR pen.pen_name LIKE :pen_number_search OR pen.pen_label LIKE :pen_label_search)';
    $penSearch = preg_match('/^Pen\s+([0-9]+)$/i', $search, $matches) === 1 ? $matches[1] : $search;
    $params['tag_search'] = "%{$search}%";
    $params['pen_number_search'] = "%{$penSearch}%";
    $params['pen_label_search'] = "%{$search}%";
}
if (in_array($category, ['boar','fattener','sow','piglet'], true)) { $sql .= ' AND category = :category'; $params['category'] = $category; }
if ($pen === '__unassigned__') {
    $sql .= ' AND pigs.pen_id IS NULL';
} elseif ($pen !== 'all') {
    $sql .= ' AND pigs.pen_id = :pen'; $params['pen'] = (int) $pen;
}
$sql .= ' ORDER BY ' . $sortOptions[$sort]['order']; $statement = $pdo->prepare($sql); $statement->execute($params); $pigs = $statement->fetchAll();
if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest') {
    require __DIR__ . '/_results.php';
    exit;
}
$duePiglets = $pdo->query(
    "SELECT pig.pig_id, pig.tag_number, pig.birth_date, pig.pen_id, DATEDIFF(CURDATE(), pig.birth_date) AS age_days,
            pig.weight, pen.pen_name, pen.pen_label
     FROM pigs pig
     LEFT JOIN pens pen ON pen.pen_id = pig.pen_id
     WHERE pig.category = 'piglet'
       AND pig.status = 'active'
       AND pig.birth_date <= DATE_SUB(CURDATE(), INTERVAL 60 DAY)
     ORDER BY pig.birth_date ASC, pig.pig_id ASC"
)->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<div class="page-heading"><div><p class="eyebrow">Herd register</p><h2>Pig inventory</h2><p>All pigs are shown by default; use the status filter to narrow the inventory.</p></div><a class="btn btn-primary primary-action" href="add.php">+ Add pig</a></div>
<?php if ($duePiglets): ?>
    <section class="card piglet-transition-queue mb-3" aria-labelledby="piglet-transition-title">
        <div class="piglet-transition-heading">
            <div>
                <h3 class="section-title" id="piglet-transition-title">Piglets ready for category change</h3>
                <p class="section-note mb-0">These active piglets are at least 60 days old. Choose the next category and pen; the tag prefix changes while its unique number is kept, and pen moves are recorded in transfer history.</p>
            </div>
            <span class="chip chip-warning"><?= number_format(count($duePiglets)) ?> due</span>
        </div>
        <div class="piglet-transition-list">
            <?php foreach ($duePiglets as $duePiglet): ?>
                <article class="piglet-transition-item">
                    <?php
                    $currentPenId = $duePiglet['pen_id'] === null ? null : (int) $duePiglet['pen_id'];
                    $hasPenChoice = false;
                    $selectedPenOption = null;
                    foreach ($pens as $penOption) {
                        $isCurrentPen = $penOption['pen_id'] === $currentPenId;
                        $canChoosePen = $penOption['is_active'] && ($penOption['available_slots'] > 0 || $isCurrentPen);
                        if ($canChoosePen) {
                            $hasPenChoice = true;
                        }
                        if ($isCurrentPen && $canChoosePen) {
                            $selectedPenOption = $penOption;
                        }
                    }
                    $penInputValue = $selectedPenOption === null ? '' : (string) $selectedPenOption['pen_id'];
                    $selectedPenLabel = 'Choose a pen';
                    if ($selectedPenOption !== null) {
                        $currentPenStatus = $selectedPenOption['state'] === 'full'
                            ? 'Full'
                            : ($selectedPenOption['state'] === 'almost_full' ? 'Almost full' : '');
                        $selectedPenLabel = $selectedPenOption['display_name'] . ' · Current pen'
                            . ($currentPenStatus !== '' ? ' · ' . $currentPenStatus : '')
                            . ' · ' . $selectedPenOption['occupancy'] . '/' . $selectedPenOption['capacity'];
                    }
                    ?>
                    <div class="piglet-transition-summary">
                        <strong id="piglet-transition-pig-<?= (int) $duePiglet['pig_id'] ?>"><?= e($duePiglet['tag_number']) ?></strong>
                        <span><?= number_format((float) $duePiglet['weight'], 2) ?> kg · <?= e(pen_display_name($duePiglet['pen_name'] === null ? null : (string) $duePiglet['pen_name'], $duePiglet['pen_label'] === null ? null : (string) $duePiglet['pen_label'])) ?></span>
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
                        <div class="form-field piglet-transition-pen">
                            <?php
                            $penInputId = 'piglet-pen-' . (int) $duePiglet['pig_id'];
                            $penMenuId = $penInputId . '-options';
                            $penErrorId = $penInputId . '-error';
                            $penLabelId = $penInputId . '-label';
                            ?>
                            <span class="form-label" id="<?= e($penLabelId) ?>">Assign pen <span class="text-danger" aria-hidden="true">*</span></span>
                            <div class="filter-select pen-picker piglet-transition-pen-select" data-filter-select data-required="true">
                                <input type="hidden" name="pen_id" value="<?= e($penInputValue) ?>">
                                <button class="filter-select-toggle" type="button" aria-labelledby="<?= e($penLabelId) ?>" aria-haspopup="listbox" aria-expanded="false" aria-controls="<?= e($penMenuId) ?>" data-filter-select-toggle>
                                    <span data-filter-select-label><?= e($selectedPenLabel) ?></span>
                                    <i data-lucide="chevron-down" aria-hidden="true"></i>
                                </button>
                                <div class="filter-select-menu pen-picker-menu" id="<?= e($penMenuId) ?>" role="listbox" aria-labelledby="<?= e($penLabelId) ?>" aria-required="true" hidden>
                                <?php foreach ($pens as $penOption): ?>
                                    <?php
                                    $optionPenId = (int) $penOption['pen_id'];
                                    $isCurrentPen = $currentPenId === $optionPenId;
                                    $canChoosePen = $penOption['is_active'] && ($penOption['available_slots'] > 0 || $isCurrentPen);
                                    $penOptionStatus = !$penOption['is_active']
                                        ? 'Archived'
                                        : ($penOption['state'] === 'almost_full' ? 'Almost full' : ($penOption['state'] === 'full' ? 'Full' : ''));
                                    $optionLabel = $penOption['display_name']
                                        . ($isCurrentPen ? ' · Current pen' : '')
                                        . ($penOptionStatus !== '' ? ' · ' . $penOptionStatus : '')
                                        . ' · ' . $penOption['occupancy'] . '/' . $penOption['capacity'];
                                    ?>
                                    <?php if ($canChoosePen): ?>
                                        <button type="button" role="option" aria-selected="<?= $isCurrentPen ? 'true' : 'false' ?>" data-filter-option="<?= $optionPenId ?>" data-filter-label="<?= e($optionLabel) ?>">
                                            <span><?= e($penOption['display_name']) ?><?= $isCurrentPen ? ' · Current pen' : '' ?></span>
                                            <span class="pen-option-capacity<?= $penOption['state'] === 'almost_full' ? ' pen-option-capacity--warning' : ($penOption['state'] === 'full' ? ' pen-option-capacity--danger' : '') ?>"><?= e($penOptionStatus !== '' ? $penOptionStatus . ' · ' : '') ?><?= (int) $penOption['occupancy'] ?>/<?= (int) $penOption['capacity'] ?></span>
                                        </button>
                                    <?php else: ?>
                                        <button type="button" role="option" aria-selected="false" aria-disabled="true" disabled>
                                            <span><?= e($penOption['display_name']) ?><?= $isCurrentPen ? ' · Current pen' : '' ?></span>
                                            <span class="pen-option-capacity pen-option-capacity--danger"><?= e($penOptionStatus) ?> · <?= (int) $penOption['occupancy'] ?>/<?= (int) $penOption['capacity'] ?></span>
                                        </button>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                                </div>
                                <span class="form-text text-danger piglet-transition-pen-error" id="<?= e($penErrorId) ?>" data-filter-select-error hidden>Please choose an active pen before confirming the category change.</span>
                            </div>
                            <?php if (!$hasPenChoice): ?>
                                <div class="form-text" role="status">No active pen has available capacity. <a href="<?= BASE_URL ?>/pens/index.php">Review pen capacity</a> before changing this category.</div>
                            <?php endif; ?>
                        </div>
                        <div class="form-field piglet-transition-weight">
                            <?php $weightInputId = 'piglet-weight-' . (int) $duePiglet['pig_id']; ?>
                            <?php $weightHintId = $weightInputId . '-hint'; ?>
                            <label class="form-label" for="<?= e($weightInputId) ?>">Last recorded weight (kg) <span class="text-muted fw-normal">(optional)</span></label>
                            <input class="form-control" id="<?= e($weightInputId) ?>" type="number" name="weight" min="0" max="99999999.99" step="0.01" inputmode="decimal" aria-describedby="<?= e($weightHintId) ?>">
                            <div class="form-text" id="<?= e($weightHintId) ?>">Leave blank to keep <?= number_format((float) $duePiglet['weight'], 2) ?> kg.</div>
                        </div>
                        <button class="btn btn-primary primary-action" type="submit"<?= !$hasPenChoice ? ' disabled' : '' ?>>Confirm category</button>
                    </form>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>
<form class="filter-bar row g-2 mb-3 pig-filter-bar" method="get" action="index.php" data-pig-filter>
    <div class="col-12 col-xl-4"><label class="visually-hidden" for="pig-search">Search pigs</label><input id="pig-search" class="form-control" name="search" value="<?= e($search) ?>" placeholder="Search tag number or pen" autocomplete="off"></div>
    <div class="col-6 col-md-3 col-xl-2"><div class="filter-select pig-filter-select" data-filter-select><label class="visually-hidden" for="pig-category">Pig category</label><input type="hidden" id="pig-category" name="category" value="<?= e($category) ?>"><button class="filter-select-toggle" type="button" aria-haspopup="listbox" aria-expanded="false" aria-controls="pig-category-options" data-filter-select-toggle><?= e($category !== '' ? ucfirst($category) : 'All categories') ?><i data-lucide="chevron-down" aria-hidden="true"></i></button><div class="filter-select-menu" id="pig-category-options" role="listbox" hidden><?php foreach(['','boar','fattener','sow','piglet'] as $item): ?><button type="button" role="option" aria-selected="<?= $category === $item ? 'true' : 'false' ?>" data-filter-option="<?= e($item) ?>"><?= e($item !== '' ? ucfirst($item) : 'All categories') ?></button><?php endforeach; ?></div></div></div>
    <div class="col-6 col-md-3 col-xl-2"><div class="filter-select pig-filter-select" data-filter-select><label class="visually-hidden" for="pig-pen">Pig pen</label><input type="hidden" id="pig-pen" name="pen" value="<?= e($pen) ?>"><button class="filter-select-toggle" type="button" aria-haspopup="listbox" aria-expanded="false" aria-controls="pig-pen-options" data-filter-select-toggle><?= e($pen === 'all' ? 'All pens' : ($pen === '__unassigned__' ? 'Unassigned' : pen_display_name(isset($pensById[$pen]['pen_name']) ? (string) $pensById[$pen]['pen_name'] : null, isset($pensById[$pen]['pen_label']) ? (string) $pensById[$pen]['pen_label'] : null))) ?><i data-lucide="chevron-down" aria-hidden="true"></i></button><div class="filter-select-menu" id="pig-pen-options" role="listbox" hidden><button type="button" role="option" aria-selected="<?= $pen === 'all' ? 'true' : 'false' ?>" data-filter-option="all">All pens</button><?php if ($hasUnassignedPen || $pen === '__unassigned__'): ?><button type="button" role="option" aria-selected="<?= $pen === '__unassigned__' ? 'true' : 'false' ?>" data-filter-option="__unassigned__">Unassigned</button><?php endif; ?><?php foreach ($pens as $penRecord): ?><button type="button" role="option" aria-selected="<?= $pen === (string) $penRecord['pen_id'] ? 'true' : 'false' ?>" data-filter-option="<?= (int) $penRecord['pen_id'] ?>"><?= e(pen_display_name((string) $penRecord['pen_name'], (string) $penRecord['pen_label'])) ?><?= !(bool) $penRecord['is_active'] ? ' · Archived' : '' ?></button><?php endforeach; ?></div></div></div>
    <div class="col-6 col-md-3 col-xl-2"><div class="filter-select pig-filter-select" data-filter-select><label class="visually-hidden" for="pig-status">Pig status</label><input type="hidden" id="pig-status" name="status" value="<?= e($status) ?>"><button class="filter-select-toggle" type="button" aria-haspopup="listbox" aria-expanded="false" aria-controls="pig-status-options" data-filter-select-toggle><?= e($status === 'all' ? 'Show all' : ucfirst($status)) ?><i data-lucide="chevron-down" aria-hidden="true"></i></button><div class="filter-select-menu" id="pig-status-options" role="listbox" hidden><?php foreach ($statuses as $item): ?><button type="button" role="option" aria-selected="<?= $status === $item ? 'true' : 'false' ?>" data-filter-option="<?= e($item) ?>"><?= e($item === 'all' ? 'Show all' : ucfirst($item)) ?></button><?php endforeach; ?></div></div></div>
    <div class="col-6 col-md-3 col-xl-2"><div class="filter-select pig-filter-select" data-filter-select><label class="visually-hidden" for="pig-sort">Sort pigs</label><input type="hidden" id="pig-sort" name="sort" value="<?= e($sort) ?>"><button class="filter-select-toggle" type="button" aria-haspopup="listbox" aria-expanded="false" aria-controls="pig-sort-options" data-filter-select-toggle><?= e($sortOptions[$sort]['label']) ?><i data-lucide="chevron-down" aria-hidden="true"></i></button><div class="filter-select-menu" id="pig-sort-options" role="listbox" hidden><?php foreach ($sortOptions as $value => $option): ?><button type="button" role="option" aria-selected="<?= $sort === $value ? 'true' : 'false' ?>" data-filter-option="<?= e($value) ?>"><?= e($option['label']) ?></button><?php endforeach; ?></div></div></div>
    <div class="col-12"><span class="filter-status text-muted small" data-pig-filter-status role="status" aria-live="polite"></span></div>
</form>
<?php require __DIR__ . '/_results.php'; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
