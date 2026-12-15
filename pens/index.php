<?php
require __DIR__ . '/../includes/auth.php';
require_login();
require __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/pens.php';

$pageTitle = 'Pen Management';
$pens = pen_summaries($pdo);
$sort = $_GET['sort'] ?? 'name';
$sortOptions = [
    'name' => 'Pen number (low to high)',
    'occupancy_asc' => 'Occupancy (lowest first)',
    'occupancy_desc' => 'Occupancy (highest first)',
    'capacity_asc' => 'Capacity (smallest first)',
    'capacity_desc' => 'Capacity (largest first)',
];
if (!is_string($sort) || !isset($sortOptions[$sort])) {
    $sort = 'name';
}
$isAdmin = ($_SESSION['role'] ?? '') === 'admin';
usort($pens, static function (array $first, array $second) use ($sort): int {
    $comparison = match ($sort) {
        'occupancy_asc' => $first['occupancy'] <=> $second['occupancy'],
        'occupancy_desc' => $second['occupancy'] <=> $first['occupancy'],
        'capacity_asc' => $first['capacity'] <=> $second['capacity'],
        'capacity_desc' => $second['capacity'] <=> $first['capacity'],
        default => 0,
    };

    if ($comparison !== 0) {
        return $comparison;
    }

    $numberComparison = strnatcasecmp($first['pen_name'], $second['pen_name']);
    return $numberComparison !== 0 ? $numberComparison : strnatcasecmp($first['pen_label'], $second['pen_label']);
});
$activePens = array_values(array_filter($pens, static fn (array $pen): bool => $pen['is_active']));
$archivedPens = array_values(array_filter($pens, static fn (array $pen): bool => !$pen['is_active']));
$totalPenCount = $isAdmin ? count($pens) : count($activePens);
$penCounts = ['available' => 0, 'almost_full' => 0, 'full' => 0];
foreach ($activePens as $pen) {
    $penCounts[$pen['state']]++;
}

$residents = $pdo->query(
    "SELECT pig_id, tag_number, category, weight, pen_id
     FROM pigs
     WHERE status = 'active' AND pen_id IS NOT NULL
     ORDER BY tag_number"
)->fetchAll();
$residentsByPen = [];
foreach ($residents as $resident) {
    $residentsByPen[(int) $resident['pen_id']][] = $resident;
}
$unassignedPigs = $pdo->query(
    "SELECT pig_id, tag_number, category, weight
     FROM pigs
     WHERE status = 'active' AND pen_id IS NULL
     ORDER BY tag_number"
)->fetchAll();
$transferPageSize = 10;
$transferCount = (int) $pdo->query('SELECT COUNT(*) FROM pen_transfers')->fetchColumn();
$transferPageCount = max(1, (int) ceil($transferCount / $transferPageSize));
$requestedTransferPage = filter_var($_GET['transfer_page'] ?? 1, FILTER_VALIDATE_INT);
$transferPage = $requestedTransferPage === false || $requestedTransferPage < 1
    ? 1
    : min($requestedTransferPage, $transferPageCount);
$transferOffset = ($transferPage - 1) * $transferPageSize;
$recentTransfersStatement = $pdo->prepare(
    "SELECT transfer.transfer_id, transfer.pig_tag_number, transfer.moved_at,
            COALESCE(transfer.from_pen_name, source.pen_name, 'Unassigned') AS source_pen,
            COALESCE(transfer.from_pen_label, source.pen_label, '') AS source_pen_label,
            COALESCE(transfer.to_pen_name, destination.pen_name, '') AS destination_pen,
            COALESCE(transfer.to_pen_label, destination.pen_label, '') AS destination_pen_label,
            (transfer.from_pen_name IS NOT NULL AND source.pen_id IS NULL) AS source_pen_deleted,
            (transfer.to_pen_name IS NOT NULL AND destination.pen_id IS NULL) AS destination_pen_deleted,
            users.username AS moved_by
     FROM pen_transfers transfer
     LEFT JOIN pens source ON source.pen_id = transfer.from_pen_id
     LEFT JOIN pens destination ON destination.pen_id = transfer.to_pen_id
     LEFT JOIN users ON users.user_id = transfer.moved_by
     ORDER BY transfer.moved_at DESC, transfer.transfer_id DESC
     LIMIT :page_size OFFSET :page_offset"
);
$recentTransfersStatement->bindValue(':page_size', $transferPageSize, PDO::PARAM_INT);
$recentTransfersStatement->bindValue(':page_offset', $transferOffset, PDO::PARAM_INT);
$recentTransfersStatement->execute();
$recentTransfers = $recentTransfersStatement->fetchAll();
$historyPageUrl = static function (int $page) use ($sort): string {
    return 'index.php?' . http_build_query(['sort' => $sort, 'transfer_page' => $page]) . '#pen-history-title';
};
$firstTransferNumber = $transferCount > 0 ? $transferOffset + 1 : 0;
$lastTransferNumber = min($transferOffset + count($recentTransfers), $transferCount);
require __DIR__ . '/../includes/header.php';
?>
<div class="page-heading">
    <div><p class="eyebrow">Herd register</p><h2>Pen management</h2><p>Track capacity, see which pigs are housed together, and transfer animals between registered pens.</p></div>
    <?php if ($isAdmin): ?><a class="btn btn-primary primary-action" href="add.php"><i data-lucide="plus" aria-hidden="true"></i> Add pen</a><?php endif; ?>
