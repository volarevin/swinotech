<?php
require __DIR__ . '/../includes/auth.php';
require_login();
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/pig-tags.php';
require_once __DIR__ . '/../includes/pens.php';
require_once __DIR__ . '/../includes/notifications.php';
notifications_ensure_schema($pdo);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}
verify_csrf();

$status = $_POST['new_status'] ?? '';
$id = (int) ($_POST['sow_record_id'] ?? 0);
if (!in_array($status, ['farrowed', 'failed'], true)) {
    http_response_code(422);
    exit('Invalid status.');
}

$piglets = 0;
$pigletDetails = [];
$rawWeights = $_POST['piglet_weight'] ?? [];
$weightInputs = is_array($rawWeights)
    ? array_map(static fn ($value): string => is_scalar($value) ? trim((string) $value) : '', array_values($rawWeights))
    : [];
$submittedRowCount = count($weightInputs);
$rememberPigletRows = static function () use ($weightInputs, $submittedRowCount): void {
    $rowCount = max(1, min(100, $submittedRowCount));
    $weights = array_slice($weightInputs, 0, $rowCount);
    while (count($weights) < $rowCount) {
        $weights[] = '';
    }
    $_SESSION['farrowing_piglet_rows'] = ['weights' => $weights];
};

if ($status === 'farrowed') {
    if ($submittedRowCount < 1 || $submittedRowCount > 100) {
        $rememberPigletRows();
        flash('error', 'Add between 1 and 100 piglet rows before recording the farrowing outcome.');
        redirect('sows/edit.php?id=' . $id);
    }
    foreach ($weightInputs as $weightInput) {
        if (!preg_match('/^(?:\d+(?:\.\d{1,2})?|\.\d{1,2})$/D', $weightInput) || (float) $weightInput <= 0 || (float) $weightInput > 99999999.99) {
            $rememberPigletRows();
            flash('error', 'Enter a valid starting weight greater than zero, with up to two decimal places, for each piglet.');
            redirect('sows/edit.php?id=' . $id);
        }

        $pigletDetails[] = ['weight' => (float) $weightInput];
    }
    $piglets = count($pigletDetails);
}

$initialSowPenId = false;
if ($status === 'farrowed') {
    $sowPenStatement = $pdo->prepare(
        'SELECT p.pen_id
         FROM sow_records s
         JOIN pigs p ON p.pig_id = s.pig_id
         WHERE s.sow_record_id = :id'
    );
    $sowPenStatement->execute(['id' => $id]);
    $initialSowPenValue = $sowPenStatement->fetchColumn();
    if ($initialSowPenValue !== false) {
        $initialSowPenId = $initialSowPenValue === null ? null : (int) $initialSowPenValue;
    }
}

