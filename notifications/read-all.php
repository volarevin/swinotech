<?php
require __DIR__ . '/../includes/auth.php';
require_login();
require __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/notifications.php';

$expectsJson = str_contains((string) ($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    if ($expectsJson) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false]);
        exit;
    }
    redirect('dashboard.php');
}
verify_csrf();

$markedCount = notifications_mark_all_read(
    $pdo,
    (int) $_SESSION['user_id'],
    (string) $_SESSION['role']
);

if ($expectsJson) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => true, 'marked_count' => $markedCount]);
    exit;
}

flash('success', $markedCount . ' notification' . ($markedCount === 1 ? '' : 's') . ' marked as read.');
redirect('dashboard.php');
