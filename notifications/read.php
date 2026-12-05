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

notifications_ensure_schema($pdo);
$marked = notification_mark_read(
    $pdo,
    (int) ($_POST['notification_id'] ?? 0),
    (int) $_SESSION['user_id'],
    (string) $_SESSION['role']
);

if ($expectsJson) {
    header('Content-Type: application/json; charset=utf-8');
    if (!$marked) {
        http_response_code(404);
    }
    echo json_encode(['success' => $marked]);
    exit;
}

redirect('dashboard.php');
