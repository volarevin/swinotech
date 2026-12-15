<?php
require __DIR__ . '/../includes/auth.php';
require_login();
require __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/pens.php';
require_once __DIR__ . '/../includes/notifications.php';
notifications_ensure_schema($pdo);

$id = (int) ($_GET['id'] ?? $_POST['sow_record_id'] ?? 0);
$statement = $pdo->prepare(
    'SELECT s.*, p.tag_number, p.pen_id, pen.pen_name, pen.pen_label
     FROM sow_records s
     JOIN pigs p ON p.pig_id = s.pig_id
     LEFT JOIN pens pen ON pen.pen_id = p.pen_id
     WHERE s.sow_record_id = :id'
);
$statement->execute(['id' => $id]);
$record = $statement->fetch();
if (!$record) {
    http_response_code(404);
    exit('Record not found.');
}

$sowPenSummary = $record['pen_id'] === null ? null : pen_summary($pdo, (int) $record['pen_id']);
$storedPigletRows = $_SESSION['farrowing_piglet_rows'] ?? null;
unset($_SESSION['farrowing_piglet_rows']);
$farrowingRows = [];
if (
    is_array($storedPigletRows)
    && is_array($storedPigletRows['weights'] ?? null)
) {
    $storedWeights = array_values($storedPigletRows['weights']);
    $rowCount = max(1, min(100, count($storedWeights)));
    for ($index = 0; $index < $rowCount; $index++) {
        $farrowingRows[] = [
            'weight' => is_scalar($storedWeights[$index] ?? null) ? (string) $storedWeights[$index] : '',
        ];
    }
} else {
    $farrowingRows[] = ['weight' => ''];
}

$pageTitle = 'Edit mating';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $matingDate = trim((string) ($_POST['mating_date'] ?? ''));
    if ($matingDate === '') {
        flash('error', 'Mating date is required.');
        redirect('sows/edit.php?id=' . $id);
    }
    try {
        $pdo->beginTransaction();
        $statement = $pdo->prepare('UPDATE sow_records SET mating_date = :mating_date, expected_farrowing_date = DATE_ADD(:expected_date, INTERVAL 114 DAY) WHERE sow_record_id = :id');
        $statement->execute(['mating_date' => $matingDate, 'expected_date' => $matingDate, 'id' => $id]);
        $expectedDate = (new DateTimeImmutable($matingDate))->modify('+114 days')->format('Y-m-d');
        notification_publish(
            $pdo,
            'sow_updated',
            'Sow breeding record updated',
            $record['tag_number'] . ' · Mated ' . date('M j, Y', strtotime($matingDate)) . ' · Due ' . date('M j, Y', strtotime($expectedDate)),
            'calendar-days',
            'brand',
            'sows/edit.php?id=' . $id
        );
        require __DIR__ . '/../includes/audit.php';
        audit_log($pdo, "Updated sow record #{$id} for {$record['tag_number']}", "Mating: {$record['mating_date']}; Expected: {$record['expected_farrowing_date']}", "Mating: {$matingDate}; Expected: {$expectedDate}");
        $pdo->commit();
        flash('success', 'Gestation dates updated.');
        redirect('sows/index.php');
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('Unable to update sow record and notification: ' . $exception->getMessage());
        flash('error', 'Unable to update the gestation dates. No changes were saved.');
        redirect('sows/edit.php?id=' . $id);
    }
}
require __DIR__ . '/../includes/header.php';
?>
<div class="page-heading"><div><p class="eyebrow"><a class="back-button" href="index.php" aria-label="Back to sow tracker" title="Back to sow tracker"><i data-lucide="arrow-left" aria-hidden="true"></i></a>Breeding operations</p><h2>Edit <?= e($record['tag_number']) ?></h2><p>Update the mating date or record the outcome of this breeding cycle.</p></div></div>
<div class="card form-card mb-3">
    <h3 class="section-title">Mating details</h3>
    <form method="post" class="form-stack">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="sow_record_id" value="<?= $id ?>">
        <div class="form-field"><label class="form-label">Mating date<input class="form-control" type="date" name="mating_date" value="<?= e($record['mating_date']) ?>" required></label></div>
        <div class="form-actions"><button class="btn btn-primary primary-action" type="submit">Save changes</button></div>
    </form>
