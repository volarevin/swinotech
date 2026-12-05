<?php
require __DIR__ . '/../includes/auth.php';
header('Cache-Control: no-store');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit;
}

if (!is_authenticated()) {
    http_response_code(401);
    exit;
}

verify_csrf();
$_SESSION['last_activity'] = time();
http_response_code(204);
