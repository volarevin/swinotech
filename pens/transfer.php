<?php
require __DIR__ . '/../includes/auth.php';
require_login();
require __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/pens.php';
require_once __DIR__ . '/../includes/audit.php';

$sourceValue = $_GET['from_pen_id'] ?? $_POST['from_pen_id'] ?? '0';
$fromPenId = filter_var($sourceValue, FILTER_VALIDATE_INT);
if ($fromPenId === false || $fromPenId < 0) {
    http_response_code(404);
    exit('Source pen not found.');
}
$fromPen = $fromPenId > 0 ? pen_summary($pdo, $fromPenId) : null;
if ($fromPenId > 0 && (!$fromPen || !$fromPen['is_active'])) {
    http_response_code(404);
    exit('Active source pen not found.');
}

$pageTitle = 'Transfer Pigs';
$error = null;
$selectedPigIds = [];
$selectedDestination = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $postedSourceId = filter_var($_POST['from_pen_id'] ?? null, FILTER_VALIDATE_INT);
    $rawPigIds = $_POST['pig_ids'] ?? [];
    $selectedDestination = filter_var($_POST['to_pen_id'] ?? null, FILTER_VALIDATE_INT) ?: 0;
    if ($postedSourceId === false || $postedSourceId !== $fromPenId) {
        $error = 'The source pen is invalid. Reload this page and try again.';
    } elseif (!is_array($rawPigIds) || !$rawPigIds) {
        $error = 'Select at least one active pig to transfer.';
    } else {
        foreach ($rawPigIds as $rawPigId) {
            $pigId = filter_var($rawPigId, FILTER_VALIDATE_INT);
            if ($pigId === false || $pigId < 1) {
                $error = 'One or more selected pigs are invalid.';
                break;
            }
            $selectedPigIds[] = $pigId;
        }
        $selectedPigIds = array_values(array_unique($selectedPigIds));
        if (!$error && !$selectedDestination) {
            $error = 'Choose a destination pen.';
        }
        if (!$error && $selectedDestination === $fromPenId) {
            $error = 'Choose a different destination pen.';
        }
    }

    if (!$error) {
        try {
            $pdo->beginTransaction();
            $lockIds = array_values(array_filter(array_unique([$fromPenId, $selectedDestination])));
            sort($lockIds, SORT_NUMERIC);
            if ($lockIds) {
                $lockPlaceholders = [];
                $lockParameters = [];
                foreach ($lockIds as $index => $lockId) {
                    $key = 'pen_' . $index;
                    $lockPlaceholders[] = ':' . $key;
                    $lockParameters[$key] = $lockId;
                }
                $lockPens = $pdo->prepare(
                    'SELECT pen_id, pen_name, pen_label, is_active FROM pens
                     WHERE pen_id IN (' . implode(', ', $lockPlaceholders) . ')
                     ORDER BY pen_id FOR UPDATE'
                );
                $lockPens->execute($lockParameters);
                $lockedPens = [];
                foreach ($lockPens->fetchAll() as $lockedPen) {
                    $lockedPens[(int) $lockedPen['pen_id']] = $lockedPen;
                }
                if ($fromPenId > 0 && (!isset($lockedPens[$fromPenId]) || !(bool) $lockedPens[$fromPenId]['is_active'])) {
                    throw new InvalidArgumentException('The source pen is no longer active.');
                }
            }

            $pigPlaceholders = [];
            $pigParameters = [];
            foreach ($selectedPigIds as $index => $pigId) {
                $key = 'pig_' . $index;
                $pigPlaceholders[] = ':' . $key;
                $pigParameters[$key] = $pigId;
            }
            $pigRows = $pdo->prepare(
                'SELECT pig_id, tag_number, pen_id, status
                 FROM pigs
                 WHERE pig_id IN (' . implode(', ', $pigPlaceholders) . ')
                 ORDER BY pig_id FOR UPDATE'
            );
            $pigRows->execute($pigParameters);
            $pigs = $pigRows->fetchAll();
            if (count($pigs) !== count($selectedPigIds)) {
                throw new InvalidArgumentException('One or more selected pigs no longer exist.');
            }
            foreach ($pigs as $pig) {
                $correctSource = $fromPenId === 0
                    ? $pig['pen_id'] === null
                    : (int) $pig['pen_id'] === $fromPenId;
                if ($pig['status'] !== 'active' || !$correctSource) {
                    throw new InvalidArgumentException('The selected pigs changed location or status. Review the list and try again.');
                }
            }

            $destination = pen_lock_and_validate_capacity($pdo, $selectedDestination, count($pigs));
            $updatePig = $pdo->prepare('UPDATE pigs SET pen_id = :pen_id WHERE pig_id = :pig_id AND status = \'active\'');
            $insertTransfer = $pdo->prepare(
                'INSERT INTO pen_transfers
                    (pig_id, pig_tag_number, from_pen_id, from_pen_name, from_pen_label, to_pen_id, to_pen_name, to_pen_label, moved_by)
                 VALUES (:pig_id, :tag, :from_pen_id, :from_pen_name, :from_pen_label, :to_pen_id, :to_pen_name, :to_pen_label, :moved_by)'
            );
            foreach ($pigs as $pig) {
                $updatePig->execute(['pen_id' => $selectedDestination, 'pig_id' => $pig['pig_id']]);
                if ($updatePig->rowCount() !== 1) {
                    throw new RuntimeException('A selected pig could not be moved.');
                }
                $insertTransfer->execute([
                    'pig_id' => $pig['pig_id'],
                    'tag' => $pig['tag_number'],
                    'from_pen_id' => $fromPenId > 0 ? $fromPenId : null,
                    'from_pen_name' => $fromPenId > 0 ? $lockedPens[$fromPenId]['pen_name'] : null,
                    'from_pen_label' => $fromPenId > 0 ? $lockedPens[$fromPenId]['pen_label'] : null,
                    'to_pen_id' => $selectedDestination,
                    'to_pen_name' => $destination['pen_name'],
                    'to_pen_label' => $destination['pen_label'],
                    'moved_by' => (int) $_SESSION['user_id'],
                ]);
            }
            $sourceLabel = $fromPenId > 0
                ? pen_display_name((string) $lockedPens[$fromPenId]['pen_name'], (string) $lockedPens[$fromPenId]['pen_label'])
                : 'Unassigned';
            $pigTags = implode(', ', array_column($pigs, 'tag_number'));
            audit_log(
                $pdo,
                'Transferred ' . count($pigs) . ' pig' . (count($pigs) === 1 ? '' : 's') . " from {$sourceLabel} to {$destination['display_name']}",
                audit_snapshot(['Pen' => $sourceLabel, 'Pigs' => $pigTags]),
                audit_snapshot(['Pen' => $destination['display_name'], 'Pigs' => $pigTags])
            );
            $pdo->commit();
            flash('success', count($pigs) . ' pig' . (count($pigs) === 1 ? ' was' : 's were') . ' transferred to ' . $destination['display_name'] . '.');
            redirect('pens/index.php');
        } catch (InvalidArgumentException $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $error = $exception->getMessage();
        } catch (PDOException | RuntimeException $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log('Unable to transfer pigs between pens: ' . $exception->getMessage());
            $error = 'The transfer could not be completed. No changes were saved.';
        }
    }
}

