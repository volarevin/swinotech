<?php
require __DIR__ . '/../includes/auth.php'; require_login(); require __DIR__ . '/../includes/db.php'; require_once __DIR__ . '/../includes/pens.php';
require_once __DIR__ . '/../includes/notifications.php';
notifications_ensure_schema($pdo);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Method not allowed.'); }
verify_csrf();
$pigId = (int) ($_POST['pig_id'] ?? 0);
$pigStatement = $pdo->prepare(
    'SELECT pig.tag_number, pig.category, pig.weight, pen.pen_name, pen.pen_label
     FROM pigs pig
     LEFT JOIN pens pen ON pen.pen_id = pig.pen_id
     WHERE pig.pig_id = :id'
);
$pigStatement->execute(['id' => $pigId]);
$pig = $pigStatement->fetch();
try {
    $pdo->beginTransaction();
    $statement = $pdo->prepare("UPDATE pigs SET status='dead' WHERE pig_id=:id AND status='active'");
    $statement->execute(['id' => $pigId]);
    if ($statement->rowCount() === 1 && $pig) {
        $animalLabel = $pig['category'] === 'sow' ? 'Sow' : 'Pig';
        notification_publish(
            $pdo,
            'pig_dead',
            $animalLabel . ' marked dead',
            $pig['tag_number'] . ' · ' . ucfirst($pig['category']) . ' · ' . number_format((float) $pig['weight'], 2) . ' kg · ' . pen_display_name(
                $pig['pen_name'] === null ? null : (string) $pig['pen_name'],
                $pig['pen_label'] === null ? null : (string) $pig['pen_label']
            ),
            'heart-crack',
            'danger',
            'pigs/edit.php?id=' . $pigId
        );
        require __DIR__ . '/../includes/audit.php';
        audit_log($pdo, "Marked pig {$pig['tag_number']} as dead");
    }
    $pdo->commit();
} catch (PDOException $exception) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Unable to mark pig dead and create notification: ' . $exception->getMessage());
    flash('error', 'Unable to mark the pig as dead. No changes were saved.');
    redirect('pigs/index.php');
}
flash('success','Pig marked as dead.'); redirect('pigs/index.php');
