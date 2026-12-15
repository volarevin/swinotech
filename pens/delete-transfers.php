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

$action = is_string($_POST['action'] ?? null) ? $_POST['action'] : '';
$pageValue = filter_var($_POST['transfer_page'] ?? 1, FILTER_VALIDATE_INT);
$transferPage = $pageValue === false || $pageValue < 1 ? 1 : $pageValue;
$sort = is_string($_POST['sort'] ?? null) ? $_POST['sort'] : 'name';
$validSorts = ['name', 'occupancy_asc', 'occupancy_desc', 'capacity_asc', 'capacity_desc'];
if (!in_array($sort, $validSorts, true)) {
    $sort = 'name';
}

try {
    $pdo->beginTransaction();
    if ($action === 'delete') {
        $transferId = filter_var($_POST['transfer_id'] ?? null, FILTER_VALIDATE_INT);
        if ($transferId === false || $transferId < 1) {
            throw new InvalidArgumentException('Choose a valid transfer log.');
        }

        $transferStatement = $pdo->prepare(
            'SELECT pig_tag_number, from_pen_name, from_pen_label, to_pen_name, to_pen_label, moved_at
             FROM pen_transfers
             WHERE transfer_id = :transfer_id
             FOR UPDATE'
        );
        $transferStatement->execute(['transfer_id' => $transferId]);
        $transfer = $transferStatement->fetch();
        if (!$transfer) {
            throw new InvalidArgumentException('That transfer log no longer exists.');
        }

        $deleteStatement = $pdo->prepare('DELETE FROM pen_transfers WHERE transfer_id = :transfer_id');
        $deleteStatement->execute(['transfer_id' => $transferId]);
        if ($deleteStatement->rowCount() !== 1) {
            throw new RuntimeException('The transfer log was not deleted.');
        }
        $sourceLabel = $transfer['from_pen_name'] === null
            ? 'Unassigned'
            : pen_display_name((string) $transfer['from_pen_name'], (string) $transfer['from_pen_label']);
        audit_log(
            $pdo,
            "Deleted transfer log for pig {$transfer['pig_tag_number']}",
            'From: ' . $sourceLabel . '; To: ' . pen_display_name((string) $transfer['to_pen_name'], (string) $transfer['to_pen_label']) . '; Moved at: ' . $transfer['moved_at'],
            null
        );
        $successMessage = 'Transfer log deleted.';
    } elseif ($action === 'clear') {
        $deleteStatement = $pdo->query('DELETE FROM pen_transfers');
        $deletedCount = $deleteStatement->rowCount();
        if ($deletedCount < 1) {
            throw new InvalidArgumentException('There are no transfer logs to delete.');
        }
        audit_log($pdo, "Deleted all {$deletedCount} pen transfer logs", "Transfer logs: {$deletedCount}", null);
        $transferPage = 1;
        $successMessage = 'All transfer logs deleted.';
    } else {
        throw new InvalidArgumentException('Choose a valid transfer history action.');
    }

    $pdo->commit();
    flash('success', $successMessage);
} catch (InvalidArgumentException $exception) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    flash('error', $exception->getMessage());
} catch (PDOException | RuntimeException $exception) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Unable to delete pen transfer history: ' . $exception->getMessage());
    flash('error', 'Unable to delete transfer history. No changes were saved.');
}

redirect('pens/index.php?' . http_build_query([
    'sort' => $sort,
    'transfer_page' => $transferPage,
]) . '#pen-history-title');