try {
    $pdo->beginTransaction();
    if ($status === 'farrowed' && is_int($initialSowPenId)) {
        $destinationLock = $pdo->prepare('SELECT pen_id FROM pens WHERE pen_id = :pen_id FOR UPDATE');
        $destinationLock->execute(['pen_id' => $initialSowPenId]);
        if (!$destinationLock->fetchColumn()) {
            throw new InvalidArgumentException('The sow\'s pen no longer exists. Reload the record and try again.');
        }
    }
    $recordStatement = $pdo->prepare(
        'SELECT s.status, s.piglets_born, p.tag_number, p.category, p.pen_id
         FROM sow_records s
         JOIN pigs p ON p.pig_id = s.pig_id
         WHERE s.sow_record_id = :id
         FOR UPDATE'
    );
    $recordStatement->execute(['id' => $id]);
    $recordBefore = $recordStatement->fetch();
    if (!$recordBefore) {
        $pdo->rollBack();
        http_response_code(404);
        exit('Record not found.');
    }
    if ($recordBefore['status'] !== 'pregnant') {
        $pdo->rollBack();
        if ($status === 'farrowed') {
            $rememberPigletRows();
        }
        flash('error', 'This breeding record is no longer pregnant; no changes were made.');
        redirect('sows/edit.php?id=' . $id);
    }
    if ($recordBefore['category'] !== 'sow') {
        $pdo->rollBack();
        http_response_code(422);
        exit('The breeding record is not linked to a sow.');
    }

    if ($status === 'farrowed') {
        $sowPenId = $recordBefore['pen_id'] === null ? null : (int) $recordBefore['pen_id'];
        if ($initialSowPenId !== false && $sowPenId !== $initialSowPenId) {
            throw new InvalidArgumentException('The sow\'s pen changed while recording the farrowing. Reload the record and try again.');
        }
        if ($sowPenId === null) {
            throw new InvalidArgumentException('Assign the sow to an active pen before recording the farrowing.');
        }
        pen_lock_and_validate_capacity($pdo, $sowPenId, $piglets);
        $insertPiglet = $pdo->prepare(
            "INSERT INTO pigs (tag_number, tag_sequence, category, weight, pen_id, status, birth_date)
             VALUES (:tag, :tag_sequence, 'piglet', :weight, :pen_id, 'active', CURDATE())"
        );
        foreach ($pigletDetails as $piglet) {
            $tagSequence = reserve_pig_number($pdo);
            $insertPiglet->execute([
                'tag' => pig_tag($tagSequence, 'piglet'),
                'tag_sequence' => $tagSequence,
                'weight' => $piglet['weight'],
                'pen_id' => $sowPenId,
            ]);
        }
    }

    $update = $pdo->prepare(
        "UPDATE sow_records
         SET status = :status, piglets_born = :piglets
         WHERE sow_record_id = :id AND status = 'pregnant'"
    );
    $update->execute([
        'status' => $status,
        'piglets' => $status === 'failed' ? 0 : $piglets,
        'id' => $id,
    ]);
    if ($update->rowCount() !== 1) {
        $pdo->rollBack();
        if ($status === 'farrowed') {
            $rememberPigletRows();
        }
        flash('error', 'This breeding record changed before it could be saved; no piglet records were created.');
        redirect('sows/edit.php?id=' . $id);
    }

    require __DIR__ . '/../includes/audit.php';
    $statusLabel = $status === 'farrowed' ? "farrowed ({$piglets} piglets)" : $status;
    audit_log(
        $pdo,
        "Marked sow record #{$id} as {$statusLabel}",
        "Status: {$recordBefore['status']}; Piglets: {$recordBefore['piglets_born']}",
        'Status: ' . $status . '; Piglets: ' . ($status === 'failed' ? 0 : $piglets)
    );
    notification_publish(
        $pdo,
        $status === 'farrowed' ? 'sow_farrowed' : 'sow_failed',
        $status === 'farrowed' ? 'Sow farrowed' : 'Sow breeding cycle failed',
        $recordBefore['tag_number'] . ($status === 'farrowed' ? ' · ' . $piglets . ' piglets recorded' : ' · Breeding record marked failed'),
        $status === 'farrowed' ? 'baby' : 'triangle-alert',
        $status === 'farrowed' ? 'success' : 'warning',
        'sows/edit.php?id=' . $id
    );
    $pdo->commit();
} catch (PDOException $exception) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    if ($status === 'farrowed') {
        $rememberPigletRows();
    }
    error_log('Unable to save farrowing outcome: ' . $exception->getMessage());
    flash('error', 'Unable to save the farrowing outcome and piglet records. No changes were saved.');
    redirect('sows/edit.php?id=' . $id);
} catch (RuntimeException $exception) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    if ($status === 'farrowed') {
        $rememberPigletRows();
    }
    error_log('Unable to reserve piglet tag numbers: ' . $exception->getMessage());
    flash('error', 'Unable to assign piglet tag numbers. No changes were saved.');
    redirect('sows/edit.php?id=' . $id);
} catch (InvalidArgumentException $exception) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    if ($status === 'farrowed') {
        $rememberPigletRows();
    }
    flash('error', $exception->getMessage());
    redirect('sows/edit.php?id=' . $id);
}

flash(
    'success',
    $status === 'farrowed'
        ? "Sow marked as farrowed; {$piglets} piglet records added."
        : 'Sow marked as failed.'
);
redirect('sows/index.php');
