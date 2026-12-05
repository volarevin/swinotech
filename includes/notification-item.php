<?php
$notificationId = (int) $notification['notification_id'];
$notificationTitle = (string) $notification['title'];
$notificationCreatedAt = (string) $notification['created_at'];
?>
<div class="notification-item notification-item--<?= e($variant ?? 'menu') ?>" data-notification data-notification-id="<?= $notificationId ?>">
    <form class="notification-open-form" method="post" action="<?= BASE_URL ?>/notifications/open.php">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="notification_id" value="<?= $notificationId ?>">
        <button class="notification-link" type="submit" aria-label="Open notification: <?= e($notificationTitle) ?>">
            <span class="metric-icon metric-<?= e($notification['tone']) ?>"><i data-lucide="<?= e($notification['icon']) ?>" aria-hidden="true"></i></span>
            <span class="notification-copy">
                <strong><?= e($notificationTitle) ?></strong>
                <small><?= e($notification['message']) ?></small>
                <time datetime="<?= e(date(DATE_ATOM, strtotime($notificationCreatedAt))) ?>"><?= e(date('M j, g:i a', strtotime($notificationCreatedAt))) ?></time>
            </span>
        </button>
    </form>
    <form method="post" action="<?= BASE_URL ?>/notifications/read.php" data-notification-read-form>
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="notification_id" value="<?= $notificationId ?>">
        <button class="notification-read" type="submit" aria-label="Mark as read: <?= e($notificationTitle) ?>" title="Mark as read">
            <i data-lucide="check" aria-hidden="true"></i>
        </button>
        <span class="visually-hidden" role="status" data-notification-error></span>
    </form>
</div>
