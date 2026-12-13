<?php
require __DIR__ . '/../includes/auth.php';
require_login();
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/pig-tags.php';
require_once __DIR__ . '/../includes/notifications.php';
notifications_ensure_schema($pdo);

$pageTitle = 'Add Pig';
$error = null;
$categories = ['boar' => 'B', 'fattener' => 'F', 'sow' => 'S', 'piglet' => 'P'];
$categoryValue = $_POST['category'] ?? 'boar';
$category = is_string($categoryValue) ? $categoryValue : '';
$numberValue = $_POST['tag_number'] ?? '';
$number = is_string($numberValue) ? trim($numberValue) : '';
$statusValue = $_POST['status'] ?? 'active';
$formStatus = is_string($statusValue) ? $statusValue : 'active';
$weightValue = $_POST['weight'] ?? '';
$weightInput = is_string($weightValue) ? $weightValue : '';
$birthDate = $_SERVER['REQUEST_METHOD'] === 'POST'
    ? (is_string($_POST['birth_date'] ?? null) ? trim($_POST['birth_date']) : '')
    : date('Y-m-d');
$penValue = $_POST['pen_number'] ?? '1';
$penNumber = is_string($penValue) ? trim($penValue) : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    try {
        if (!is_string($categoryValue) || !is_string($numberValue) || !is_string($penValue)
            || !is_string($statusValue) || !is_string($weightValue)) {
            throw new InvalidArgumentException('Enter valid pig details.');
        }
        if (!isset($categories[$category])) {
            throw new InvalidArgumentException('Choose a valid pig category.');
        }
        $status = $statusValue;
        if (!in_array($status, ['active', 'sold', 'dead'], true)) {
            throw new InvalidArgumentException('Choose a valid pig status.');
        }
        if ($number !== '' && (!ctype_digit($number) || (int) $number < 1 || (int) $number > 999999)) {
            throw new InvalidArgumentException('Tag number must be a whole number between 1 and 999999.');
        }
        if ($birthDate !== '' && !valid_pig_birth_date($birthDate)) {
            throw new InvalidArgumentException('Enter a valid birth date that is not in the future.');
        }
        if ($category === 'piglet' && $birthDate === '') {
            throw new InvalidArgumentException("Enter the piglet's date of birth.");
        }
        if ($penNumber === '') {
            throw new InvalidArgumentException('Pen number is required.');
        }
        $penDigits = preg_replace('/^pen[\s-]*/i', '', $penNumber);
        if ($penNumber !== '' && !preg_match('/^\d+$/', (string) $penDigits)) {
            throw new InvalidArgumentException('Pen number must contain digits only, such as 1 or 12.');
        }
        $pdo->beginTransaction();
        $tagNumber = reserve_pig_number($pdo, $number === '' ? null : (int) $number);
        $tag = pig_tag($tagNumber, $category);
        $statement = $pdo->prepare(
            'INSERT INTO pigs (tag_number, tag_sequence, category, weight, pen_number, status, birth_date)
             VALUES (:tag, :tag_sequence, :category, :weight, :pen, :status, :birth_date)'
        );
        $statement->execute([
            'tag' => $tag,
            'tag_sequence' => $tagNumber,
            'category' => $category,
            'weight' => (float) $_POST['weight'],
            'pen' => $penNumber === '' ? null : 'Pen ' . (int) $penDigits,
            'status' => $status,
            'birth_date' => $birthDate !== '' ? $birthDate : null,
        ]);
        $pigId = (int) $pdo->lastInsertId();
        $animalLabel = $category === 'sow' ? 'Sow' : 'Pig';
        notification_publish(
            $pdo,
            'pig_added',
            $animalLabel . ' added to herd',
            $tag . ' · ' . ucfirst($category) . ' · ' . number_format((float) $_POST['weight'], 2) . ' kg · ' . ($penNumber === '' ? 'No pen' : 'Pen ' . (int) $penDigits),
            $category === 'sow' ? 'heart-pulse' : 'piggy-bank',
            'brand',
            'pigs/edit.php?id=' . $pigId
        );
        require __DIR__ . '/../includes/audit.php';
        audit_log($pdo, "Added pig {$tag} ({$category})");
        $pdo->commit();
        flash('success', 'Pig ' . $tag . ' added to the herd register.');
        redirect('pigs/index.php');
    } catch (InvalidArgumentException $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $error = $exception->getMessage();
    } catch (PDOException $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $error = match ($exception->getCode()) {
            '23000' => 'That tag number is already in use. Leave the number blank or choose another number.',
            '01000' => 'The database does not allow this pig category yet. Run database/add-piglet-category.sql, then try again.',
            default => 'Unable to save the pig: ' . $exception->getMessage(),
        };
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
<div class="page-heading"><div><p class="eyebrow"><a class="back-button" href="index.php" aria-label="Back to pig inventory" title="Back to pig inventory"><i data-lucide="arrow-left" aria-hidden="true"></i></a>Herd register</p><h2>Add pig</h2><p>Choose a category and enter only the numeric part of the tag. Leave it blank to generate the next number automatically.</p></div></div>
<?php if ($error): ?><div class="alert alert-danger" role="alert"><?= e($error) ?></div><?php endif; ?>
<div class="card form-card"><form method="post" class="form-stack">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <div class="form-field"><label class="form-label">Category</label><div class="filter-select compact-form-select" data-filter-select><input type="hidden" name="category" id="pig-category" value="<?= e($category) ?>"><button class="filter-select-toggle" type="button" aria-haspopup="listbox" aria-expanded="false" aria-controls="pig-category-options" data-filter-select-toggle><?= e(ucfirst($category)) ?><i data-lucide="chevron-down" aria-hidden="true"></i></button><div class="filter-select-menu" id="pig-category-options" role="listbox" hidden><?php foreach ($categories as $value => $prefix): ?><button type="button" role="option" aria-selected="<?= $category === $value ? 'true' : 'false' ?>" data-filter-option="<?= e($value) ?>"><?= e(ucfirst($value)) ?> (<?= $prefix ?>)</button><?php endforeach; ?></div></div></div>
    <div class="form-field"><label class="form-label" for="pig-birth-date">Date of birth <?= $category === 'piglet' ? '<span class="text-danger">*</span>' : '<span class="text-muted fw-normal">(optional)</span>' ?></label><input class="form-control" type="date" name="birth_date" id="pig-birth-date" aria-describedby="pig-birth-date-hint" value="<?= e($birthDate) ?>" max="<?= e(date('Y-m-d')) ?>" <?= $category === 'piglet' ? 'required' : '' ?>><div class="form-text" id="pig-birth-date-hint">Required for piglets so the 60-day transition reminder is accurate.</div></div>
    <div class="form-field"><label class="form-label">Tag number <span class="text-muted fw-normal">(optional)</span><div class="input-group"><span class="input-group-text" id="tag-prefix"><?= e(($categories[$category] ?? 'B') . '-') ?></span><input class="form-control" name="tag_number" id="tag-number" inputmode="numeric" pattern="[0-9]*" maxlength="6" placeholder="Auto" value="<?= e($number) ?>"></div><div class="form-text">The number is unique across all categories. Example: <strong id="tag-preview"><?= e(($categories[$category] ?? 'B') . '-' . ($number !== '' ? str_pad($number, 3, '0', STR_PAD_LEFT) : 'Auto-assigned')) ?></strong>.</div></label></div>
    <div class="form-field"><label class="form-label">Weight (kg)<input class="form-control" type="number" step=".01" min="0" name="weight" required value="<?= e($weightInput) ?>"></label></div>
    <div class="form-field"><label class="form-label">Pen number <span class="text-danger">*</span><div class="input-group"><span class="input-group-text">Pen</span><input class="form-control" name="pen_number" id="pen-number" inputmode="numeric" pattern="[0-9]+" placeholder="1" value="<?= e(preg_replace('/^pen[\s-]*/i', '', $penNumber)) ?>" required></div><div class="form-text">Enter only the number, for example <strong>1</strong>.</div></label></div>
    <div class="form-field"><label class="form-label">Status</label><div class="filter-select compact-form-select" data-filter-select><input type="hidden" name="status" value="<?= e($formStatus) ?>"><button class="filter-select-toggle" type="button" aria-haspopup="listbox" aria-expanded="false" aria-controls="pig-status-options" data-filter-select-toggle><?= e(ucfirst($formStatus)) ?><i data-lucide="chevron-down" aria-hidden="true"></i></button><div class="filter-select-menu" id="pig-status-options" role="listbox" hidden><?php foreach (['active', 'sold', 'dead'] as $status): ?><button type="button" role="option" aria-selected="<?= $formStatus === $status ? 'true' : 'false' ?>" data-filter-option="<?= $status ?>"><?= ucfirst($status) ?></button><?php endforeach; ?></div></div></div>
    <div class="form-actions"><button class="btn btn-primary primary-action" type="submit">Save pig</button></div>
</form></div>
<script>
(() => {
    const category = document.getElementById('pig-category');
    const number = document.getElementById('tag-number');
    const prefix = document.getElementById('tag-prefix');
    const preview = document.getElementById('tag-preview');
    const birthDate = document.getElementById('pig-birth-date');
    const prefixes = { boar: 'B', fattener: 'F', sow: 'S', piglet: 'P' };
    const update = () => {
        const value = number.value.replace(/\D/g, '');
        number.value = value;
        const tagPrefix = prefixes[category.value] || 'B';
        prefix.textContent = `${tagPrefix}-`;
        preview.textContent = `${tagPrefix}-${value ? value.padStart(3, '0') : 'Auto-assigned'}`;
        birthDate.required = category.value === 'piglet';
    };
    category.addEventListener('change', update);
    number.addEventListener('input', update);
    const pen = document.getElementById('pen-number');
    pen.addEventListener('input', () => { pen.value = pen.value.replace(/\D/g, ''); });
    update();
})();
</script>
<?php require __DIR__ . '/../includes/footer.php'; ?>
