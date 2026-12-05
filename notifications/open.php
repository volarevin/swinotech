<?php
require __DIR__ . '/../includes/auth.php';
require_login();
require __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/notifications.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}
verify_csrf();

notifications_ensure_schema($pdo);
$notificationId = (int) ($_POST['notification_id'] ?? 0);
$statement = $pdo->prepare(
    "SELECT href
     FROM notifications
     WHERE notification_id = :notification_id
       AND user_id = :user_id
       AND read_at IS NULL
       AND (:role = 'admin' OR event_type <> 'sale_created')"
);
$statement->execute([
    'notification_id' => $notificationId,
    'user_id' => (int) $_SESSION['user_id'],
    'role' => (string) $_SESSION['role'],
]);
$notification = $statement->fetch();

if (!$notification || !preg_match('#^(pigs|sows|sales)/(edit|view)\.php\?id=\d+$#D', (string) $notification['href'])) {
    redirect('dashboard.php');
}

notification_mark_read($pdo, $notificationId, (int) $_SESSION['user_id'], (string) $_SESSION['role']);
redirect((string) $notification['href']);