$sourceCondition = $fromPenId > 0 ? 'pen_id = :pen_id' : 'pen_id IS NULL';
$pigStatement = $pdo->prepare(
    "SELECT pig_id, tag_number, category, weight
     FROM pigs
     WHERE status = 'active' AND {$sourceCondition}
     ORDER BY tag_number"
);
if ($fromPenId > 0) {
    $pigStatement->execute(['pen_id' => $fromPenId]);
} else {
    $pigStatement->execute();
}
$sourcePigs = $pigStatement->fetchAll();
$allPens = pen_summaries($pdo);
$availablePens = array_values(array_filter(
    $allPens,
    static fn (array $pen): bool => $pen['is_active'] && $pen['available_slots'] > 0 && $pen['pen_id'] !== $fromPenId
));
$selectedDestinationLabel = 'Choose a pen';
foreach ($allPens as $pen) {
    if ($pen['pen_id'] === $selectedDestination) {
        $isAvailableDestination = $pen['is_active'] && $pen['available_slots'] > 0 && $pen['pen_id'] !== $fromPenId;
        $selectedDestinationLabel = $pen['display_name'] . ($isAvailableDestination ? '' : ' · No longer available');
        break;
    }
}
require __DIR__ . '/../includes/header.php';
?>
<div class="page-heading"><div><p class="eyebrow"><a class="back-button" href="index.php" aria-label="Back to pen management"><i data-lucide="arrow-left" aria-hidden="true"></i></a>Herd register</p><h2>Transfer pigs</h2><p><?= $fromPen ? 'Choose active pigs to move out of ' . e($fromPen['display_name']) . '.' : 'Assign active pigs that do not yet have a registered pen.' ?></p></div></div>
<?php if ($error): ?><div class="alert alert-danger" role="alert"><?= e($error) ?></div><?php endif; ?>
<?php if (!$sourcePigs): ?>
    <div class="card empty-state">There are no active pigs to transfer from this location.</div>