</div>

<section class="row row-cols-2 row-cols-xl-4 g-3 mb-3 pen-stat-grid" aria-label="Pen capacity summary">
    <?php foreach ([
        [$isAdmin ? 'Total pens' : 'Active pens', $totalPenCount, 'warehouse', 'brand', $isAdmin ? 'Includes active and archived pens' : 'Excludes archived pens'],
        ['Available', $penCounts['available'], 'door-open', 'success', 'Below 80% of capacity'],
        ['Almost full', $penCounts['almost_full'], 'triangle-alert', 'warning', 'At least 80% of capacity'],
        ['Full', $penCounts['full'], 'circle-check', 'danger', 'Capacity reached'],
    ] as [$label, $count, $icon, $tone, $note]): ?>
        <div class="col">
            <article class="card stat-card dashboard-stat h-100">
                <div class="stat-top"><span class="metric-icon metric-<?= e($tone) ?>"><i data-lucide="<?= e($icon) ?>" aria-hidden="true"></i></span><span class="stat-label"><?= e($label) ?></span></div>
                <div class="stat-value"><?= number_format((int) $count) ?></div>
                <div class="stat-note"><?= e($note) ?></div>
            </article>
        </div>
    <?php endforeach; ?>
</section>

<?php if ($unassignedPigs): ?>
    <section class="card pen-unassigned-card mb-3" aria-labelledby="unassigned-pigs-title">
        <div class="pen-section-heading">
            <div><h3 class="section-title" id="unassigned-pigs-title">Active pigs without a pen</h3><p class="section-note mb-0">Assign these animals to a registered pen to include them in capacity totals.</p></div>
            <div class="d-flex align-items-center gap-2"><span class="chip chip-warning"><?= number_format(count($unassignedPigs)) ?> unassigned</span><a class="btn btn-sm btn-outline-secondary" href="transfer.php?from_pen_id=0">Assign in bulk</a></div>
        </div>
        <ul class="pen-unassigned-list">
            <?php foreach ($unassignedPigs as $pig): ?>
                <li><span><strong><?= e($pig['tag_number']) ?></strong><small><?= e(ucfirst($pig['category'])) ?> · <?= number_format((float) $pig['weight'], 2) ?> kg</small></span><a class="btn btn-sm btn-outline-secondary" href="<?= BASE_URL ?>/pigs/edit.php?id=<?= (int) $pig['pig_id'] ?>">Assign pen</a></li>
            <?php endforeach; ?>
        </ul>
    </section>
<?php endif; ?>

<div class="pen-section-heading">
    <div><h3 class="section-title">Registered pens</h3><p class="section-note mb-0">Almost full starts at 80% capacity. Only active pigs count toward occupancy<?= $isAdmin ? '; archived pens are included in the total count above.' : '.' ?></p></div>
    <form method="get" action="index.php" class="pen-sort-form" data-auto-submit-filter>
        <label class="form-label" for="pen-sort-toggle">Sort pens</label>
        <div class="filter-select pen-sort-select" data-filter-select>
            <input type="hidden" id="pen-sort" name="sort" value="<?= e($sort) ?>">
            <button class="filter-select-toggle" id="pen-sort-toggle" type="button" aria-haspopup="listbox" aria-expanded="false" aria-controls="pen-sort-options" data-filter-select-toggle>
                <span data-filter-select-label><?= e($sortOptions[$sort]) ?></span><i data-lucide="chevron-down" aria-hidden="true"></i>
            </button>
            <div class="filter-select-menu" id="pen-sort-options" role="listbox" hidden>
                <?php foreach ($sortOptions as $sortValue => $sortLabel): ?>
                    <button type="button" role="option" aria-selected="<?= $sort === $sortValue ? 'true' : 'false' ?>" data-filter-option="<?= e($sortValue) ?>" data-filter-label="<?= e($sortLabel) ?>"><span><?= e($sortLabel) ?></span></button>
                <?php endforeach; ?>
            </div>
        </div>
    </form>
