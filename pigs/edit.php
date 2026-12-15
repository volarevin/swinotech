<?php
require __DIR__ . '/../includes/auth.php';
require_login();
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/pig-tags.php';
require_once __DIR__ . '/../includes/pens.php';
require_once __DIR__ . '/../includes/notifications.php';
notifications_ensure_schema($pdo);

$id = (int) ($_GET['id'] ?? $_POST['pig_id'] ?? 0);
$requestData = $_SERVER['REQUEST_METHOD'] === 'POST' ? $_POST : $_GET;
$returnQueryInput = is_string($requestData['return_query'] ?? null) ? $requestData['return_query'] : '';
parse_str($returnQueryInput, $returnFilters);
$returnFilters = array_intersect_key($returnFilters, array_flip(['search', 'category', 'pen', 'status', 'sort']));
foreach ($returnFilters as $filterName => $filterValue) {
    if (!is_string($filterValue)) {
        unset($returnFilters[$filterName]);
    }
}
$returnQuery = http_build_query($returnFilters);
$inventoryUrl = 'index.php' . ($returnQuery !== '' ? '?' . $returnQuery : '');
$statement = $pdo->prepare(
    'SELECT pig.*, pen.pen_name, pen.pen_label
     FROM pigs pig
     LEFT JOIN pens pen ON pen.pen_id = pig.pen_id
     WHERE pig.pig_id = :id'
);
$statement->execute(['id' => $id]);
$pig = $statement->fetch();
if (!$pig) {
    http_response_code(404);
    exit('Pig not found.');
}
if ($pig['status'] === 'sold') {
    flash('error', 'Sold pigs cannot be edited.');
    redirect('pigs/' . $inventoryUrl);
}

$pageTitle = 'Edit Pig';
$error = null;
$categories = ['boar' => 'B', 'fattener' => 'F', 'sow' => 'S', 'piglet' => 'P'];
$categoryValue = $_POST['category'] ?? $pig['category'];
$category = is_string($categoryValue) ? $categoryValue : $pig['category'];
$statusValue = $_POST['status'] ?? $pig['status'];
$status = is_string($statusValue) ? $statusValue : $pig['status'];
$tagNumberValue = $_POST['tag_number'] ?? (string) $pig['tag_sequence'];
$tagNumber = is_string($tagNumberValue) ? $tagNumberValue : '';
$penValue = $_POST['pen_id'] ?? (string) ($pig['pen_id'] ?? '');
$penIdInput = is_string($penValue) ? $penValue : '';
$penOptions = pen_summaries($pdo);
$hasAvailablePen = (bool) array_filter(
    $penOptions,
    static fn (array $pen): bool => $pen['is_active'] && $pen['available_slots'] > 0
);
$originalPenName = pen_display_name(
    $pig['pen_name'] === null ? null : (string) $pig['pen_name'],
    $pig['pen_label'] === null ? null : (string) $pig['pen_label']
);
$birthDate = $_SERVER['REQUEST_METHOD'] === 'POST'
    ? (is_string($_POST['birth_date'] ?? null) ? trim($_POST['birth_date']) : '')
    : (string) ($pig['birth_date'] ?? '');