</div>
<?php if ($record['status'] === 'pregnant'): ?>
<div class="card form-card">
    <h3 class="section-title" id="farrowing-outcome-title">Record breeding outcome</h3>
    <p class="section-note mb-3">Add one row for each piglet. The whole litter is checked against pen capacity before anything is saved. Failed cycles do not create piglet records.</p>
    <?php if ($record['pen_id'] === null): ?>
        <div class="alert alert-warning" role="alert">Assign the sow to an active pen before recording the farrowing. Piglets must be housed in the same pen as the sow.</div>
    <?php elseif ($sowPenSummary === null): ?>
        <div class="alert alert-warning" role="alert">The sow's pen could not be found. Assign her to an active pen before recording the litter.</div>
    <?php elseif (!$sowPenSummary['is_active']): ?>
        <div class="alert alert-warning" role="alert">The sow's pen is archived and cannot receive piglets. Move her to an active pen before recording the litter.</div>
    <?php elseif ($sowPenSummary['available_slots'] === 0): ?>
        <div class="alert alert-warning" role="alert"><?= e($sowPenSummary['display_name']) ?> is full. Manage capacity in <a href="<?= BASE_URL ?>/pens/index.php">Pen Management</a> to continue.</div>
    <?php else: ?>
        <div class="alert alert-info" role="status">Current pen: <strong><?= e($sowPenSummary['display_name']) ?></strong> · <?= $sowPenSummary['occupancy'] ?>/<?= $sowPenSummary['capacity'] ?> capacity</div>
    <?php endif; ?>
    <div class="form-stack">
        <form method="post" action="update-status.php" id="farrowed-form" aria-labelledby="farrowing-outcome-title">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="sow_record_id" value="<?= $id ?>">
            <input type="hidden" name="new_status" value="farrowed">
            <div class="piglet-rows" id="piglet-rows">
                <?php foreach ($farrowingRows as $index => $piglet): $number = $index + 1; ?>
                    <fieldset class="sale-line piglet-line" data-piglet-row>
                        <legend class="visually-hidden">Piglet <?= $number ?></legend>
                        <div class="form-field">
                            <label class="form-label" for="piglet-weight-<?= $number ?>">Starting weight (kg)</label>
                            <input class="form-control" id="piglet-weight-<?= $number ?>" type="number" name="piglet_weight[]" min=".01" max="99999999.99" step=".01" required value="<?= e($piglet['weight']) ?>">
                        </div>
                        <button class="btn btn-light remove-line remove-piglet" type="button" aria-label="Remove piglet <?= $number ?>">Remove</button>
                    </fieldset>
                <?php endforeach; ?>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-3 mt-2">
                <button class="btn btn-outline-secondary btn-sm" id="add-piglet" type="button">+ Add piglet</button>
                <span class="form-text m-0" id="piglet-count" role="status" aria-live="polite"></span>
            </div>
        </form>
        <div class="form-actions">
            <button class="btn btn-success primary-action" id="farrowed-button" form="farrowed-form" type="submit">Farrowed</button>
            <form method="post" action="update-status.php">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="sow_record_id" value="<?= $id ?>">
                <input type="hidden" name="new_status" value="failed">
                <input type="hidden" name="piglets_born" value="0">
                <button class="btn btn-danger primary-action" type="submit">Mark failed</button>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>
<?php if ($record['status'] === 'pregnant'): ?>
<script>
(() => {
    const rows = document.getElementById('piglet-rows');
    const addButton = document.getElementById('add-piglet');
    const countLabel = document.getElementById('piglet-count');
    const updateRows = () => {
        const pigletRows = [...rows.querySelectorAll('[data-piglet-row]')];
        pigletRows.forEach((row, index) => {
            const number = index + 1;
            row.querySelector('legend').textContent = `Piglet ${number}`;
            row.querySelector('label[for^="piglet-weight-"]').htmlFor = `piglet-weight-${number}`;
            row.querySelector('input[name="piglet_weight[]"]').id = `piglet-weight-${number}`;
            const removeButton = row.querySelector('.remove-piglet');
            removeButton.setAttribute('aria-label', `Remove piglet ${number}`);
            removeButton.disabled = pigletRows.length === 1;
        });
        countLabel.textContent = `${pigletRows.length} piglet${pigletRows.length === 1 ? '' : 's'} will be recorded.`;
        addButton.disabled = pigletRows.length >= 100;
    };

    addButton.addEventListener('click', () => {
        const row = rows.querySelector('[data-piglet-row]').cloneNode(true);
        row.querySelector('input[name="piglet_weight[]"]').value = '';
        rows.appendChild(row);
        updateRows();
    });
    rows.addEventListener('click', event => {
        const removeButton = event.target.closest('.remove-piglet');
        if (!removeButton || rows.querySelectorAll('[data-piglet-row]').length === 1) return;
        removeButton.closest('[data-piglet-row]').remove();
        updateRows();
    });
    updateRows();
})();
</script>
<?php endif; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
