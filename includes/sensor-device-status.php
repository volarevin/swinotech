<?php
declare(strict_types=1);

const SENSOR_DEVICE_OFFLINE_AFTER_SECONDS = 60;

function sensor_device_status(?array $reading, ?string $pairedDeviceName): array
{
    $isPaired = $pairedDeviceName !== null && trim($pairedDeviceName) !== '';
    $ageValue = $reading['seconds_since_last_reading'] ?? null;
    $ageSeconds = is_numeric($ageValue) ? (int) $ageValue : null;
    $readingMatchesDevice = $isPaired
        && $reading !== null
        && isset($reading['device_id'])
        && hash_equals($pairedDeviceName, (string) $reading['device_id']);

    return [
        'paired' => $isPaired,
        'online' => $readingMatchesDevice
            && $ageSeconds !== null
            && $ageSeconds >= 0
            && $ageSeconds <= SENSOR_DEVICE_OFFLINE_AFTER_SECONDS,
        'reading_matches_device' => $readingMatchesDevice,
        'age_seconds' => $ageSeconds,
        'last_seen' => $reading['recorded_at'] ?? null,
    ];
}
