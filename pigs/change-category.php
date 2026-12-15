<?php
require __DIR__ . '/../includes/auth.php';
require_login();
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/pig-tags.php';
require_once __DIR__ . '/../includes/pens.php';
require_once __DIR__ . '/../includes/notifications.php';
require_once __DIR__ . '/../includes/audit.php';
notifications_ensure_schema($pdo);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}
verify_csrf();

$pigId = filter_var($_POST['pig_id'] ?? null, FILTER_VALIDATE_INT);
$category = $_POST['category'] ?? null;
$penValue = $_POST['pen_id'] ?? null;
$penId = is_string($penValue) ? filter_var(trim($penValue), FILTER_VALIDATE_INT) : false;
if ($pigId === false || $pigId === null || $pigId < 1
    || !is_string($category) || !in_array($category, ['boar', 'fattener', 'sow'], true)
    || $penId === false || $penId < 1) {
    http_response_code(422);
    exit('Choose a valid piglet, category, and active pen.');
}

$weightValue = $_POST['weight'] ?? '';
if (!is_string($weightValue)) {
    http_response_code(422);
    exit('Enter a valid weight or leave the field blank.');
}
$weightValue = trim($weightValue);
$recordedWeight = null;
if ($weightValue !== '') {
    if (!preg_match('/^(?:\d+(?:\.\d{1,2})?|\.\d{1,2})$/D', $weightValue)
        || (float) $weightValue > 99999999.99) {
        http_response_code(422);
        exit('Weight must be a non-negative number with up to two decimal places.');
    }
    $recordedWeight = (float) $weightValue;
}

try {
    $pdo->beginTransaction();
    $selectedPen = pen_lock_and_validate_capacity($pdo, (int) $penId, 1, [$pigId]);
    $pigStatement = $pdo->prepare(
        'SELECT pig_id, tag_number, tag_sequence, category, status, birth_date, pen_id, weight,
                DATEDIFF(CURDATE(), birth_date) AS age_days
         FROM pigs
         WHERE pig_id = :pig_id
         FOR UPDATE'
    );
    $pigStatement->execute(['pig_id' => $pigId]);
    $pig = $pigStatement->fetch();

    if (!$pig || $pig['category'] !== 'piglet' || $pig['status'] !== 'active'
        || $pig['birth_date'] === null || (int) $pig['age_days'] < 60) {
        $pdo->rollBack();
        flash('error', 'This piglet is no longer eligible for a category change.');
        redirect('pigs/index.php');
    }

    $newTag = pig_tag((int) $pig['tag_sequence'], $category);
    $updatedWeight = $recordedWeight ?? (float) $pig['weight'];
    $previousWeight = number_format((float) $pig['weight'], 2);
    $currentPenId = $pig['pen_id'] === null ? null : (int) $pig['pen_id'];
    $penChanged = $currentPenId !== (int) $selectedPen['pen_id'];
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
    $previousPenName = $currentPenId === null
        ? 'Unassigned'
        : pen_display_name($sourcePenName, $sourcePenLabel);
    $updateSql = 'UPDATE pigs SET tag_number = :tag, category = :category, pen_id = :pen_id';
    $updateParameters = [
        'tag' => $newTag,
        'category' => $category,
        'pen_id' => (int) $selectedPen['pen_id'],
        'pig_id' => $pigId,
    ];
    if ($recordedWeight !== null) {
        $updateSql .= ', weight = :weight';
        $updateParameters['weight'] = $recordedWeight;
    }
    $updateSql .= "
         WHERE pig_id = :pig_id
           AND category = 'piglet'
           AND status = 'active'
           AND birth_date <= DATE_SUB(CURDATE(), INTERVAL 60 DAY)";
    $update = $pdo->prepare($updateSql);
    $update->execute($updateParameters);

    if ($update->rowCount() !== 1) {
        $pdo->rollBack();
        flash('error', 'The piglet changed before this update could be saved. No changes were made.');
        redirect('pigs/index.php');
    }

    if ($penChanged) {
        $transferStatement = $pdo->prepare(
            'INSERT INTO pen_transfers
                (pig_id, pig_tag_number, from_pen_id, from_pen_name, from_pen_label, to_pen_id, to_pen_name, to_pen_label, moved_by)
             VALUES (:pig_id, :tag, :from_pen_id, :from_pen_name, :from_pen_label, :to_pen_id, :to_pen_name, :to_pen_label, :moved_by)'
        );
        $transferStatement->execute([
            'pig_id' => $pigId,
            'tag' => $newTag,
            'from_pen_id' => $currentPenId,
            'from_pen_name' => $sourcePenName,
            'from_pen_label' => $sourcePenLabel,
            'to_pen_id' => (int) $selectedPen['pen_id'],
            'to_pen_name' => $selectedPen['pen_name'],
            'to_pen_label' => $selectedPen['pen_label'],
            'moved_by' => (int) $_SESSION['user_id'],
        ]);
    }

    audit_log(
        $pdo,
        "Changed piglet {$pig['tag_number']} to {$category}",
        "Tag: {$pig['tag_number']}; Category: piglet; Birth date: {$pig['birth_date']}; Weight: {$previousWeight} kg; Pen: {$previousPenName}",
        "Tag: {$newTag}; Category: {$category}; Birth date: {$pig['birth_date']}; Weight: " . number_format($updatedWeight, 2) . " kg; Pen: {$selectedPen['display_name']}"
    );
    notification_publish(
        $pdo,
        'piglet_category_changed',
        'Piglet category updated',
        $pig['tag_number'] . ' changed to ' . $newTag . ' · ' . ucfirst($category) . ' · ' . number_format($updatedWeight, 2) . ' kg · ' . $selectedPen['display_name'],
        'arrow-right-left',
        'brand',
        'pigs/edit.php?id=' . $pigId
    );
    $pdo->commit();
} catch (InvalidArgumentException $exception) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    flash('error', $exception->getMessage());
    redirect('pigs/index.php');
} catch (PDOException $exception) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Unable to change piglet category: ' . $exception->getMessage());
    flash('error', 'Unable to change the piglet category. No changes were saved.');
    redirect('pigs/index.php');
}

$successMessage = 'Pig category updated to ' . ucfirst($category) . ' as ' . $newTag . ' in ' . $selectedPen['display_name'] . '.';
if ($penChanged) {
    $successMessage .= ' Pen transfer recorded.';
}
flash('success', $successMessage);
redirect('pigs/index.php');
