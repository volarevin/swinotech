<?php
require __DIR__ . '/../includes/auth.php';
require_login();
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/pig-tags.php';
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
if ($pigId === false || $pigId === null || $pigId < 1
    || !is_string($category) || !in_array($category, ['boar', 'fattener', 'sow'], true)) {
    http_response_code(422);
    exit('Choose a valid piglet and category.');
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
    $pigStatement = $pdo->prepare(
        'SELECT pig_id, tag_number, tag_sequence, category, status, birth_date,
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
    $updateSql = 'UPDATE pigs SET tag_number = :tag, category = :category';
    $updateParameters = [
        'tag' => $newTag,
        'category' => $category,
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

    audit_log(
        $pdo,
        "Changed piglet {$pig['tag_number']} to {$category}",
        "Tag: {$pig['tag_number']}; Category: piglet; Birth date: {$pig['birth_date']}; Weight: {$previousWeight} kg",
        "Tag: {$newTag}; Category: {$category}; Birth date: {$pig['birth_date']}; Weight: " . number_format($updatedWeight, 2) . ' kg'
    );
    notification_publish(
        $pdo,
        'piglet_category_changed',
        'Piglet category updated',
        $pig['tag_number'] . ' changed to ' . $newTag . ' · ' . ucfirst($category) . ' · ' . number_format($updatedWeight, 2) . ' kg',
        'arrow-right-left',
        'brand',
        'pigs/edit.php?id=' . $pigId
    );
    $pdo->commit();
} catch (PDOException $exception) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Unable to change piglet category: ' . $exception->getMessage());
    flash('error', 'Unable to change the piglet category. No changes were saved.');
    redirect('pigs/index.php');
}

flash('success', 'Pig category updated to ' . ucfirst($category) . ' as ' . $newTag . '.');
redirect('pigs/index.php');
