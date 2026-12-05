<?php
declare(strict_types=1);
require __DIR__ . '/../includes/auth.php';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$deviceConfigRequest = $method === 'GET' && isset($_SERVER['HTTP_X_DEVICE_TOKEN']);
if ($method === 'GET' && !$deviceConfigRequest) {
    require_login();
}
require __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/sensor-device-status.php';
header('Content-Type: application/json; charset=utf-8');

if (!in_array($method, ['GET', 'POST'], true)) {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$pdo->exec("CREATE TABLE IF NOT EXISTS device_settings (
    setting_id TINYINT UNSIGNED NOT NULL,
    device_name VARCHAR(100) NOT NULL DEFAULT 'ESP32-01',
    device_token VARCHAR(255) NOT NULL,
    PRIMARY KEY (setting_id)
) ENGINE=InnoDB");
$pdo->exec("CREATE TABLE IF NOT EXISTS monitoring_settings (
    setting_id TINYINT UNSIGNED NOT NULL,
    refresh_interval_seconds SMALLINT UNSIGNED NOT NULL DEFAULT 10,
    PRIMARY KEY (setting_id)
) ENGINE=InnoDB");

if ($method === 'GET') {
    if ($deviceConfigRequest) {
        $deviceSettings = $pdo->query('SELECT device_token FROM device_settings WHERE setting_id = 1')->fetch();
        $providedToken = $_SERVER['HTTP_X_DEVICE_TOKEN'] ?? '';
        if (!$deviceSettings || trim((string) $deviceSettings['device_token']) === '') {
            http_response_code(503);
            echo json_encode(['error' => 'Device is not paired.']);
            exit;
        }
        if (!hash_equals((string) $deviceSettings['device_token'], $providedToken)) {
            http_response_code(403);
            echo json_encode(['error' => 'Forbidden']);
            exit;
        }

        echo json_encode(['reading_interval_seconds' => sensor_reading_interval_seconds($pdo)]);
        exit;
    }

    $heatThresholdValue = $pdo->query('SELECT heat_threshold FROM farm_profile WHERE profile_id = 1')->fetchColumn();
    $heatThreshold = $heatThresholdValue === false ? 32.0 : (float) $heatThresholdValue;
    $readingIntervalSeconds = sensor_reading_interval_seconds($pdo);
    $highReadingsCount = sensor_recent_high_readings_count($pdo, $heatThreshold);
    $reading = $pdo->query('SELECT temperature, humidity, recorded_at FROM sensor_logs ORDER BY recorded_at DESC, log_id DESC LIMIT 1')->fetch() ?: null;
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

    $deviceStatus = sensor_device_status($presenceReading, $pairedDeviceName, $readingIntervalSeconds);
    $response = [
        'temperature' => $reading['temperature'] ?? null,
        'humidity' => $reading['humidity'] ?? null,
        'recorded_at' => $reading['recorded_at'] ?? null,
        'heat_threshold' => $heatThreshold,
        'alert' => false,
        'humidity_alert' => false,
        'humidity_status' => 'unknown',
        'device_paired' => $deviceStatus['paired'],
        'device_online' => $deviceStatus['online'],
        'device_reading_matches' => $deviceStatus['reading_matches_device'],
        'device_age_seconds' => $deviceStatus['age_seconds'],
        'device_last_seen' => $deviceStatus['last_seen'],
        'device_offline_after_seconds' => $deviceStatus['offline_after_seconds'],
        'reading_interval_seconds' => $readingIntervalSeconds,
        'high_readings_count' => $highReadingsCount,
    ];

    if ($reading) {
        $response['humidity_status'] = (float) $reading['humidity'] < 60
            ? 'Low humidity'
            : ((float) $reading['humidity'] > 80 ? 'High humidity' : 'Comfortable');
        $response['humidity_alert'] = $response['humidity_status'] !== 'Comfortable';
        $response['alert'] = (float) $reading['temperature'] > $heatThreshold || $response['humidity_alert'];
    }

    echo json_encode($response);
    exit;
}

$deviceSettings = $pdo->query('SELECT device_name, device_token FROM device_settings WHERE setting_id = 1')->fetch();
if (!$deviceSettings || trim((string) $deviceSettings['device_token']) === '') {
    http_response_code(503);
    echo json_encode(['error' => 'Device is not paired. Pair it from Settings before sending readings.']);
    exit;
}

$providedToken = $_SERVER['HTTP_X_DEVICE_TOKEN'] ?? '';
if (!hash_equals((string) $deviceSettings['device_token'], $providedToken)) {
    http_response_code(403);
    echo json_encode(['error' => 'Forbidden']);
    exit;
}

$payload = json_decode((string) file_get_contents('php://input'), true);
if (!is_array($payload)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid JSON payload']);
    exit;
}

$temperature = $payload['temperature'] ?? null;
$humidity = $payload['humidity'] ?? null;

if (!is_numeric($temperature) || !is_numeric($humidity) || (float) $temperature < -10 || (float) $temperature > 60 || (float) $humidity < 0 || (float) $humidity > 100) {
    http_response_code(422);
    echo json_encode(['error' => 'Invalid reading']);
    exit;
}

$statement = $pdo->prepare('INSERT INTO sensor_logs (device_id, temperature, humidity) VALUES (:device, :temperature, :humidity)');
$statement->execute([
    'device' => (string) $deviceSettings['device_name'],
    'temperature' => (float) $temperature,
    'humidity' => (float) $humidity,
]);

echo json_encode([
    'status' => 'ok',
    'reading_interval_seconds' => sensor_reading_interval_seconds($pdo),
]);