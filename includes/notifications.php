<?php
declare(strict_types=1);

function notifications_ensure_schema(PDO $pdo): void
{
    static $initialized = false;
    if ($initialized) {
        return;
    }

    $pdo->exec("CREATE TABLE IF NOT EXISTS notifications (
        notification_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
        user_id INT UNSIGNED NOT NULL,
        event_type VARCHAR(40) NOT NULL,
        title VARCHAR(150) NOT NULL,
        message VARCHAR(255) NOT NULL,
        icon VARCHAR(40) NOT NULL,
        tone VARCHAR(20) NOT NULL,
        href VARCHAR(255) NOT NULL,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        read_at TIMESTAMP NULL DEFAULT NULL,
        PRIMARY KEY (notification_id),
        KEY idx_notifications_user_read_created (user_id, read_at, created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    $initialized = true;
}

function notification_publish(
    PDO $pdo,
    string $eventType,
    string $title,
    string $message,
    string $icon,
    string $tone,
    string $href,
    string $audience = 'all'
): void {
    notifications_ensure_schema($pdo);
    if (!in_array($audience, ['all', 'admin'], true)) {
        throw new InvalidArgumentException('Invalid notification audience.');
    }

    $recipients = $audience === 'admin'
        ? $pdo->query("SELECT user_id FROM users WHERE role = 'admin'")->fetchAll(PDO::FETCH_COLUMN)
        : $pdo->query("SELECT user_id FROM users WHERE role IN ('admin', 'staff')")->fetchAll(PDO::FETCH_COLUMN);
    $statement = $pdo->prepare(
        'INSERT INTO notifications (user_id, event_type, title, message, icon, tone, href)
         VALUES (:user_id, :event_type, :title, :message, :icon, :tone, :href)'
    );
    foreach ($recipients as $userId) {
        $statement->execute([
            'user_id' => (int) $userId,
            'event_type' => $eventType,
            'title' => $title,
            'message' => $message,
            'icon' => $icon,
            'tone' => $tone,
            'href' => $href,
        ]);
    }
}

function notifications_unread(PDO $pdo, int $userId, string $role, ?int $limit = 10): array
{
    notifications_ensure_schema($pdo);
    $limitClause = '';
    if ($limit !== null) {
        $limit = max(1, min(100, $limit));
        $limitClause = ' LIMIT ' . $limit;
    }
    $statement = $pdo->prepare(
        "SELECT notification_id, event_type, title, message, icon, tone, href, created_at
         FROM notifications
         WHERE user_id = :user_id
           AND read_at IS NULL
           AND (:role = 'admin' OR event_type <> 'sale_created')
         ORDER BY created_at DESC, notification_id DESC{$limitClause}"
    );
    $statement->execute(['user_id' => $userId, 'role' => $role]);
    return $statement->fetchAll();
}

function notifications_unread_count(PDO $pdo, int $userId, string $role): int
{
    notifications_ensure_schema($pdo);
    $statement = $pdo->prepare(
        "SELECT COUNT(*)
         FROM notifications
         WHERE user_id = :user_id
           AND read_at IS NULL
           AND (:role = 'admin' OR event_type <> 'sale_created')"
    );
    $statement->execute(['user_id' => $userId, 'role' => $role]);
    return (int) $statement->fetchColumn();
}

function notification_mark_read(PDO $pdo, int $notificationId, int $userId, string $role): bool
{
    notifications_ensure_schema($pdo);
    $statement = $pdo->prepare(
        "UPDATE notifications
         SET read_at = CURRENT_TIMESTAMP
         WHERE notification_id = :notification_id
           AND user_id = :user_id
           AND read_at IS NULL
           AND (:role = 'admin' OR event_type <> 'sale_created')"
    );
    $statement->execute([
        'notification_id' => $notificationId,
        'user_id' => $userId,
        'role' => $role,
    ]);
    return $statement->rowCount() === 1;
}

function notifications_mark_all_read(PDO $pdo, int $userId, string $role): int
{
    notifications_ensure_schema($pdo);
    $statement = $pdo->prepare(
        "UPDATE notifications
         SET read_at = CURRENT_TIMESTAMP
         WHERE user_id = :user_id
           AND read_at IS NULL
           AND (:role = 'admin' OR event_type <> 'sale_created')"
    );
    $statement->execute(['user_id' => $userId, 'role' => $role]);
    return $statement->rowCount();
}