<?php else: ?>
    <div class="card form-card">
        <form method="post" class="form-stack" aria-labelledby="transfer-pigs-title">
            <h3 class="section-title" id="transfer-pigs-title">Select pigs and destination</h3>
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="from_pen_id" value="<?= $fromPenId ?>">
            <fieldset class="pen-transfer-pig-list">
                <legend>Active pigs to move</legend>
                <label class="select-all-control"><input type="checkbox" data-select-all="pen-transfer-pigs"> Select all pigs</label>
                <?php foreach ($sourcePigs as $pig): ?>
                    <label class="pen-transfer-pig">
                        <input type="checkbox" name="pig_ids[]" value="<?= (int) $pig['pig_id'] ?>" data-select-item="pen-transfer-pigs"<?= in_array((int) $pig['pig_id'], $selectedPigIds, true) ? ' checked' : '' ?>>
                        <span><strong><?= e($pig['tag_number']) ?></strong><small><?= e(ucfirst($pig['category'])) ?> · <?= number_format((float) $pig['weight'], 2) ?> kg</small></span>
                    </label>
                <?php endforeach; ?>
            </fieldset>
            <div class="form-field">
                <label class="form-label" for="destination-pen">Destination pen</label>
                <div class="filter-select pen-picker" data-filter-select>
                    <input type="hidden" id="destination-pen" name="to_pen_id" value="<?= $selectedDestination > 0 ? $selectedDestination : '' ?>">
                    <button class="filter-select-toggle" type="button" aria-haspopup="listbox" aria-expanded="false" aria-controls="destination-pen-options" data-filter-select-toggle><span data-filter-select-label><?= e($selectedDestinationLabel) ?></span><i data-lucide="chevron-down" aria-hidden="true"></i></button>
                    <div class="filter-select-menu pen-picker-menu" id="destination-pen-options" role="listbox" hidden>
                        <?php foreach ($availablePens as $pen): ?>
                            <button type="button" role="option" aria-selected="<?= $selectedDestination === $pen['pen_id'] ? 'true' : 'false' ?>" data-filter-option="<?= $pen['pen_id'] ?>" data-filter-label="<?= e($pen['display_name']) ?>">
                                <span><?= e($pen['display_name']) ?></span><span class="pen-option-capacity<?= $pen['state'] === 'almost_full' ? ' pen-option-capacity--warning' : '' ?>"><?= $pen['available_slots'] ?> available · <?= $pen['occupancy'] ?>/<?= $pen['capacity'] ?></span>
                            </button>
                        <?php endforeach; ?>
                        <?php if (!$availablePens): ?><span class="pen-picker-empty">No active pens have space available.</span><?php endif; ?>
                    </div>
                </div>
                <div class="form-text">Capacity is checked again when the transfer is saved.</div>
            </div>
            <div class="form-actions"><button class="btn btn-primary primary-action" type="submit"<?= !$availablePens ? ' disabled' : '' ?>>Transfer selected pigs</button></div>
        </form>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
