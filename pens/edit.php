<?php
require __DIR__ . '/../includes/auth.php';
require_role('admin');
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/pens.php';
require __DIR__ . '/../includes/audit.php';

$penId = (int) ($_GET['id'] ?? $_POST['pen_id'] ?? 0);
$pen = pen_summary($pdo, $penId);
if (!$pen) {
    http_response_code(404);
    exit('Pen not found.');
}

$pageTitle = 'Edit ' . $pen['display_name'];
$error = null;
$penName = $pen['pen_name'];
$penLabel = (string) $pen['pen_label'];
$capacityInput = (string) $pen['capacity'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = is_string($_POST['action'] ?? null) ? $_POST['action'] : 'save';
    try {
        $pdo->beginTransaction();
        $lockStatement = $pdo->prepare('SELECT pen_id, pen_name, pen_label, capacity, is_active FROM pens WHERE pen_id = :pen_id FOR UPDATE');
        $lockStatement->execute(['pen_id' => $penId]);
        $lockedPen = $lockStatement->fetch();
        if (!$lockedPen) {
            throw new InvalidArgumentException('This pen no longer exists.');
        }
        $occupancyStatement = $pdo->prepare("SELECT COUNT(*) FROM pigs WHERE pen_id = :pen_id AND status = 'active'");
        $occupancyStatement->execute(['pen_id' => $penId]);
        $occupancy = (int) $occupancyStatement->fetchColumn();

        if ($action === 'archive' || $action === 'reactivate') {
            if ($action === 'archive' && $occupancy > 0) {
                throw new InvalidArgumentException('Transfer all active pigs out of this pen before archiving it.');
            }
            $newActive = $action === 'reactivate';
            $update = $pdo->prepare('UPDATE pens SET is_active = :is_active WHERE pen_id = :pen_id');
            $update->execute(['is_active' => (int) $newActive, 'pen_id' => $penId]);
            $previousStatus = (bool) $lockedPen['is_active'] ? 'Active' : 'Archived';
            $currentStatus = $newActive ? 'Active' : 'Archived';
            audit_log(
                $pdo,
                ($newActive ? 'Reactivated ' : 'Archived ') . pen_display_name((string) $lockedPen['pen_name'], (string) $lockedPen['pen_label']),
                audit_snapshot(['Status' => $previousStatus]),
                audit_snapshot(['Status' => $currentStatus])
            );
            $pdo->commit();
            flash('success', pen_display_name((string) $lockedPen['pen_name'], (string) $lockedPen['pen_label']) . ($newActive ? ' was reactivated.' : ' was archived.'));
            redirect('pens/index.php');
        }

        $penNameValue = $_POST['pen_name'] ?? null;
        $penName = is_string($penNameValue) ? trim($penNameValue) : '';
        $normalizedPenName = normalize_pen_number($penName);
        $penLabelValue = $_POST['pen_label'] ?? null;
        $penLabel = is_string($penLabelValue) ? trim($penLabelValue) : '';
        $normalizedPenLabel = is_string($penLabelValue) ? normalize_pen_label($penLabelValue) : null;
        $capacityInput = trim((string) ($_POST['capacity'] ?? ''));
        $capacity = filter_var($capacityInput, FILTER_VALIDATE_INT);
        if ($normalizedPenLabel === null) {
            throw new InvalidArgumentException('Pen name must be 100 characters or fewer and cannot contain line breaks.');
        }
        $penLabel = $normalizedPenLabel;
        if ($normalizedPenName === null) {
            throw new InvalidArgumentException('Pen number must contain digits only, be greater than zero, and be 50 characters or fewer.');
        }
        $penName = $normalizedPenName;
        if ($capacity === false || $capacity < 1 || $capacity > 100000) {
            throw new InvalidArgumentException('Capacity must be a whole number between 1 and 100,000 pigs.');
        }
        if ($capacity < $occupancy) {
            throw new InvalidArgumentException("Capacity cannot be lower than the current occupancy of {$occupancy} active pigs.");
        }
        $update = $pdo->prepare(
            'UPDATE pens SET pen_name = :pen_name, pen_label = :pen_label, capacity = :capacity
             WHERE pen_id = :pen_id'
        );
        $update->execute([
            'pen_name' => $penName,
            'pen_label' => $penLabel,
            'capacity' => $capacity,
            'pen_id' => $penId,
        ]);
        $displayName = pen_display_name($penName, $penLabel);
        audit_log(
            $pdo,
            'Updated ' . $displayName,
            'Name: ' . pen_display_name((string) $lockedPen['pen_name'], (string) $lockedPen['pen_label']) . "; Capacity: {$lockedPen['capacity']}",
            'Name: ' . $displayName . "; Capacity: {$capacity}"
        );
        $pdo->commit();
        flash('success', $displayName . ' was updated.');
        redirect('pens/index.php');
    } catch (InvalidArgumentException $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $error = $exception->getMessage();
    } catch (PDOException $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('Unable to update pen: ' . $exception->getMessage());
        $error = $exception->getCode() === '23000'
            ? 'A pen with that number already exists.'
            : 'Unable to save the pen. No changes were made.';
    }
}
require __DIR__ . '/../includes/header.php';
?>
<div class="page-heading"><div><p class="eyebrow"><a class="back-button" href="index.php" aria-label="Back to pen management"><i data-lucide="arrow-left" aria-hidden="true"></i></a>Herd register</p><h2>Edit <?= e($pen['display_name']) ?></h2><p>Capacity cannot be set below the current number of active pigs.</p></div></div>
<?php if ($error): ?><div class="alert alert-danger" role="alert"><?= e($error) ?></div><?php endif; ?>
<div class="card form-card pen-form-card">
    <form method="post" class="form-stack" aria-labelledby="edit-pen-title">
        <h3 class="section-title" id="edit-pen-title">Pen details</h3>
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="pen_id" value="<?= $penId ?>">
        <div class="form-field"><label class="form-label" for="pen-name">Pen number</label><input class="form-control" id="pen-name" name="pen_name" type="text" inputmode="numeric" pattern="[0-9]+" maxlength="50" value="<?= e($penName) ?>" required><div class="form-text">Enter digits only; the display label will include “Pen”.</div></div>
        <div class="form-field"><label class="form-label" for="pen-label">Pen name <span class="text-muted fw-normal">(optional)</span></label><input class="form-control" id="pen-label" name="pen_label" type="text" maxlength="100" autocomplete="off" aria-describedby="pen-label-hint" placeholder="e.g. Farrowing" value="<?= e($penLabel) ?>"><div class="form-text" id="pen-label-hint">A descriptive name shown alongside the pen number.</div></div>
        <div class="form-field"><label class="form-label" for="pen-capacity">Capacity (pigs)</label><input class="form-control" id="pen-capacity" type="number" name="capacity" min="<?= max(1, $pen['occupancy']) ?>" max="100000" step="1" inputmode="numeric" value="<?= e($capacityInput) ?>" required><div class="form-text">Current occupancy: <?= $pen['occupancy'] ?> active pigs.</div></div>
        <div class="form-actions pen-edit-actions">
            <button class="btn btn-primary primary-action" type="submit" name="action" value="save">Save changes</button>
            <?php if ($pen['is_active']): ?>
                <button class="btn btn-danger primary-action" type="submit" name="action" value="archive"<?= $pen['occupancy'] > 0 ? ' disabled' : ' data-confirm-dialog="Archive this pen? It must have no active pigs."' ?>>Archive pen</button>
            <?php else: ?>
                <button class="btn btn-outline-secondary primary-action" type="submit" name="action" value="reactivate">Reactivate pen</button>
            <?php endif; ?>
        </div>
        <p class="section-note mb-0">Archived pens stay in transfer history and cannot receive new pigs. The pen must have no active pigs.</p>
    </form>
    <?php if (!$pen['is_active']): ?>
        <form method="post" action="delete.php" class="pen-delete-form">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="pen_id" value="<?= $penId ?>">
            <button class="btn btn-danger" type="submit" data-confirm-dialog="Permanently delete <?= e($pen['display_name']) ?>? Historical pigs assigned to it become unassigned; transfer history keeps its saved pen names. This cannot be undone." data-confirm-action="Delete permanently">Delete archived pen</button>
        </form>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
