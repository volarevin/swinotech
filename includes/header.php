<?php
require_once __DIR__ . '/auth.php';
require_login();
$pageTitle = $pageTitle ?? 'SwinoTech';
$flashMessage = take_flash();
$headerRole = $_SESSION['role'] ?? 'staff';
$headerUsername = trim((string) ($_SESSION['username'] ?? 'User'));
$headerUsernameParts = preg_split('/[\s._-]+/', $headerUsername, -1, PREG_SPLIT_NO_EMPTY) ?: [];
$headerUsernameInitials = count($headerUsernameParts) > 1
    ? strtoupper(substr($headerUsernameParts[0], 0, 1) . substr($headerUsernameParts[1], 0, 1))
    : strtoupper(substr($headerUsername, 0, 2));
$headerUsernameInitials = $headerUsernameInitials !== '' ? $headerUsernameInitials : 'U';
$nav = [
    ['label' => 'Dashboard', 'href' => 'dashboard.php', 'icon' => 'layout-dashboard', 'section' => 'dashboard'],
    ['label' => 'Pig Inventory', 'href' => 'pigs/index.php', 'icon' => 'piggy-bank', 'section' => 'pigs'],
    ['label' => 'Pen Management', 'href' => 'pens/index.php', 'icon' => 'warehouse', 'section' => 'pens'],
    ['label' => 'Sow Tracker', 'href' => 'sows/index.php', 'icon' => 'heart-pulse', 'section' => 'sows'],
    ['label' => 'Monitoring', 'href' => 'monitoring/index.php', 'icon' => 'activity', 'section' => 'monitoring'],
];
if ($headerRole === 'admin') {
    $nav[] = ['label' => 'Sales', 'href' => 'sales/index.php', 'icon' => 'receipt-text', 'section' => 'sales'];
    $nav[] = ['label' => 'Reports', 'href' => 'reports/index.php', 'icon' => 'chart-no-axes-combined', 'section' => 'reports'];
}
$currentPath = trim(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '', '/');
$basePath = trim(BASE_URL, '/');
if ($basePath !== '' && str_starts_with($currentPath, $basePath . '/')) {
    $currentPath = substr($currentPath, strlen($basePath) + 1);
}
$currentSection = str_contains($currentPath, '/') ? strstr($currentPath, '/', true) : $currentPath;
$isDashboard = basename($currentPath) === 'dashboard.php';
$headerNotifications = [];
$headerNotificationCount = 0;
$duePigletCount = 0;
$dueSowCount = 0;
$calendarEvents = [];
$systemNotice = null;
if (isset($pdo)) {
    require_once __DIR__ . '/dashboard-data.php';
    require_once __DIR__ . '/notifications.php';
    require_once __DIR__ . '/sensor-device-status.php';
    notifications_ensure_schema($pdo);
    $headerFarmProfile = dashboard_profile($pdo);
    $headerNotifications = notifications_unread($pdo, (int) $_SESSION['user_id'], $headerRole, null);
    $headerNotificationCount = notifications_unread_count($pdo, (int) $_SESSION['user_id'], $headerRole);
    $calendarEvents = $pdo->query("SELECT 'farrowing' AS event_type, s.sow_record_id AS event_id, p.tag_number, s.expected_farrowing_date AS event_date
        FROM sow_records s JOIN pigs p ON p.pig_id = s.pig_id
        WHERE s.status = 'pregnant' AND s.expected_farrowing_date IS NOT NULL
        UNION ALL
        SELECT 'category_change' AS event_type, p.pig_id AS event_id, p.tag_number, DATE_ADD(p.birth_date, INTERVAL 60 DAY) AS event_date
        FROM pigs p
        WHERE p.category = 'piglet' AND p.status = 'active' AND p.birth_date IS NOT NULL
        ORDER BY event_date, tag_number")->fetchAll();
    foreach ($calendarEvents as &$calendarEvent) {
        $calendarEvent['edit_href'] = $calendarEvent['event_type'] === 'farrowing'
            ? BASE_URL . '/sows/edit.php?id=' . (int) $calendarEvent['event_id']
            : BASE_URL . '/pigs/index.php?' . http_build_query(['search' => $calendarEvent['tag_number']]);
    }
    unset($calendarEvent);
    $duePigletCount = (int) $pdo->query(
        "SELECT COUNT(*) FROM pigs
         WHERE category = 'piglet'
           AND status = 'active'
           AND birth_date <= DATE_SUB(CURDATE(), INTERVAL 60 DAY)"
    )->fetchColumn();
    $dueSowCount = (int) $pdo->query(
        "SELECT COUNT(*) FROM sow_records
         WHERE status = 'pregnant'
           AND expected_farrowing_date IS NOT NULL
           AND expected_farrowing_date <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)"
    )->fetchColumn();

    $deviceSettings = $pdo->query('SELECT device_name, device_token FROM device_settings WHERE setting_id = 1')->fetch() ?: null;
    $pairedDeviceName = $deviceSettings && trim((string) $deviceSettings['device_token']) !== ''
        ? (string) $deviceSettings['device_name']
        : null;
    $presenceReading = null;
    if ($pairedDeviceName !== null) {
        $presenceStatement = $pdo->prepare(
            'SELECT device_id, recorded_at, TIMESTAMPDIFF(SECOND, recorded_at, CURRENT_TIMESTAMP) AS seconds_since_last_reading
             FROM sensor_logs
             WHERE device_id = :device_name
             ORDER BY recorded_at DESC, log_id DESC
             LIMIT 1'
        );
        $presenceStatement->execute(['device_name' => $pairedDeviceName]);
        $presenceReading = $presenceStatement->fetch() ?: null;
    }
    $deviceReadingIntervalSeconds = sensor_reading_interval_seconds($pdo);
    $devicePresence = sensor_device_status($presenceReading, $pairedDeviceName, $deviceReadingIntervalSeconds);

    $highReadingsCount = sensor_recent_high_readings_count($pdo, (float) $headerFarmProfile['heat_threshold']);

    $systemNotice = [
        'state' => !$devicePresence['paired'] || !$devicePresence['online'] || $highReadingsCount > 0 ? 'alert' : 'safe',
        'paired' => $devicePresence['paired'],
        'online' => $devicePresence['online'],
        'reading_matches' => $devicePresence['reading_matches_device'],
        'age_seconds' => $devicePresence['age_seconds'],
        'last_seen' => $devicePresence['last_seen'],
        'high_readings_count' => $highReadingsCount,
        'can_pair' => $headerRole === 'admin',
        'endpoint' => BASE_URL . '/api/sensor-data.php',
    ];
    if (!$devicePresence['paired']) {
        $noticeMessage = $headerRole === 'admin'
            ? 'Sensor not paired.'
            : 'Sensor not paired · ask an administrator to pair it.';
    } elseif (!$devicePresence['online']) {
        $lastReport = $devicePresence['last_seen']
            ? date('M j, g:i a', strtotime((string) $devicePresence['last_seen']))
            : 'no report yet';
        $noticeMessage = 'Sensor offline · last report ' . $lastReport . '.';
    } elseif ($highReadingsCount > 0) {
        $noticeMessage = 'Sensor alert · ' . $highReadingsCount . ' high reading' . ($highReadingsCount === 1 ? '' : 's') . '.';
    } else {
        $noticeMessage = 'Sensor online · readings normal.';
    }
    if ($highReadingsCount > 0 && (!$devicePresence['paired'] || !$devicePresence['online'])) {
        $noticeMessage .= ' ' . $highReadingsCount . ' high reading' . ($highReadingsCount === 1 ? '' : 's') . '.';
    }
    $systemNotice['message'] = $noticeMessage;
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <title><?= e($pageTitle) ?> · SwinoTech</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>(function(){try{var t=localStorage.getItem('swinotech-theme');if(t==='light'||t==='dark')document.documentElement.dataset.theme=t;else if(window.matchMedia('(prefers-color-scheme: dark)').matches)document.documentElement.dataset.theme='dark';}catch(e){}})();</script>
    <script>(function(){try{if(localStorage.getItem('swinotech-sidebar-collapsed')==='true')document.documentElement.classList.add('sidebar-collapsed');}catch(e){}})();</script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" sizes="48x48" href="<?= BASE_URL ?>/icons/favicon.png?v=<?= filemtime(__DIR__ . '/../icons/favicon.png') ?>">
    <link href="<?= BASE_URL ?>/assets/css/style.css?v=<?= filemtime(__DIR__ . '/../assets/css/style.css') ?>" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body
    data-session-idle-timeout="<?= SESSION_IDLE_TIMEOUT_SECONDS ?>"
    data-session-activity-url="<?= e(BASE_URL . '/api/session-activity.php') ?>"
    data-session-timeout-url="<?= e(BASE_URL . '/logout.php?timeout=1') ?>"
    data-session-csrf-token="<?= e(csrf_token()) ?>">
<div class="app-shell">
    <aside class="app-sidebar">
        <div class="sidebar-head">
            <a class="brand" href="<?= BASE_URL ?>/dashboard.php">
                <span class="brand-mark"><img src="<?= BASE_URL ?>/icons/logo.png?v=<?= filemtime(__DIR__ . '/../icons/logo.png') ?>" alt=""></span>
                <span><strong>Swino<span>Tech</span></strong><small>Piggery Management System</small></span>
            </a>
            <button class="sidebar-toggle icon-button" type="button" aria-label="Collapse sidebar" aria-expanded="true" aria-controls="app-sidebar-nav" data-sidebar-toggle>
                <i data-lucide="panel-left-close" aria-hidden="true"></i>
            </button>
        </div>
        <div class="sidebar-label">Farm modules</div>
        <nav class="sidebar-nav" id="app-sidebar-nav">
            <?php foreach ($nav as $item): ?>
                <?php
                $active = $item['section'] === 'dashboard' ? $isDashboard : $currentSection === $item['section'];
                $inventoryBadge = $item['section'] === 'pigs' && $duePigletCount > 0;
                $inventoryLabel = $inventoryBadge
                    ? $item['label'] . ', ' . number_format($duePigletCount) . ' piglet' . ($duePigletCount === 1 ? '' : 's') . ' ready for category change'
                    : null;
                $sowDueBadge = $item['section'] === 'sows' && $dueSowCount > 0;
                $sowDueLabel = $sowDueBadge
                    ? $item['label'] . ', ' . number_format($dueSowCount) . ' sow' . ($dueSowCount === 1 ? '' : 's') . ' due soon or overdue'
                    : null;
                $navBadgeCount = $inventoryBadge ? $duePigletCount : ($sowDueBadge ? $dueSowCount : 0);
                $navLabel = $inventoryLabel ?? $sowDueLabel;
                ?>
                <a class="<?= $active ? 'active' : '' ?>" href="<?= BASE_URL . '/' . $item['href'] ?>" <?= $active ? 'aria-current="page"' : '' ?><?= $navLabel !== null ? ' aria-label="' . e($navLabel) . '"' : '' ?>>
                    <i class="nav-icon" data-lucide="<?= e($item['icon']) ?>" aria-hidden="true"></i><span><?= e($item['label']) ?></span><?php if ($navBadgeCount > 0): ?><span class="sidebar-nav-badge" aria-hidden="true"><?= number_format($navBadgeCount) ?></span><?php endif; ?>
                </a>
            <?php endforeach; ?>
            <?php if ($headerRole === 'admin'): ?>
                <?php $usersActive = $currentSection === 'users'; ?>
                <a class="<?= $usersActive ? 'active' : '' ?>" href="<?= BASE_URL ?>/users/index.php" <?= $usersActive ? 'aria-current="page"' : '' ?>><i class="nav-icon" data-lucide="users" aria-hidden="true"></i><span>Users</span></a>
                <?php $auditActive = $currentSection === 'audit'; ?>
                <a class="<?= $auditActive ? 'active' : '' ?>" href="<?= BASE_URL ?>/audit/index.php" <?= $auditActive ? 'aria-current="page"' : '' ?>><i class="nav-icon" data-lucide="scroll-text" aria-hidden="true"></i><span>Audit Logs</span></a>
            <?php endif; ?>
        </nav>
    </aside>
    <div class="app-main">
        <header class="topbar">
            <button class="mobile-menu" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileNav" aria-label="Open navigation">☰</button>
            <div class="flex-grow-1"><div class="eyebrow">SwinoTech farm operations</div><h1><?= e($pageTitle) ?></h1></div>
            <div class="topbar-date"><?= date('M d, Y') ?></div>
            <div class="calendar-control" data-calendar data-calendar-events="<?= e(json_encode($calendarEvents, JSON_UNESCAPED_SLASHES)) ?>">
                <button class="icon-button calendar-toggle" type="button" aria-label="Open calendar" aria-expanded="false" aria-controls="topbar-calendar" data-calendar-toggle><i data-lucide="calendar-days" aria-hidden="true"></i></button>
                <div class="calendar-popover" id="topbar-calendar" data-calendar-popover hidden>
                    <div class="calendar-head"><div><div class="eyebrow">Farm reminders</div><h2 data-calendar-title></h2></div><button class="icon-button calendar-close" type="button" aria-label="Close calendar" data-calendar-close><i data-lucide="x" aria-hidden="true"></i></button></div>
                    <div class="calendar-month-controls"><button class="icon-button" type="button" aria-label="Previous month" data-calendar-prev><i data-lucide="chevron-left" aria-hidden="true"></i></button><strong data-calendar-month></strong><button class="icon-button" type="button" aria-label="Next month" data-calendar-next><i data-lucide="chevron-right" aria-hidden="true"></i></button></div>
                    <div class="calendar-weekdays" aria-hidden="true"><span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span><span>Sun</span></div>
                    <div class="calendar-grid" role="grid" aria-label="Calendar days" data-calendar-grid></div>
                    <section class="calendar-day-details" aria-live="polite"><div class="calendar-day-heading"><i data-lucide="calendar-check-2" aria-hidden="true"></i><strong data-calendar-selected-date></strong></div><div data-calendar-events-list></div></section>
                </div>
            </div>
            <div class="alerts-control">
                <button class="icon-button" type="button" aria-label="Open notifications" aria-expanded="false" aria-controls="topbar-notifications" data-alert-toggle>
                    <i data-lucide="bell" aria-hidden="true"></i>
                    <span class="alert-count" data-notification-count<?= $headerNotificationCount === 0 ? ' hidden' : '' ?>><?= $headerNotificationCount ?></span>
                </button>
                <div class="alerts-dropdown notifications-dropdown" id="topbar-notifications" data-alert-menu hidden>
                    <div class="alerts-dropdown-head"><strong>Notifications</strong><span><span data-notification-count><?= $headerNotificationCount ?></span> unread</span></div>
                    <div class="notification-toolbar">
                        <form method="post" action="<?= BASE_URL ?>/notifications/read-all.php" data-notification-read-all-form<?= $headerNotificationCount === 0 ? ' hidden' : '' ?>>
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                            <button class="btn btn-sm btn-outline-secondary notification-mark-all" type="submit">Mark all as read</button>
                            <span class="visually-hidden" role="status" data-notification-all-error></span>
                        </form>
                    </div>
                    <div class="notification-list notification-list--scrollable" role="region" aria-label="Unread notifications" tabindex="0">
                        <?php foreach ($headerNotifications as $notification): $variant = 'menu'; require __DIR__ . '/notification-item.php'; endforeach; ?>
                        <p class="empty-state" data-notification-empty<?= $headerNotifications ? ' hidden' : '' ?>>No unread notifications.</p>
                    </div>
                </div>
            </div>
            <button class="theme-toggle icon-button" type="button" aria-label="Toggle dark mode" aria-pressed="false" data-theme-toggle><i data-lucide="moon" aria-hidden="true"></i><span class="visually-hidden" data-theme-label>Enable dark mode</span></button>
            <div class="account-control">
                <button class="icon-button account-toggle" type="button" aria-label="Open account menu for <?= e($headerUsername) ?>" aria-expanded="false" aria-controls="account-menu" data-account-toggle>
                    <span class="account-toggle-initials" aria-hidden="true"><?= e($headerUsernameInitials) ?></span>
                </button>
                <div class="account-dropdown" id="account-menu" data-account-menu hidden>
                    <div class="account-identity">
                        <span class="account-avatar" aria-hidden="true"><?= e($headerUsernameInitials) ?></span>
                        <span class="account-identity-copy">
                            <small class="account-kicker">Signed in as</small>
                            <strong><?= e($headerUsername) ?></strong>
                            <span class="account-role"><?= e(ucfirst($headerRole)) ?></span>
                        </span>
                    </div>
                    <nav class="account-menu-links" aria-label="Account options">
                        <?php if ($headerRole === 'admin'): ?>
                            <?php $settingsActive = $currentSection === 'settings'; ?>
                            <a class="account-menu-link<?= $settingsActive ? ' active' : '' ?>" href="<?= BASE_URL ?>/settings/index.php" <?= $settingsActive ? 'aria-current="page"' : '' ?>><i data-lucide="settings" aria-hidden="true"></i><span>Settings</span></a>
                        <?php endif; ?>
                        <a class="account-menu-link account-menu-link--danger" href="<?= BASE_URL ?>/logout.php"><i data-lucide="log-out" aria-hidden="true"></i><span>Sign out</span></a>
                    </nav>
                </div>
            </div>
        </header>
        <?php if ($systemNotice): ?>
            <div class="system-notice-shell no-print">
                <section
                    class="system-notice system-notice--<?= e($systemNotice['state']) ?>"
                    data-system-notice
                    tabindex="0"
                    aria-label="Sensor status banner. Hover, focus, or press and hold to pause scrolling."
                    data-endpoint="<?= e($systemNotice['endpoint']) ?>"
                    data-can-pair="<?= $systemNotice['can_pair'] ? 'true' : 'false' ?>"
                    data-paired="<?= $systemNotice['paired'] ? 'true' : 'false' ?>"
                    data-reading-matches="<?= $systemNotice['reading_matches'] ? 'true' : 'false' ?>"
                    data-age-seconds="<?= e($systemNotice['age_seconds'] ?? '') ?>"
                    data-last-seen="<?= e($systemNotice['last_seen'] ?? '') ?>"
                    data-high-reading-count="<?= e($systemNotice['high_readings_count']) ?>"
                    data-offline-after-seconds="<?= $devicePresence['offline_after_seconds'] ?>"
                >
                    <span class="system-notice-indicator" aria-hidden="true"></span>
                    <div class="system-notice-viewport">
                        <div class="system-notice-track" id="system-notice-track" aria-hidden="true">
                            <span class="system-notice-copy"><?= e($systemNotice['message']) ?></span>
                        </div>
                    </div>
                    <span class="visually-hidden" data-system-notice-message role="status" aria-live="polite" aria-atomic="true"><?= e($systemNotice['message']) ?></span>
                </section>
            </div>
        <?php endif; ?>
        <main class="content">
            <?php if ($flashMessage): ?><div class="alert alert-<?= $flashMessage['type'] === 'error' ? 'danger' : 'success' ?>"><?= e($flashMessage['message']) ?></div><?php endif; ?>
