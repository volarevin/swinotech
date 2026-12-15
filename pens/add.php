<?php
require __DIR__ . '/../includes/auth.php';
require_role('admin');
require __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/pens.php';
require __DIR__ . '/../includes/audit.php';

$pageTitle = 'Add Pen';
$error = null;
$penName = '';
$penLabel = '';
$capacityInput = '10';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $penNameValue = $_POST['pen_name'] ?? null;
    $penName = is_string($penNameValue) ? trim($penNameValue) : '';
    $normalizedPenName = normalize_pen_number($penName);
    $penLabelValue = $_POST['pen_label'] ?? null;
    $penLabel = is_string($penLabelValue) ? trim($penLabelValue) : '';
    $normalizedPenLabel = is_string($penLabelValue) ? normalize_pen_label($penLabelValue) : null;
    $validPenLabel = $normalizedPenLabel !== null;
    if ($validPenLabel) {
        $penLabel = $normalizedPenLabel;
    }
    $capacityInput = trim((string) ($_POST['capacity'] ?? ''));
    $capacity = filter_var($capacityInput, FILTER_VALIDATE_INT);

    if (!$validPenLabel) {
        $error = 'Pen name must be 100 characters or fewer and cannot contain line breaks.';
    } elseif ($normalizedPenName === null) {
        $error = 'Pen number must contain digits only, be greater than zero, and be 50 characters or fewer.';
    } elseif ($capacity === false || $capacity < 1 || $capacity > 100000) {
        $error = 'Capacity must be a whole number between 1 and 100,000 pigs.';
    } else {
        $penName = $normalizedPenName;
        try {
            $pdo->beginTransaction();
            $statement = $pdo->prepare(
                'INSERT INTO pens (pen_name, pen_label, capacity)
                 VALUES (:pen_name, :pen_label, :capacity)'
            );
            $statement->execute([
                'pen_name' => $penName,
                'pen_label' => $penLabel,
                'capacity' => $capacity,
            ]);
            $displayName = pen_display_name($penName, $penLabel);
            audit_log($pdo, 'Added ' . $displayName, null, "Capacity: {$capacity}");
            $pdo->commit();
            flash('success', $displayName . ' was added.');
            redirect('pens/index.php');
        } catch (PDOException $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log('Unable to add pen: ' . $exception->getMessage());
            $error = $exception->getCode() === '23000'
                ? 'A pen with that number already exists.'
                : 'Unable to save the pen. No changes were made.';
        }
    }
}
require __DIR__ . '/../includes/header.php';
?>
<div class="page-heading"><div><p class="eyebrow"><a class="back-button" href="index.php" aria-label="Back to pen management"><i data-lucide="arrow-left" aria-hidden="true"></i></a>Herd register</p><h2>Add pen</h2><p>Register a pen before assigning pigs to it.</p></div></div>
<?php if ($error): ?><div class="alert alert-danger" role="alert"><?= e($error) ?></div><?php endif; ?>
<div class="card form-card pen-form-card">
    <form method="post" class="form-stack" aria-labelledby="add-pen-title">
        <h3 class="section-title" id="add-pen-title">Pen details</h3>
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <div class="form-field"><label class="form-label" for="pen-name">Pen number</label><input class="form-control" id="pen-name" name="pen_name" type="text" inputmode="numeric" pattern="[0-9]+" maxlength="50" autocomplete="off" aria-describedby="pen-name-hint" placeholder="e.g. 26" value="<?= e($penName) ?>" required><div class="form-text" id="pen-name-hint">Enter digits only. SwinoTech displays it as “Pen 26” throughout the system.</div></div>
        <div class="form-field"><label class="form-label" for="pen-label">Pen name <span class="text-muted fw-normal">(optional)</span></label><input class="form-control" id="pen-label" name="pen_label" type="text" maxlength="100" autocomplete="off" aria-describedby="pen-label-hint" placeholder="e.g. Farrowing" value="<?= e($penLabel) ?>"><div class="form-text" id="pen-label-hint">A descriptive name shown alongside the pen number.</div></div>
        <div class="form-field"><label class="form-label" for="pen-capacity">Capacity (pigs)</label><input class="form-control" id="pen-capacity" type="number" name="capacity" min="1" max="100000" step="1" inputmode="numeric" value="<?= e($capacityInput) ?>" required></div>
        <div class="form-actions"><button class="btn btn-primary primary-action" type="submit">Save pen</button><a class="btn btn-outline-secondary" href="index.php">Cancel</a></div>
    </form>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
