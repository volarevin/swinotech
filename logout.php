<?php
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/audit.php';
$timedOut = (($_GET['timeout'] ?? '') === '1') || $sessionExpired;
if (is_authenticated()) {
    audit_log($pdo, $timedOut ? 'Session timed out' : 'Logged out');
}
destroy_session();
redirect($timedOut ? 'login.php?timeout=1' : 'login.php');