</div>
<?php if (!$activePens): ?>
    <div class="card empty-state"><?= $isAdmin ? 'No active pens yet. Add a pen with a number and capacity to begin assigning pigs.' : 'There are no active pens available for transfers.' ?></div>
<?php else: ?>
    <section class="pen-card-grid" aria-label="Registered pens">
        <?php foreach ($activePens as $pen): $penResidents = $residentsByPen[$pen['pen_id']] ?? []; ?>
            <article class="card pen-card pen-card--<?= e($pen['state']) ?>">
                <div class="pen-card-heading">
                    <span class="metric-icon metric-<?= $pen['state'] === 'full' ? 'danger' : ($pen['state'] === 'almost_full' ? 'warning' : 'brand') ?>"><i data-lucide="warehouse" aria-hidden="true"></i></span>
                    <div class="pen-card-name"><h4><?= e($pen['display_name']) ?></h4><span class="chip chip-<?= $pen['state'] === 'full' ? 'danger' : ($pen['state'] === 'almost_full' ? 'warning' : 'success') ?>"><?= e($pen['state'] === 'almost_full' ? 'Almost full' : ucfirst($pen['state'])) ?></span></div>
                </div>
                <div class="pen-occupancy-summary"><strong><?= $pen['occupancy'] ?> <span>/ <?= $pen['capacity'] ?></span></strong><span>active pigs</span></div>
                <div class="pen-capacity-meter" role="progressbar" aria-label="<?= e($pen['display_name']) ?> occupancy" aria-valuemin="0" aria-valuemax="<?= $pen['capacity'] ?>" aria-valuenow="<?= $pen['occupancy'] ?>" aria-valuetext="<?= $pen['occupancy'] ?> of <?= $pen['capacity'] ?> spaces occupied">
                    <span class="pen-capacity-meter-fill pen-capacity-meter-fill--<?= e($pen['state']) ?>" style="width: <?= $pen['occupancy_percent'] ?>%"></span>
                </div>
                <p class="pen-capacity-note"><?= $pen['available_slots'] ?> <?= $pen['available_slots'] === 1 ? 'space' : 'spaces' ?> available</p>
                <?php if ($penResidents): ?>
                    <ul class="pen-residents-list" aria-label="Pigs in <?= e($pen['display_name']) ?>">
                        <?php foreach ($penResidents as $pig): ?>
                            <li><a href="<?= BASE_URL ?>/pigs/edit.php?id=<?= (int) $pig['pig_id'] ?>"><strong><?= e($pig['tag_number']) ?></strong><span><?= e(ucfirst($pig['category'])) ?> · <?= number_format((float) $pig['weight'], 2) ?> kg</span></a></li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <div class="pen-empty-state"><i data-lucide="piggy-bank" aria-hidden="true"></i><span>This pen is empty.</span></div>
                <?php endif; ?>
                <footer class="pen-card-footer">
                    <a class="btn btn-outline-secondary btn-sm pen-transfer-link" href="transfer.php?from_pen_id=<?= $pen['pen_id'] ?>"><i data-lucide="move-right" aria-hidden="true"></i> Transfer pigs</a>
                    <?php if ($isAdmin): ?><a class="btn btn-outline-secondary btn-sm pen-edit-link" href="edit.php?id=<?= $pen['pen_id'] ?>" aria-label="Edit pen <?= e($pen['display_name']) ?>"><i data-lucide="pencil" aria-hidden="true"></i> Edit pen</a><?php endif; ?>
                </footer>
            </article>
        <?php endforeach; ?>
    </section>
<?php endif; ?>

<?php if ($isAdmin && $archivedPens): ?>
    <details class="pen-archive-section">
        <summary>Archived pens <span class="chip chip-neutral"><?= count($archivedPens) ?></span></summary>
        <ul>
            <?php foreach ($archivedPens as $pen): ?>
                <li><span><strong><?= e($pen['display_name']) ?></strong><small><?= $pen['occupancy'] ?> active pigs · capacity <?= $pen['capacity'] ?></small></span><a class="btn btn-sm btn-outline-secondary" href="edit.php?id=<?= $pen['pen_id'] ?>">View / reactivate</a></li>
            <?php endforeach; ?>
        </ul>
    </details>
