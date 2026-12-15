<?php
require __DIR__ . '/../includes/auth.php';
require_login();
require __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/pens.php';
require __DIR__ . '/../includes/audit.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}
verify_csrf();

$pigId = (int) ($_POST['pig_id'] ?? 0);
$returnQueryInput = is_string($_POST['return_query'] ?? null) ? $_POST['return_query'] : '';
parse_str($returnQueryInput, $returnFilters);
$returnFilters = array_intersect_key($returnFilters, array_flip(['search', 'category', 'pen', 'status', 'sort']));
foreach ($returnFilters as $filterName => $filterValue) {
    if (!is_string($filterValue)) {
        unset($returnFilters[$filterName]);
    }
}
$returnQuery = http_build_query($returnFilters);
$inventoryUrl = 'pigs/index.php' . ($returnQuery !== '' ? '?' . $returnQuery : '');

try {
    $pdo->beginTransaction();
    $pigStatement = $pdo->prepare(
        'SELECT pig.tag_number, pig.category, pig.weight, pig.status, pen.pen_name, pen.pen_label
         FROM pigs pig
         LEFT JOIN pens pen ON pen.pen_id = pig.pen_id
         WHERE pig.pig_id = :id
         FOR UPDATE'
    );
    $pigStatement->execute(['id' => $pigId]);
    $pig = $pigStatement->fetch();
    if (!$pig) {
        $pdo->rollBack();
        flash('error', 'Pig not found.');
        redirect($inventoryUrl);
    }

    $relatedStatement = $pdo->prepare(
        'SELECT
            (SELECT COUNT(*) FROM sale_items WHERE pig_id = :sale_pig_id) AS sale_count,
            (SELECT COUNT(*) FROM sow_records WHERE pig_id = :sow_pig_id) AS sow_count'
    );
    $relatedStatement->execute(['sale_pig_id' => $pigId, 'sow_pig_id' => $pigId]);
    $relatedRecords = $relatedStatement->fetch();
    $linkedRecords = [];
    if ((int) $relatedRecords['sale_count'] > 0) {
        $linkedRecords[] = 'sales';
    }
    if ((int) $relatedRecords['sow_count'] > 0) {
        $linkedRecords[] = 'sow records';
    }
    if ($linkedRecords) {
        $pdo->rollBack();
        flash('error', 'Cannot delete this pig because it is linked to ' . implode(' and ', $linkedRecords) . '.');
        redirect($inventoryUrl);
    }

    $deleteStatement = $pdo->prepare('DELETE FROM pigs WHERE pig_id = :id');
    $deleteStatement->execute(['id' => $pigId]);
    if ($deleteStatement->rowCount() !== 1) {
        throw new PDOException('Pig was not deleted.');
    }
    audit_log(
        $pdo,
        "Deleted pig {$pig['tag_number']}",
        "Category: {$pig['category']}; Status: {$pig['status']}; Weight: {$pig['weight']} kg; Pen: " . pen_display_name(
            $pig['pen_name'] === null ? null : (string) $pig['pen_name'],
            $pig['pen_label'] === null ? null : (string) $pig['pen_label']
        ),
        null
    );
    $pdo->commit();
} catch (PDOException $exception) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Unable to delete pig: ' . $exception->getMessage());
    $message = $exception->getCode() === '23000'
        ? 'Cannot delete this pig because it is still linked to related records.'
        : 'Unable to delete the pig. No changes were saved.';
    flash('error', $message);
    redirect($inventoryUrl);
}

flash('success', 'Pig ' . $pig['tag_number'] . ' was permanently deleted.');
redirect($inventoryUrl);
