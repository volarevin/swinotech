<?php
require __DIR__ . '/../includes/auth.php';
require_role('admin');
require __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/pens.php';
require __DIR__ . '/../includes/audit.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}
verify_csrf();

$penId = filter_var($_POST['pen_id'] ?? null, FILTER_VALIDATE_INT);
if ($penId === false || $penId < 1) {
    flash('error', 'Choose a valid archived pen.');
    redirect('pens/index.php');
}

try {
    $pdo->beginTransaction();
    $penStatement = $pdo->prepare(
        'SELECT pen_id, pen_name, pen_label, is_active
         FROM pens
         WHERE pen_id = :pen_id
         FOR UPDATE'
    );
    $penStatement->execute(['pen_id' => $penId]);
    $pen = $penStatement->fetch();
    if (!$pen) {
        throw new InvalidArgumentException('This pen no longer exists.');
    }
    if ((bool) $pen['is_active']) {
        throw new InvalidArgumentException('Only archived pens can be permanently deleted.');
    }

    $occupancyStatement = $pdo->prepare(
        "SELECT COUNT(*) FROM pigs WHERE pen_id = :pen_id AND status = 'active'"
    );
    $occupancyStatement->execute(['pen_id' => $penId]);
    if ((int) $occupancyStatement->fetchColumn() > 0) {
        throw new InvalidArgumentException('A pen with active pigs cannot be deleted.');
    }

    $deleteStatement = $pdo->prepare('DELETE FROM pens WHERE pen_id = :pen_id');
    $deleteStatement->execute(['pen_id' => $penId]);
    if ($deleteStatement->rowCount() !== 1) {
        throw new RuntimeException('Pen was not deleted.');
    }
    audit_log(
        $pdo,
        'Permanently deleted archived ' . pen_display_name((string) $pen['pen_name'], (string) $pen['pen_label']),
        'Archived pen',
        'Transfer history preserved with saved pen names; inactive pig assignments cleared'
    );
    $pdo->commit();
} catch (InvalidArgumentException $exception) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    flash('error', $exception->getMessage());
    redirect('pens/index.php');
} catch (PDOException | RuntimeException $exception) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Unable to permanently delete archived pen: ' . $exception->getMessage());
    flash('error', 'Unable to delete the archived pen. No changes were saved.');
    redirect('pens/index.php');
}

flash('success', pen_display_name((string) $pen['pen_name'], (string) $pen['pen_label']) . ' was permanently deleted. Transfer history was preserved.');
redirect('pens/index.php');