<?php endif; ?>

    <section class="card pen-history-card mt-3" aria-labelledby="pen-history-title">
        <div class="pen-section-heading">
            <div><h3 class="section-title" id="pen-history-title">Recent transfers</h3><p class="section-note mb-0">Showing <?= $firstTransferNumber ?>–<?= $lastTransferNumber ?> of <?= number_format($transferCount) ?> recorded changes.</p></div>
            <?php if ($isAdmin && $transferCount > 0): ?>
                <form method="post" action="delete-transfers.php">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="clear">
                    <input type="hidden" name="sort" value="<?= e($sort) ?>">
                    <button class="btn btn-sm btn-outline-danger" type="submit" data-confirm-dialog="Permanently delete all <?= number_format($transferCount) ?> transfer logs? This cannot be undone." data-confirm-action="Delete all logs"><i data-lucide="trash-2" aria-hidden="true"></i> Clear history</button>
                </form>
            <?php endif; ?>
        </div>
        <div class="table-shell pen-history-table" id="pen-history-table">
            <table class="table table-hover align-middle">
                <caption class="visually-hidden">Recent pen transfer history</caption>
                <thead><tr><th scope="col">Pig</th><th scope="col">From</th><th scope="col">To</th><th scope="col">Moved by</th><th scope="col">Date</th><?php if ($isAdmin): ?><th scope="col">Actions</th><?php endif; ?></tr></thead>
                <tbody>
                    <?php foreach ($recentTransfers as $transfer): ?>
                        <tr>
                            <th scope="row"><?= e($transfer['pig_tag_number']) ?></th>
                            <?php foreach (['source', 'destination'] as $side): ?>
                                <?php
                                $penLabel = pen_display_name(
                                    (string) $transfer[$side . '_pen'],
                                    (string) $transfer[$side . '_pen_label']
                                );
                                $deletedKey = $side . '_pen_deleted';
                                ?>
                                <td><?php if ((bool) $transfer[$deletedKey]): ?><span class="pen-history-deleted"><?= e($penLabel) ?><span>Deleted</span></span><?php else: ?><?= e($penLabel) ?><?php endif; ?></td>
                            <?php endforeach; ?>
                            <td><?= e($transfer['moved_by'] ?? 'Account removed') ?></td>
                            <td><?= e(date('M j, Y g:i a', strtotime($transfer['moved_at']))) ?></td>
                            <?php if ($isAdmin): ?>
                                <td>
                                    <form method="post" action="delete-transfers.php" class="pen-history-delete-form">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="transfer_id" value="<?= (int) $transfer['transfer_id'] ?>">
                                        <input type="hidden" name="transfer_page" value="<?= $transferPage ?>">
                                        <input type="hidden" name="sort" value="<?= e($sort) ?>">
                                        <button class="icon-button text-danger" type="submit" aria-label="Delete transfer log for <?= e($transfer['pig_tag_number']) ?>" data-confirm-dialog="Permanently delete the transfer log for <?= e($transfer['pig_tag_number']) ?>? This cannot be undone." data-confirm-action="Delete log"><i data-lucide="trash-2" aria-hidden="true"></i></button>
                                    </form>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$recentTransfers): ?><tr><td colspan="<?= $isAdmin ? 6 : 5 ?>" class="text-center text-muted">No transfer logs have been recorded.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
        <nav class="table-pagination pen-history-pagination" aria-label="Transfer history pages">
            <?php if ($transferPage > 1): ?>
                <a class="btn btn-sm btn-outline-secondary table-page-button" href="<?= e($historyPageUrl($transferPage - 1)) ?>" aria-controls="pen-history-table" aria-label="Previous transfer logs">
                    <i data-lucide="chevron-left" aria-hidden="true"></i><span>Previous</span>
                </a>
            <?php else: ?>
                <span class="btn btn-sm btn-outline-secondary table-page-button disabled" aria-disabled="true">
                    <i data-lucide="chevron-left" aria-hidden="true"></i><span>Previous</span>
                </span>
            <?php endif; ?>
            <span class="table-pagination-status" role="status" aria-live="polite" aria-atomic="true" tabindex="-1">Showing <?= $firstTransferNumber ?>–<?= $lastTransferNumber ?> of <?= number_format($transferCount) ?></span>
            <?php if ($transferPage < $transferPageCount): ?>
                <a class="btn btn-sm btn-outline-secondary table-page-button" href="<?= e($historyPageUrl($transferPage + 1)) ?>" aria-controls="pen-history-table" aria-label="Next transfer logs">
                    <span>Next</span><i data-lucide="chevron-right" aria-hidden="true"></i>
                </a>
            <?php else: ?>
                <span class="btn btn-sm btn-outline-secondary table-page-button disabled" aria-disabled="true">
                    <span>Next</span><i data-lucide="chevron-right" aria-hidden="true"></i>
                </span>
            <?php endif; ?>
        </nav>
    </section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
