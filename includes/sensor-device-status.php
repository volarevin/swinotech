<?php
declare(strict_types=1);

const SENSOR_DEVICE_OFFLINE_AFTER_SECONDS = 60;

function sensor_reading_interval_seconds(PDO $pdo): int
{
    $interval = $pdo->query(
        'SELECT refresh_interval_seconds FROM monitoring_settings WHERE setting_id = 1'
    )->fetchColumn();

    return $interval === false ? 10 : max(5, min(3600, (int) $interval));
}

function sensor_device_status(?array $reading, ?string $pairedDeviceName, int $readingIntervalSeconds = 10): array
{
    $isPaired = $pairedDeviceName !== null && trim($pairedDeviceName) !== '';
    $ageValue = $reading['seconds_since_last_reading'] ?? null;
    $ageSeconds = is_numeric($ageValue) ? (int) $ageValue : null;
    $offlineAfterSeconds = max(SENSOR_DEVICE_OFFLINE_AFTER_SECONDS, $readingIntervalSeconds * 2);
    $readingMatchesDevice = $isPaired
        && $reading !== null
        && isset($reading['device_id'])
        && hash_equals($pairedDeviceName, (string) $reading['device_id']);

    return [
        'paired' => $isPaired,
        'online' => $readingMatchesDevice
            && $ageSeconds !== null
            && $ageSeconds >= 0
            && $ageSeconds <= $offlineAfterSeconds,
        'reading_matches_device' => $readingMatchesDevice,
        'age_seconds' => $ageSeconds,
        'last_seen' => $reading['recorded_at'] ?? null,
        'offline_after_seconds' => $offlineAfterSeconds,
    ];
}

function sensor_recent_high_readings_count(PDO $pdo, float $heatThreshold): int
{
    $statement = $pdo->prepare(
        'SELECT COUNT(*)
         FROM (
             SELECT temperature, humidity
             FROM sensor_logs
             ORDER BY recorded_at DESC, log_id DESC
             LIMIT 50
         ) recent_readings
         WHERE temperature > :heat_threshold OR humidity > 80'
    );
    $statement->execute(['heat_threshold' => $heatThreshold]);

    return (int) $statement->fetchColumn();
}