$preserveFormInput = static function () use (&$pig): void {
    foreach (['category', 'status', 'tag_number', 'weight', 'pen_id'] as $field) {
        $value = $_POST[$field] ?? null;
        if (is_string($value)) {
            $pig[$field] = $value;
        }
    }
};

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    try {
        if (!is_string($categoryValue) || !is_string($statusValue) || !is_string($tagNumberValue)) {
            throw new InvalidArgumentException('Enter valid pig details.');
        }
        if (!is_string($category)) {
            throw new InvalidArgumentException('Choose a valid pig category.');
        }
        if (!isset($categories[$category])) {
            throw new InvalidArgumentException('Choose a valid pig category.');
        }
        $tagNumber = is_string($_POST['tag_number'] ?? null) ? trim($_POST['tag_number']) : '';
        if (!ctype_digit($tagNumber) || (int) $tagNumber < 1 || (int) $tagNumber > 999999) {
            throw new InvalidArgumentException('Tag number must be a whole number between 1 and 999999.');
        }
        if ($birthDate !== '' && !valid_pig_birth_date($birthDate)) {
            throw new InvalidArgumentException('Enter a valid birth date that is not in the future.');
        }
        if ($category === 'piglet' && $birthDate === '') {
            throw new InvalidArgumentException('Enter the piglet’s date of birth.');
        }
        $penValue = $_POST['pen_id'] ?? '';
        if (!is_string($penValue)) {
            throw new InvalidArgumentException('Choose a valid registered pen.');
        }
        $penId = filter_var(trim($penValue), FILTER_VALIDATE_INT);
        if ($penId === false || $penId < 1) {
            throw new InvalidArgumentException('Choose an active pen with available capacity.');
        }
        if (!in_array($status, ['active', 'sold', 'dead'], true)) {
            throw new InvalidArgumentException('Choose a valid pig status.');
        }
        $pdo->beginTransaction();
        $penLockStatement = $pdo->prepare('SELECT pen_id FROM pens WHERE pen_id = :pen_id FOR UPDATE');
        $penLockStatement->execute(['pen_id' => $penId]);
        if (!$penLockStatement->fetchColumn()) {
            throw new InvalidArgumentException('The selected pen no longer exists.');
        }
        $statusStatement = $pdo->prepare('SELECT status, pen_id, tag_number FROM pigs WHERE pig_id = :id FOR UPDATE');
        $statusStatement->execute(['id' => $id]);
        $currentPig = $statusStatement->fetch();
        if (!$currentPig) {
            $pdo->rollBack();
            flash('error', 'Pig not found.');
            redirect('pigs/' . $inventoryUrl);
        }
        $currentStatus = $currentPig['status'];
        if ($currentStatus === 'sold') {
            $pdo->rollBack();
            flash('error', 'Sold pigs cannot be edited.');
            redirect('pigs/' . $inventoryUrl);
        }
        $currentPenId = $currentPig['pen_id'] === null ? null : (int) $currentPig['pen_id'];
        $penChanged = $currentPenId !== $penId;
        $becameActive = $currentStatus !== 'active' && $status === 'active';
        $sourcePenName = null;
        $sourcePenLabel = null;
        if ($penChanged && $currentPenId !== null) {
            $sourcePenStatement = $pdo->prepare('SELECT pen_name, pen_label FROM pens WHERE pen_id = :pen_id');
            $sourcePenStatement->execute(['pen_id' => $currentPenId]);
            $sourcePen = $sourcePenStatement->fetch();
            if (!$sourcePen) {
                throw new InvalidArgumentException('The current pen could not be found. Reload and try again.');
            }
            $sourcePenName = (string) $sourcePen['pen_name'];
            $sourcePenLabel = (string) $sourcePen['pen_label'];
        }
        if ($penChanged) {
            $originalPenName = pen_display_name($sourcePenName, $sourcePenLabel);
        }
        if ($penChanged || $becameActive) {
            $selectedPen = pen_lock_and_validate_capacity($pdo, $penId, 1, [$id]);
        } else {
            $selectedPen = pen_summary($pdo, $penId);
            if (!$selectedPen) {
                throw new InvalidArgumentException('The assigned pen no longer exists.');
            }
        }
        $tagSequence = reserve_pig_number($pdo, (int) $tagNumber, $id);
        $tag = pig_tag($tagSequence, $category);
        $statement = $pdo->prepare(
            'UPDATE pigs
             SET tag_number = :tag, tag_sequence = :tag_sequence, category = :category,
                 weight = :weight, pen_id = :pen_id, status = :status, birth_date = :birth_date
             WHERE pig_id = :id'
        );
        try {
            $statement->execute([
                'tag' => $tag,
                'tag_sequence' => $tagSequence,
                'category' => $category,
                'weight' => (float) $_POST['weight'],
                'pen_id' => $penId,
                'status' => $status,
                'birth_date' => $birthDate !== '' ? $birthDate : null,
                'id' => $id,
            ]);
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23000') {
                throw new InvalidArgumentException('That tag number is already in use. Choose another number.');
            }
            throw $exception;
        }
        if ($penChanged) {
            $transferStatement = $pdo->prepare(
                'INSERT INTO pen_transfers
                    (pig_id, pig_tag_number, from_pen_id, from_pen_name, from_pen_label, to_pen_id, to_pen_name, to_pen_label, moved_by)
                 VALUES (:pig_id, :tag, :from_pen_id, :from_pen_name, :from_pen_label, :to_pen_id, :to_pen_name, :to_pen_label, :moved_by)'
            );
            $transferStatement->execute([
                'pig_id' => $id,
                'tag' => $currentPig['tag_number'],
                'from_pen_id' => $currentPenId,
                'from_pen_name' => $sourcePenName,
                'from_pen_label' => $sourcePenLabel,
                'to_pen_id' => $penId,
                'to_pen_name' => $selectedPen['pen_name'],
                'to_pen_label' => $selectedPen['pen_label'],
                'moved_by' => (int) $_SESSION['user_id'],
            ]);
        }
        $markedDead = $status === 'dead' && $pig['status'] !== 'dead';
        $animalLabel = $category === 'sow' ? 'Sow' : 'Pig';
        notification_publish(
            $pdo,
            $markedDead ? 'pig_dead' : 'pig_updated',
            $markedDead ? $animalLabel . ' marked dead' : $animalLabel . ' record updated',
            $tag . ' · ' . ucfirst($category) . ' · ' . number_format((float) $_POST['weight'], 2) . ' kg · ' . $selectedPen['display_name'],
            $markedDead ? 'heart-crack' : ($category === 'sow' ? 'heart-pulse' : 'piggy-bank'),
            $markedDead ? 'danger' : 'brand',
            'pigs/edit.php?id=' . $id
        );
        require __DIR__ . '/../includes/audit.php';
        audit_log($pdo, "Updated pig {$tag}", "Tag: {$pig['tag_number']}; Category: {$pig['category']}; Weight: {$pig['weight']} kg; Pen: {$originalPenName}; Status: {$pig['status']}", "Tag: {$tag}; Category: {$category}; Weight: {$_POST['weight']} kg; Pen: {$selectedPen['display_name']}; Status: {$status}");
        $pdo->commit();
        flash('success', 'Pig updated as ' . $tag . '.');
        redirect('pigs/' . $inventoryUrl);
    } catch (InvalidArgumentException $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $error = $exception->getMessage();
        $preserveFormInput();
    } catch (PDOException $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $error = $exception->getCode() === '23000' ? 'That tag number is already in use.' : 'Unable to update the pig.';
        $preserveFormInput();
    } catch (RuntimeException $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('Unable to reserve pig tag number: ' . $exception->getMessage());
        $error = 'Unable to assign a pig tag number. No changes were saved.';
    }
}
require __DIR__ . '/../includes/header.php';
?>
<div class="page-heading"><div><p class="eyebrow"><a class="back-button" href="<?= e($inventoryUrl) ?>" aria-label="Back to pig inventory" title="Back to pig inventory"><i data-lucide="arrow-left" aria-hidden="true"></i></a>Herd register</p><h2>Edit <?= e($pig['tag_number']) ?></h2><p>The tag prefix follows the selected category automatically.</p></div></div>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<div class="card form-card"><form method="post" class="form-stack">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="pig_id" value="<?= $id ?>"><input type="hidden" name="return_query" value="<?= e($returnQuery) ?>">
    <div class="form-field"><label class="form-label">Category</label><div class="filter-select compact-form-select" data-filter-select><input type="hidden" name="category" id="pig-category" value="<?= e($category) ?>"><button class="filter-select-toggle" type="button" aria-haspopup="listbox" aria-expanded="false" aria-controls="edit-pig-category-options" data-filter-select-toggle><?= e(ucfirst($category)) ?><i data-lucide="chevron-down" aria-hidden="true"></i></button><div class="filter-select-menu" id="edit-pig-category-options" role="listbox" hidden><?php foreach ($categories as $value => $prefix): ?><button type="button" role="option" aria-selected="<?= $category === $value ? 'true' : 'false' ?>" data-filter-option="<?= e($value) ?>"><?= e(ucfirst($value)) ?> (<?= $prefix ?>)</button><?php endforeach; ?></div></div></div>
    <div class="form-field"><label class="form-label" for="pig-birth-date">Date of birth <?= $category === 'piglet' ? '<span class="text-danger">*</span>' : '<span class="text-muted fw-normal">(optional)</span>' ?></label><input class="form-control" type="date" name="birth_date" id="pig-birth-date" aria-describedby="pig-birth-date-hint" value="<?= e($birthDate) ?>" max="<?= e(date('Y-m-d')) ?>" <?= $category === 'piglet' ? 'required' : '' ?>><div class="form-text" id="pig-birth-date-hint">Required for piglets so the 60-day transition reminder is accurate.</div></div>
    <div class="form-field"><label class="form-label">Tag number<div class="input-group"><span class="input-group-text" id="tag-prefix"><?= e(($categories[$category] ?? 'B') . '-') ?></span><input class="form-control" name="tag_number" id="tag-number" inputmode="numeric" pattern="[0-9]*" maxlength="6" value="<?= e($tagNumber) ?>" required></div><div class="form-text">Tag numbers are unique across categories; changing category preserves this number.</div></label></div>
    <div class="form-field"><label class="form-label">Weight (kg)<input class="form-control" type="number" step=".01" min="0" name="weight" required value="<?= e($pig['weight']) ?>"></label></div>
    <div class="form-field">
        <label class="form-label" id="pig-pen-label">Pen <span class="text-danger">*</span></label>
        <div class="filter-select pen-picker" data-filter-select>
            <input type="hidden" name="pen_id" value="<?= e($penIdInput) ?>">
            <?php $selectedPenLabel = $originalPenName !== 'Unassigned' ? $originalPenName : 'Choose a pen'; foreach ($penOptions as $option) { if ((string) $option['pen_id'] === $penIdInput) { $selectedPenLabel = $option['display_name']; break; } } ?>
            <button class="filter-select-toggle" type="button" aria-labelledby="pig-pen-label" aria-haspopup="listbox" aria-expanded="false" aria-controls="pig-pen-options" data-filter-select-toggle><span data-filter-select-label><?= e($selectedPenLabel) ?></span><i data-lucide="chevron-down" aria-hidden="true"></i></button>
            <div class="filter-select-menu pen-picker-menu" id="pig-pen-options" role="listbox" aria-labelledby="pig-pen-label" hidden>
                <?php foreach ($penOptions as $option): ?>
                    <?php $isSelected = (string) $option['pen_id'] === $penIdInput; $canChoose = $option['is_active'] && $option['available_slots'] > 0; ?>
                    <?php if ($canChoose): ?>
                        <button type="button" role="option" aria-selected="<?= $isSelected ? 'true' : 'false' ?>" data-filter-option="<?= $option['pen_id'] ?>" data-filter-label="<?= e($option['display_name']) ?>"><span><?= e($option['display_name']) ?></span><span class="pen-option-capacity<?= $option['state'] === 'almost_full' ? ' pen-option-capacity--warning' : '' ?>"><?= $option['state'] === 'almost_full' ? 'Almost full · ' : '' ?><?= $option['occupancy'] ?>/<?= $option['capacity'] ?></span></button>
                    <?php else: ?>
                        <button type="button" role="option" aria-selected="<?= $isSelected ? 'true' : 'false' ?>" aria-disabled="true" disabled><span><?= e($option['display_name']) ?><?= $isSelected ? ' · Current pen' : '' ?><?= !$option['is_active'] ? ' · Archived' : '' ?></span><span class="pen-option-capacity pen-option-capacity--danger"><?= !$option['is_active'] ? 'Archived' : 'Full' ?> · <?= $option['occupancy'] ?>/<?= $option['capacity'] ?></span></button>
                    <?php endif; ?>
                <?php endforeach; ?>
                <?php if (!$penOptions): ?><span class="pen-picker-empty">No registered pens. <a href="<?= BASE_URL ?>/pens/add.php">Add a pen</a> first.</span><?php endif; ?>
            </div>
        </div>
        <?php if (!$hasAvailablePen): ?><div class="form-text" role="status">No active pens have free capacity. <a href="<?= BASE_URL ?>/pens/index.php">Review pen capacity or add a pen</a>. Your current assignment can remain unchanged.</div><?php else: ?><div class="form-text">Full pens cannot receive another pig. Your current pen remains available for an unchanged assignment.</div><?php endif; ?>
    </div>
    <div class="form-field"><label class="form-label">Status</label><div class="filter-select compact-form-select" data-filter-select><input type="hidden" name="status" value="<?= e($status) ?>"><button class="filter-select-toggle" type="button" aria-haspopup="listbox" aria-expanded="false" aria-controls="edit-pig-status-options" data-filter-select-toggle><?= e(ucfirst($status)) ?><i data-lucide="chevron-down" aria-hidden="true"></i></button><div class="filter-select-menu" id="edit-pig-status-options" role="listbox" hidden><?php foreach (['active', 'sold', 'dead'] as $item): ?><button type="button" role="option" aria-selected="<?= $status === $item ? 'true' : 'false' ?>" data-filter-option="<?= $item ?>"><?= ucfirst($item) ?></button><?php endforeach; ?></div></div></div>
    <div class="form-actions"><button class="btn btn-primary primary-action" type="submit">Save changes</button></div>
</form></div>
<script>
const categoryInput = document.getElementById('pig-category');
const tagPrefix = document.getElementById('tag-prefix');
const tagNumber = document.getElementById('tag-number');
const birthDate = document.getElementById('pig-birth-date');
const prefixes = { boar: 'B-', fattener: 'F-', sow: 'S-', piglet: 'P-' };
categoryInput.addEventListener('change', () => {
    tagPrefix.textContent = prefixes[categoryInput.value];
    birthDate.required = categoryInput.value === 'piglet';
});
tagNumber.addEventListener('input', event => { event.target.value = event.target.value.replace(/\D/g, ''); });
</script>
<?php require __DIR__ . '/../includes/footer.php'; ?>
