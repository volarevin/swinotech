<?php
require __DIR__ . '/../includes/auth.php';
require_login();
require __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/dashboard-data.php';
require_once __DIR__ . '/../includes/sensor-device-status.php';

$pageTitle = 'Environmental Monitoring';
$pdo->exec("CREATE TABLE IF NOT EXISTS monitoring_settings (
    setting_id TINYINT UNSIGNED NOT NULL,
    refresh_interval_seconds SMALLINT UNSIGNED NOT NULL DEFAULT 10,
    PRIMARY KEY (setting_id)
) ENGINE=InnoDB");
$readingIntervalSeconds = sensor_reading_interval_seconds($pdo);
$readingIntervalUnit = $readingIntervalSeconds >= 60 && $readingIntervalSeconds % 60 === 0 ? 'minutes' : 'seconds';
$readingIntervalValue = (string) ($readingIntervalUnit === 'minutes' ? $readingIntervalSeconds / 60 : $readingIntervalSeconds);
$intervalError = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_role('admin');
    verify_csrf();

    $rawInterval = $_POST['reading_interval_value'] ?? '';
    $readingIntervalValue = is_scalar($rawInterval) ? trim((string) $rawInterval) : '';
    $rawUnit = $_POST['reading_interval_unit'] ?? '';
    $readingIntervalUnit = is_scalar($rawUnit) ? (string) $rawUnit : '';
    $minimum = $readingIntervalUnit === 'minutes' ? 1 : 5;
    $maximum = $readingIntervalUnit === 'minutes' ? 60 : 3600;
    $parsedInterval = preg_match('/^\d+$/D', $readingIntervalValue) ? (int) $readingIntervalValue : false;

    if (!in_array($readingIntervalUnit, ['seconds', 'minutes'], true) || $parsedInterval === false || $parsedInterval < $minimum || $parsedInterval > $maximum) {
        $intervalError = 'Enter a whole number from 5 to 3,600 seconds or 1 to 60 minutes.';
    } else {
        $candidateIntervalSeconds = $parsedInterval * ($readingIntervalUnit === 'minutes' ? 60 : 1);
        try {
            $statement = $pdo->prepare(
                'INSERT INTO monitoring_settings (setting_id, refresh_interval_seconds)
                 VALUES (1, :interval_seconds)
                 ON DUPLICATE KEY UPDATE refresh_interval_seconds = VALUES(refresh_interval_seconds)'
            );
            $statement->execute(['interval_seconds' => $candidateIntervalSeconds]);
            flash('success', 'ESP32 reading interval updated.');
            redirect('monitoring/index.php');
        } catch (PDOException $exception) {
            error_log('Unable to update ESP32 reading interval: ' . $exception->getMessage());
            $intervalError = 'Unable to save the reading interval. The existing setting is unchanged.';
        }
    }
}

$profile = dashboard_profile($pdo);
$pdo->exec("CREATE TABLE IF NOT EXISTS device_settings (
    setting_id TINYINT UNSIGNED NOT NULL,
    device_name VARCHAR(100) NOT NULL DEFAULT 'ESP32-01',
    device_token VARCHAR(255) NOT NULL,
    PRIMARY KEY (setting_id)
) ENGINE=InnoDB");
$device = $pdo->query('SELECT device_name, device_token FROM device_settings WHERE setting_id = 1')->fetch() ?: ['device_name' => '', 'device_token' => ''];
$pairedDeviceName = trim((string) $device['device_token']) !== '' ? (string) $device['device_name'] : null;
$readings = $pdo->query('SELECT * FROM sensor_logs ORDER BY recorded_at DESC, log_id DESC LIMIT 50')->fetchAll();
$recentReadings = array_slice($readings, 0, 30);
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
$devicePresence = sensor_device_status($presenceReading, $pairedDeviceName, $readingIntervalSeconds);
$highReadingsStatement = $pdo->prepare(
    'SELECT * FROM sensor_logs
     WHERE temperature > :heat_threshold OR humidity > 80
     ORDER BY recorded_at DESC, log_id DESC
     LIMIT 30'
);
$highReadingsStatement->execute(['heat_threshold' => (float) $profile['heat_threshold']]);
$highReadings = $highReadingsStatement->fetchAll();
$isAdmin = ($_SESSION['role'] ?? '') === 'admin';
$trendDataRequest = isset($_GET['trend_data']);
$monitoringDataRequest = isset($_GET['monitoring_data']) && $_GET['monitoring_data'] === '1';
$periodType = $_GET['period'] ?? 'week';
$periodError = null;
if (!is_string($periodType) || !in_array($periodType, ['week', 'month'], true)) {
    $periodType = 'week';
    $periodError = 'Choose either weekly or monthly trends.';
}
$today = new DateTimeImmutable('today');
$periodMonth = $_GET['month'] ?? $today->format('Y-m');
$monthStart = null;
if (is_string($periodMonth) && preg_match('/^\d{4}-\d{2}$/D', $periodMonth)) {
    $parsedMonth = DateTimeImmutable::createFromFormat('!Y-m', $periodMonth);
    $dateErrors = DateTimeImmutable::getLastErrors();
    $dateHasErrors = $dateErrors !== false
        && ($dateErrors['warning_count'] > 0 || $dateErrors['error_count'] > 0);
    if ($parsedMonth !== false && $parsedMonth->format('Y-m') === $periodMonth && !$dateHasErrors) {
        $monthStart = $parsedMonth;
    }
}
if ($monthStart === null) {
    $periodMonth = $today->format('Y-m');
    $monthStart = $today->modify('first day of this month')->setTime(0, 0);
    $periodError = 'Choose a valid month for the chart.';
}
$daysInMonth = (int) $monthStart->format('t');
$weekCount = (int) ceil($daysInMonth / 7);
$defaultWeek = $periodMonth === $today->format('Y-m')
    ? (int) ceil((int) $today->format('j') / 7)
    : 1;
$periodWeek = $_GET['week'] ?? (string) min($defaultWeek, $weekCount);
if (!is_string($periodWeek) || !preg_match('/^[1-5]$/D', $periodWeek)) {
    $periodWeek = (string) min($defaultWeek, $weekCount);
    $periodError = 'Choose a valid week for the selected month.';
}
$periodWeek = (int) $periodWeek;
if ($periodWeek < 1 || $periodWeek > $weekCount) {
    $periodWeek = min($periodWeek, $weekCount);
    $periodWeek = max(1, $periodWeek);
    $periodError = 'Choose a week that exists in the selected month.';
}
$periodStartDay = $periodType === 'week' ? ($periodWeek - 1) * 7 + 1 : 1;
$periodEndDay = $periodType === 'week' ? min($daysInMonth, $periodStartDay + 6) : $daysInMonth;
$periodStartOffset = $periodStartDay - 1;
$periodStart = $monthStart->modify('+' . $periodStartOffset . ' days');
$periodEnd = $monthStart->modify('+' . $periodEndDay . ' days');
$periodDayCount = $periodEndDay - $periodStartDay + 1;
$periodLabel = $periodType === 'month'
    ? $monthStart->format('F Y')
    : 'Week ' . $periodWeek . ' · ' . $monthStart->format('M') . ' ' . $periodStartDay . '–' . $periodEndDay . ', ' . $monthStart->format('Y');
$periodReadingsByDate = [];
$periodTemperatureLabels = [];
$periodTemperatureData = [];
$periodHumidityData = [];
$periodReadingCounts = [];
if ($isAdmin) {
    $periodReadingsStatement = $pdo->prepare(
        'SELECT DATE(recorded_at) AS reading_date,
                AVG(temperature) AS average_temperature,
                AVG(humidity) AS average_humidity,
                COUNT(*) AS reading_count
         FROM sensor_logs
         WHERE recorded_at >= :period_start AND recorded_at < :period_end
         GROUP BY DATE(recorded_at)
         ORDER BY reading_date'
    );
    $periodReadingsStatement->execute([
        'period_start' => $periodStart->format('Y-m-d H:i:s'),
        'period_end' => $periodEnd->format('Y-m-d H:i:s'),
    ]);
    foreach ($periodReadingsStatement->fetchAll() as $periodReading) {
        $periodReadingsByDate[$periodReading['reading_date']] = $periodReading;
    }
    for ($dayIndex = 0; $dayIndex < $periodDayCount; $dayIndex++) {
        $day = $periodStart->modify('+' . $dayIndex . ' days');
        $periodReading = $periodReadingsByDate[$day->format('Y-m-d')] ?? null;
        $periodTemperatureLabels[] = $periodType === 'week' ? $day->format('D j') : $day->format('M j');
        $periodTemperatureData[] = $periodReading ? (float) $periodReading['average_temperature'] : null;
        $periodHumidityData[] = $periodReading ? (float) $periodReading['average_humidity'] : null;
        $periodReadingCounts[] = $periodReading ? (int) $periodReading['reading_count'] : 0;
    }
}
$periodReadingCount = array_sum($periodReadingCounts);
$periodDaysWithReadings = count($periodReadingsByDate);
$periodDaysLabel = $periodDaysWithReadings === 1 ? 'day' : 'days';
$periodSummary = 'Daily averages for ' . $periodLabel . ' · ' . $periodReadingCount . ' readings across ' . $periodDaysWithReadings . ' ' . $periodDaysLabel;
$periodPayload = [
    'period_label' => $periodLabel,
    'summary' => $periodSummary,
    'reading_count' => $periodReadingCount,
    'days_with_readings' => $periodDaysWithReadings,
    'labels' => $periodTemperatureLabels,
    'temperatures' => $periodTemperatureData,
    'humidities' => $periodHumidityData,
    'reading_counts' => $periodReadingCounts,
];
if ($trendDataRequest) {
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    if (!$isAdmin) {
        http_response_code(403);
        echo json_encode(['error' => 'Administrator access is required to view sensor trends.']);
        exit;
    }
    if ($periodError !== null) {
        http_response_code(422);
        echo json_encode(['error' => $periodError]);
        exit;
    }
    echo json_encode($periodPayload, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
    exit;
}
if ($monitoringDataRequest) {
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    $serializeReading = static fn (array $reading): array => [
        'recorded_at' => (string) $reading['recorded_at'],
        'device_id' => (string) $reading['device_id'],
        'temperature' => (float) $reading['temperature'],
        'humidity' => (float) $reading['humidity'],
    ];
    $latestReading = $readings[0] ?? null;
    echo json_encode([
        'heat_threshold' => (float) $profile['heat_threshold'],
        'latest' => $latestReading ? $serializeReading($latestReading) : null,
        'latest_reading_label' => $latestReading
            ? date('M j, Y g:i a', strtotime((string) $latestReading['recorded_at']))
            : null,
        'paired_device_name' => $pairedDeviceName,
        'device' => [
            'paired' => $devicePresence['paired'],
            'online' => $devicePresence['online'],
            'reading_matches_device' => $devicePresence['reading_matches_device'],
            'age_seconds' => $devicePresence['age_seconds'],
            'last_seen' => $devicePresence['last_seen'],
        ],
        'readings' => array_map($serializeReading, $readings),
        'recent_readings' => array_map($serializeReading, $recentReadings),
        'high_readings' => array_map($serializeReading, $highReadings),
        'trend' => $isAdmin ? $periodPayload : null,
        'trend_selection' => $isAdmin
            ? ['period' => $periodType, 'month' => $periodMonth, 'week' => (string) $periodWeek]
            : null,
    ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
    exit;
}
$periodMonthOptions = [];
if ($isAdmin) {
    $recentMonth = $today->modify('first day of this month')->setTime(0, 0);
    for ($monthOffset = 0; $monthOffset < 12; $monthOffset++) {
        $monthOption = $recentMonth->modify('-' . $monthOffset . ' months');
        $periodMonthOptions[$monthOption->format('Y-m')] = $monthOption->format('M Y');
    }
    $recordedMonths = $pdo->query(
        "SELECT DISTINCT DATE_FORMAT(recorded_at, '%Y-%m') AS reading_month
         FROM sensor_logs
         ORDER BY reading_month DESC"
    )->fetchAll(PDO::FETCH_COLUMN);
    foreach ($recordedMonths as $recordedMonth) {
        if (is_string($recordedMonth) && preg_match('/^\d{4}-\d{2}$/D', $recordedMonth)) {
            $monthOption = DateTimeImmutable::createFromFormat('!Y-m', $recordedMonth);
            if ($monthOption !== false && $monthOption->format('Y-m') === $recordedMonth) {
                $periodMonthOptions[$recordedMonth] = $monthOption->format('M Y');
            }
        }
    }
    if (!isset($periodMonthOptions[$periodMonth])) {
        $periodMonthOptions[$periodMonth] = $monthStart->format('M Y');
    }
    krsort($periodMonthOptions);
}
$chartReadings = array_reverse($readings);
$latest = $readings[0] ?? null;
$latestAlert = !$latest
    ? 'No readings'
    : ((float) $latest['temperature'] > (float) $profile['heat_threshold']
        ? 'Heat stress'
        : ((float) $latest['humidity'] < 60
            ? 'Low humidity'
            : ((float) $latest['humidity'] > 80 ? 'High humidity' : 'Safe')));
$chartLabels = array_map(static fn (array $reading): string => (string) $reading['recorded_at'], $chartReadings);
$temperatures = array_map(static fn (array $reading): float => (float) $reading['temperature'], $chartReadings);
$humidities = array_map(static fn (array $reading): float => (float) $reading['humidity'], $chartReadings);
$latestReadingLabel = $latest ? date('M j, Y g:i a', strtotime((string) $latest['recorded_at'])) : null;
require __DIR__ . '/../includes/header.php';
?>
<div class="page-heading monitoring-page-heading">
    <div><p class="eyebrow">IoT environmental monitoring</p><h2>Barn climate</h2><p>ESP32 + DHT22 readings. High temperature is above <?= e($profile['heat_threshold']) ?>°C; high humidity is above 80%. Online status is inferred from a report by the paired device in the last <?= $devicePresence['offline_after_seconds'] ?> seconds.</p></div>
    <div class="monitoring-heading-controls">
        <?php if ($isAdmin): ?>
            <form method="post" class="monitoring-refresh-form" aria-labelledby="reading-interval-title">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <label class="monitoring-refresh-label" id="reading-interval-title" for="reading-interval-value">ESP32 sends readings every</label>
                <div class="monitoring-refresh-fields">
                    <input class="form-control" id="reading-interval-value" name="reading_interval_value" type="number" min="<?= $readingIntervalUnit === 'minutes' ? 1 : 5 ?>" max="<?= $readingIntervalUnit === 'minutes' ? 60 : 3600 ?>" step="1" value="<?= e($readingIntervalValue) ?>" aria-describedby="reading-interval-help<?= $intervalError ? ' reading-interval-error' : '' ?>" required>
                    <label class="visually-hidden" for="reading-interval-unit">Reading interval unit</label>
                    <select class="form-select" id="reading-interval-unit" name="reading_interval_unit" aria-describedby="reading-interval-help<?= $intervalError ? ' reading-interval-error' : '' ?>">
                        <option value="seconds" <?= $readingIntervalUnit === 'seconds' ? 'selected' : '' ?>>Seconds</option>
                        <option value="minutes" <?= $readingIntervalUnit === 'minutes' ? 'selected' : '' ?>>Minutes</option>
                    </select>
                    <button class="btn btn-primary monitoring-save-interval" type="submit">Save interval</button>
                </div>
                <span class="visually-hidden" id="reading-interval-help">Choose 5 to 3,600 seconds or 1 to 60 minutes. This controls ESP32 reading reports, not page refresh. The device checks for changes every 15 seconds.</span>
            </form>
            <?php if ($intervalError): ?><div class="alert alert-danger monitoring-interval-error" id="reading-interval-error" role="alert"><?= e($intervalError) ?></div><?php endif; ?>
        <?php else: ?>
            <span class="section-note">ESP32 reporting interval: every <?= e($readingIntervalValue) ?> <?= e($readingIntervalUnit) ?></span>
        <?php endif; ?>
        <div class="monitoring-page-buttons">
            <button class="btn btn-outline-secondary" type="button" data-monitoring-refresh aria-describedby="monitoring-refresh-meta"><i data-lucide="refresh-cw" aria-hidden="true"></i> Refresh readings</button>
        </div>
        <span class="monitoring-refresh-meta" id="monitoring-refresh-meta">Auto-refreshes every 30 seconds · Last updated just now</span>
        <span class="visually-hidden" id="monitoring-refresh-status" role="status" aria-live="polite"></span>
    </div>
</div>
<div class="row g-3 mb-3 monitoring-summary">
    <div class="col-md-4"><div class="card stat-card dashboard-stat"><div class="stat-top"><span class="metric-icon metric-warning"><i data-lucide="thermometer" aria-hidden="true"></i></span><span class="stat-label">Temperature</span></div><div class="stat-value" id="monitor-temp"><?= e($latest['temperature'] ?? '—') ?><?= $latest ? ' °C' : '' ?></div><div class="environment-track mt-3"><span class="environment-fill temperature" id="monitor-temp-bar" style="width: <?= $latest ? min(100, max(0, ((float) $latest['temperature'] / 60) * 100)) : 0 ?>%"></span></div><div class="stat-note">Heat-stress threshold: above <span id="monitor-heat-threshold"><?= e($profile['heat_threshold']) ?></span>°C</div></div></div>
    <div class="col-md-4"><div class="card stat-card dashboard-stat"><div class="stat-top"><span class="metric-icon metric-brand"><i data-lucide="droplets" aria-hidden="true"></i></span><span class="stat-label">Air humidity</span></div><div class="stat-value" id="monitor-humidity"><?= e($latest['humidity'] ?? '—') ?><?= $latest ? ' %' : '' ?></div><div class="environment-track mt-3"><span class="environment-fill humidity" id="monitor-humid-bar" style="width: <?= $latest ? min(100, max(0, (float) $latest['humidity'])) : 0 ?>%"></span></div><div class="stat-note">Comfortable range 60–80%</div></div></div>
    <div class="col-md-4"><div class="card stat-card dashboard-stat"><div class="stat-top"><span class="metric-icon metric-success"><i data-lucide="server" aria-hidden="true"></i></span><span class="stat-label">Device</span></div><div class="stat-value fs-3" id="monitor-device-name"><?= e($pairedDeviceName ?? ($latest['device_id'] ?? 'No paired device')) ?></div><div class="d-flex align-items-center gap-2 mt-2"><span class="chip <?= $devicePresence['online'] ? 'chip-success' : 'chip-danger' ?>" id="monitor-device-status"><?= $devicePresence['online'] ? 'Online' : 'Offline' ?></span><span class="chip <?= $latestAlert === 'Safe' ? 'chip-success' : ($latestAlert === 'No readings' ? 'chip-neutral' : 'chip-warning') ?>" id="monitor-alert-status"><?= e($latestAlert) ?></span></div><div class="stat-note" id="monitor-last-seen"><?= $devicePresence['last_seen'] ? 'Last paired-device report: ' . e($devicePresence['last_seen']) : 'No report received from the paired device.' ?></div></div></div>
</div>
<div class="row g-3 mb-3">
    <div class="col-xl-6"><div class="card monitoring-chart-card"><div class="d-flex justify-content-between align-items-start"><div><h3 class="section-title">Temperature history</h3><div class="section-note" id="temperature-history-summary">Last <?= count($chartReadings) ?> readings · newest saved: <?= e($latestReadingLabel ?? 'none') ?></div></div><span class="chip chip-warning">°C</span></div><div class="monitoring-chart-wrap"><canvas id="temperature-history" aria-label="Temperature history chart"></canvas></div></div></div>
    <div class="col-xl-6"><div class="card monitoring-chart-card"><div class="d-flex justify-content-between align-items-start"><div><h3 class="section-title">Humidity history</h3><div class="section-note" id="humidity-history-summary">Last <?= count($chartReadings) ?> readings · newest saved: <?= e($latestReadingLabel ?? 'none') ?></div></div><span class="chip chip-brand">%</span></div><div class="monitoring-chart-wrap"><canvas id="humidity-history" aria-label="Humidity history chart"></canvas></div></div></div>
</div>
<?php if ($isAdmin): ?>
    <section class="card monitoring-period-toolbar mb-3" aria-labelledby="monitoring-trend-heading">
        <div class="monitoring-trend-heading">
            <p class="eyebrow">Admin trends</p>
            <h3 class="section-title" id="monitoring-trend-heading">Temperature and humidity trends</h3>
            <p class="section-note mb-0" id="monitoring-trend-summary"><?= e($periodSummary) ?></p>
        </div>
        <form method="get" action="index.php" class="monitoring-period-form" id="monitoring-trend-form" aria-label="Choose trend period">
            <fieldset class="monitoring-trend-mode">
                <legend class="visually-hidden">Trend view</legend>
                <label>
                    <input type="radio" name="period" value="week" <?= $periodType === 'week' ? 'checked' : '' ?>>
                    <span>Weekly</span>
                </label>
                <label>
                    <input type="radio" name="period" value="month" <?= $periodType === 'month' ? 'checked' : '' ?>>
                    <span>Monthly</span>
                </label>
            </fieldset>
            <div class="monitoring-period-fields">
                <div class="monitoring-period-field">
                    <label for="monitoring-month">Month</label>
                    <div class="monitoring-period-select">
                        <select class="form-select" id="monitoring-month" name="month">
                            <?php foreach ($periodMonthOptions as $monthValue => $monthLabel): ?>
                                <option value="<?= e($monthValue) ?>" <?= $periodMonth === $monthValue ? 'selected' : '' ?>><?= e($monthLabel) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <i data-lucide="chevron-down" aria-hidden="true"></i>
                    </div>
                </div>
                <div class="monitoring-period-field" id="monitoring-week-field" <?= $periodType === 'month' ? 'hidden' : '' ?>>
                    <label for="monitoring-week">Week of month</label>
                    <div class="monitoring-period-select">
                        <select class="form-select" id="monitoring-week" name="week" <?= $periodType === 'month' ? 'disabled' : '' ?>>
                            <?php for ($weekOption = 1; $weekOption <= $weekCount; $weekOption++): ?>
                                <?php $weekOptionStart = ($weekOption - 1) * 7 + 1; $weekOptionEnd = min($daysInMonth, $weekOptionStart + 6); ?>
                                <option value="<?= $weekOption ?>" <?= $periodWeek === $weekOption ? 'selected' : '' ?>>Week <?= $weekOption ?> · <?= e($monthStart->format('M')) ?> <?= $weekOptionStart ?>–<?= $weekOptionEnd ?></option>
                            <?php endfor; ?>
                        </select>
                        <i data-lucide="chevron-down" aria-hidden="true"></i>
                    </div>
                </div>
            </div>
            <noscript><button class="btn btn-primary" type="submit">Update trends</button></noscript>
        </form>
    </section>
    <div class="alert alert-danger mb-3" id="monitoring-trend-error" role="alert" <?= $periodError === null ? 'hidden' : '' ?>><?= e($periodError ?? '') ?></div>
    <div class="alert alert-danger mb-3" id="monitoring-trend-empty" role="status" <?= $periodReadingCount > 0 ? 'hidden' : '' ?>>No sensor readings were recorded for <?= e($periodLabel) ?>. Missing days stay blank; no readings are generated.</div>
    <div class="monitoring-trend-status mb-2" id="monitoring-trend-status" role="status" aria-live="polite"></div>
    <div class="row g-3 mb-3" id="monitoring-trend-charts" aria-busy="false">
        <div class="col-xl-6">
            <div class="card monitoring-chart-card">
                <div class="d-flex justify-content-between align-items-start"><div><h3 class="section-title">Temperature daily average</h3><div class="section-note" id="temperature-period-label"><?= e($periodLabel) ?></div></div><span class="chip chip-warning">°C</span></div>
                <div class="monitoring-chart-wrap"><canvas id="temperature-period" aria-label="Daily average temperature for <?= e($periodLabel) ?>"></canvas></div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="card monitoring-chart-card">
                <div class="d-flex justify-content-between align-items-start"><div><h3 class="section-title">Humidity daily average</h3><div class="section-note" id="humidity-period-label"><?= e($periodLabel) ?></div></div><span class="chip chip-brand">%</span></div>
                <div class="monitoring-chart-wrap"><canvas id="humidity-period" aria-label="Daily average humidity for <?= e($periodLabel) ?>"></canvas></div>
            </div>
        </div>
    </div>
<?php endif; ?>
<div class="row g-3">
    <div class="col-xl-8">
        <div class="card mb-3" data-table-pagination data-table-page="0" data-table-page-size="10">
            <h3 class="section-title" id="recent-readings-title">Recent sensor readings</h3>
            <div class="section-note mb-3" id="recent-readings-note">Latest <?= count($recentReadings) ?> of 30 entries from sensor_logs</div>
            <div class="table-responsive monitoring-table-scroll" id="monitoring-readings-table" data-table-page-list tabindex="0" role="region" aria-labelledby="recent-readings-title">
                <table class="table"><thead><tr><th scope="col">Recorded at</th><th scope="col">Device</th><th scope="col">Temperature</th><th scope="col">Humidity</th><th scope="col">Status</th></tr></thead><tbody id="monitoring-readings-body">
                    <?php foreach ($recentReadings as $reading): $temperatureHigh = (float) $reading['temperature'] > (float) $profile['heat_threshold']; $humidityHigh = (float) $reading['humidity'] > 80; ?>
                        <tr data-table-page-item><td><?= e($reading['recorded_at']) ?></td><td><?= e($reading['device_id']) ?></td><td><?= e($reading['temperature']) ?>°C</td><td><?= e($reading['humidity']) ?>%</td><td><span class="chip <?= $temperatureHigh || $humidityHigh ? 'chip-danger' : 'chip-success' ?>"><?= $temperatureHigh && $humidityHigh ? 'High temperature + humidity' : ($temperatureHigh ? 'High temperature' : ($humidityHigh ? 'High humidity' : 'Safe')) ?></span></td></tr>
                    <?php endforeach; ?>
                    <?php if (!$readings): ?><tr><td colspan="5" class="text-center text-muted py-5">No sensor readings yet.</td></tr><?php endif; ?>
                </tbody></table>
            </div>
            <nav class="table-pagination" aria-label="Recent sensor reading pages" data-table-page-controls hidden>
                <button class="btn btn-sm btn-outline-secondary table-page-button" type="button" data-table-page-step="-1" aria-controls="monitoring-readings-table" aria-label="Previous readings" disabled>
                    <i data-lucide="chevron-left" aria-hidden="true"></i><span>Previous</span>
                </button>
                <span class="table-pagination-status" data-table-page-status aria-live="polite" aria-atomic="true"></span>
                <button class="btn btn-sm btn-outline-secondary table-page-button" type="button" data-table-page-step="1" aria-controls="monitoring-readings-table" aria-label="Next readings">
                    <span>Next</span><i data-lucide="chevron-right" aria-hidden="true"></i>
                </button>
            </nav>
        </div>
        <div class="card" data-table-pagination data-table-page="0" data-table-page-size="10">
            <h3 class="section-title" id="high-readings-title">High sensor readings</h3>
            <div class="section-note mb-3" id="high-readings-note"><span id="high-readings-count">Latest <?= count($highReadings) ?> of 30 readings exceeding the </span><span id="high-readings-threshold"><?= e($profile['heat_threshold']) ?></span>°C temperature threshold or 80% humidity threshold.</div>
            <div class="table-responsive monitoring-table-scroll" id="monitoring-high-readings-table" data-table-page-list tabindex="0" role="region" aria-labelledby="high-readings-title">
                <table class="table"><thead><tr><th scope="col">Recorded at</th><th scope="col">Device</th><th scope="col">Temperature</th><th scope="col">Humidity</th><th scope="col">High reading</th></tr></thead><tbody id="monitoring-high-readings-body">
                    <?php foreach ($highReadings as $reading): $temperatureHigh = (float) $reading['temperature'] > (float) $profile['heat_threshold']; $humidityHigh = (float) $reading['humidity'] > 80; ?>
                        <tr data-table-page-item><td><?= e($reading['recorded_at']) ?></td><td><?= e($reading['device_id']) ?></td><td><?= e($reading['temperature']) ?>°C</td><td><?= e($reading['humidity']) ?>%</td><td><span class="chip chip-danger"><?= $temperatureHigh && $humidityHigh ? 'Temperature + humidity' : ($temperatureHigh ? 'Temperature' : 'Humidity') ?></span></td></tr>
                    <?php endforeach; ?>
                    <?php if (!$highReadings): ?><tr><td colspan="5" class="text-center text-muted py-5">No high sensor readings recorded.</td></tr><?php endif; ?>
                </tbody></table>
            </div>
            <nav class="table-pagination" aria-label="High sensor reading pages" data-table-page-controls hidden>
                <button class="btn btn-sm btn-outline-secondary table-page-button" type="button" data-table-page-step="-1" aria-controls="monitoring-high-readings-table" aria-label="Previous high readings" disabled>
                    <i data-lucide="chevron-left" aria-hidden="true"></i><span>Previous</span>
                </button>
                <span class="table-pagination-status" data-table-page-status aria-live="polite" aria-atomic="true"></span>
                <button class="btn btn-sm btn-outline-secondary table-page-button" type="button" data-table-page-step="1" aria-controls="monitoring-high-readings-table" aria-label="Next high readings">
                    <span>Next</span><i data-lucide="chevron-right" aria-hidden="true"></i>
                </button>
            </nav>
        </div>
    </div>
    <div class="col-xl-4"><div class="card"><h3 class="section-title">Integration notes</h3><p class="section-note">POST readings to <code>/api/sensor-data.php</code> with the <code>X-Device-Token</code> header. Dashboard polling is read-only and does not expose the device token. Pair and unpair the device in Admin Settings. Online status is inferred from recent reports, not a direct network ping.</p></div></div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
let chartLabels = <?= json_encode($chartLabels, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
const temperatureData = <?= json_encode($temperatures) ?>;
const humidityData = <?= json_encode($humidities) ?>;
const readChartColors = () => {
    const styles = getComputedStyle(document.documentElement);
    const token = (name) => styles.getPropertyValue(name).trim();
    return {
        grid: token('--chart-grid'),
        ink: token('--muted'),
        temperature: token('--chart-temperature'),
        temperatureFill: token('--chart-temperature-fill'),
        humidity: token('--chart-humidity'),
        humidityFill: token('--chart-humidity-fill')
    };
};
let chartColors = readChartColors();
const chartOptions = (label, min, max) => ({ responsive: true, maintainAspectRatio: false, interaction: { intersect: false, mode: 'index' }, plugins: { legend: { display: false }, tooltip: { callbacks: { title: (items) => chartLabels[items[0].dataIndex] || '', label: (context) => `${label}: ${context.parsed.y}` } } }, scales: { x: { grid: { display: false }, ticks: { color: chartColors.ink, maxTicksLimit: 6, callback: (value) => (chartLabels[value] || '').slice(5, 16) } }, y: { min, max, grid: { color: chartColors.grid }, ticks: { color: chartColors.ink } } } });
const temperatureHistoryChart = new Chart(document.getElementById('temperature-history'), { type: 'line', data: { labels: chartLabels, datasets: [{ data: temperatureData, borderColor: chartColors.temperature, backgroundColor: chartColors.temperatureFill, fill: true, tension: .35, pointRadius: 2, pointHoverRadius: 4 }] }, options: chartOptions('Temperature', 0, 60) });
const humidityHistoryChart = new Chart(document.getElementById('humidity-history'), { type: 'line', data: { labels: chartLabels, datasets: [{ data: humidityData, borderColor: chartColors.humidity, backgroundColor: chartColors.humidityFill, fill: true, tension: .35, pointRadius: 2, pointHoverRadius: 4 }] }, options: chartOptions('Humidity', 0, 100) });
const monitoringCharts = [temperatureHistoryChart, humidityHistoryChart];
const refreshMonitoringTheme = () => {
    chartColors = readChartColors();
    monitoringCharts.forEach((chart) => {
        const metric = chart.canvas.id.startsWith('temperature') ? 'temperature' : 'humidity';
        chart.data.datasets[0].borderColor = chartColors[metric];
        chart.data.datasets[0].backgroundColor = chartColors[`${metric}Fill`];
        Object.values(chart.options.scales || {}).forEach((scale) => {
            if (scale.ticks) scale.ticks.color = chartColors.ink;
            if (scale.grid) scale.grid.color = chartColors.grid;
        });
        chart.update('none');
    });
};
window.addEventListener('swinotech:themechange', refreshMonitoringTheme);
let refreshTrendCharts = null;
<?php if ($isAdmin): ?>
let periodChartLabels = <?= json_encode($periodTemperatureLabels, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
let periodReadingCounts = <?= json_encode($periodReadingCounts) ?>;
const periodChartOptions = (unit, max) => ({
    responsive: true,
    maintainAspectRatio: false,
    animation: { duration: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 360 },
    interaction: { intersect: false, mode: 'index' },
    plugins: {
        legend: { display: false },
        tooltip: {
            callbacks: {
                label: (context) => `Daily average: ${context.parsed.y.toFixed(1)} ${unit}`,
                afterLabel: (context) => `${periodReadingCounts[context.dataIndex]} readings`
            }
        }
    },
    scales: {
        x: { grid: { display: false }, ticks: { color: chartColors.ink, maxTicksLimit: periodChartLabels.length > 7 ? 8 : 7, maxRotation: 0 } },
        y: { min: 0, max, grid: { color: chartColors.grid }, ticks: { color: chartColors.ink } }
    }
});
const temperaturePeriodChart = new Chart(document.getElementById('temperature-period'), { type: 'line', data: { labels: periodChartLabels, datasets: [{ data: <?= json_encode($periodTemperatureData) ?>, borderColor: chartColors.temperature, backgroundColor: chartColors.temperatureFill, fill: true, tension: .25, spanGaps: false, pointRadius: 3, pointHoverRadius: 5 }] }, options: periodChartOptions('°C', 60) });
const humidityPeriodChart = new Chart(document.getElementById('humidity-period'), { type: 'line', data: { labels: periodChartLabels, datasets: [{ data: <?= json_encode($periodHumidityData) ?>, borderColor: chartColors.humidity, backgroundColor: chartColors.humidityFill, fill: true, tension: .25, spanGaps: false, pointRadius: 3, pointHoverRadius: 5 }] }, options: periodChartOptions('%', 100) });
monitoringCharts.push(temperaturePeriodChart, humidityPeriodChart);

const trendForm = document.getElementById('monitoring-trend-form');
if (trendForm) {
    const trendModeInputs = trendForm.querySelectorAll('input[name="period"]');
    const trendMonth = document.getElementById('monitoring-month');
    const trendWeek = document.getElementById('monitoring-week');
    const trendWeekField = document.getElementById('monitoring-week-field');
    const trendCharts = document.getElementById('monitoring-trend-charts');
    const trendSummary = document.getElementById('monitoring-trend-summary');
    const trendStatus = document.getElementById('monitoring-trend-status');
    const trendError = document.getElementById('monitoring-trend-error');
    const trendEmpty = document.getElementById('monitoring-trend-empty');
    let trendRequestController = null;

    const selectedTrendMode = () => trendForm.querySelector('input[name="period"]:checked').value;
    const updateWeekOptions = () => {
        const [year, month] = trendMonth.value.split('-').map(Number);
        const daysInSelectedMonth = new Date(year, month, 0).getDate();
        const validWeekCount = Math.ceil(daysInSelectedMonth / 7);
        const selectedWeek = Math.min(Number(trendWeek.value) || 1, validWeekCount);
        const monthLabel = new Intl.DateTimeFormat(undefined, { month: 'short' }).format(new Date(year, month - 1, 1));
        trendWeek.replaceChildren();
        for (let weekNumber = 1; weekNumber <= validWeekCount; weekNumber++) {
            const startDay = ((weekNumber - 1) * 7) + 1;
            const endDay = Math.min(daysInSelectedMonth, startDay + 6);
            const option = new Option(`Week ${weekNumber} · ${monthLabel} ${startDay}–${endDay}`, String(weekNumber));
            trendWeek.add(option);
        }
        trendWeek.value = String(selectedWeek);
    };
    const updateTrendControls = () => {
        const isMonthly = selectedTrendMode() === 'month';
        trendWeekField.hidden = isMonthly;
        trendWeek.disabled = isMonthly;
    };
    const renderTrendData = (data, announceStatus = false) => {
        if (!Array.isArray(data.labels) || !Array.isArray(data.temperatures) || !Array.isArray(data.humidities) || !Array.isArray(data.reading_counts)) {
            throw new Error('Trend response did not contain valid chart data.');
        }

        periodChartLabels = data.labels;
        periodReadingCounts = data.reading_counts;
        temperaturePeriodChart.data.labels = data.labels;
        temperaturePeriodChart.data.datasets[0].data = data.temperatures;
        humidityPeriodChart.data.labels = data.labels;
        humidityPeriodChart.data.datasets[0].data = data.humidities;
        if (announceStatus) {
            temperaturePeriodChart.update();
            humidityPeriodChart.update();
        } else {
            temperaturePeriodChart.update('none');
            humidityPeriodChart.update('none');
        }
        trendSummary.textContent = data.summary;
        document.getElementById('temperature-period-label').textContent = data.period_label;
        document.getElementById('humidity-period-label').textContent = data.period_label;
        document.getElementById('temperature-period').setAttribute('aria-label', `Daily average temperature for ${data.period_label}`);
        document.getElementById('humidity-period').setAttribute('aria-label', `Daily average humidity for ${data.period_label}`);
        trendEmpty.hidden = Number(data.reading_count) > 0;
        trendEmpty.textContent = `No sensor readings were recorded for ${data.period_label}. Missing days stay blank; no readings are generated.`;
        trendError.hidden = true;
        if (announceStatus) trendStatus.textContent = `${data.reading_count} readings loaded.`;
    };
    refreshTrendCharts = renderTrendData;
    const loadTrendData = async () => {
        if (trendRequestController) trendRequestController.abort();
        const controller = new AbortController();
        trendRequestController = controller;
        const query = new URLSearchParams({
            trend_data: '1',
            period: selectedTrendMode(),
            month: trendMonth.value,
            week: trendWeek.value
        });
        const requestUrl = new URL(trendForm.action, window.location.href);
        requestUrl.search = query.toString();
        trendCharts.setAttribute('aria-busy', 'true');
        trendStatus.textContent = 'Updating charts…';
        trendError.hidden = true;
        try {
            const response = await fetch(requestUrl, {
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                signal: controller.signal
            });
            const data = await response.json();
            if (!response.ok) throw new Error(data.error || `Trend request failed (${response.status}).`);
            renderTrendData(data, true);

            const currentUrl = new URL(window.location.href);
            currentUrl.search = new URLSearchParams({
                period: selectedTrendMode(),
                month: trendMonth.value,
                week: trendWeek.value
            }).toString();
            window.history.replaceState({}, '', currentUrl);
        } catch (error) {
            if (error.name !== 'AbortError') {
                console.error(error);
                trendError.textContent = 'Unable to update sensor trends. Please try selecting the period again.';
                trendError.hidden = false;
                trendStatus.textContent = 'Charts could not be updated.';
            }
        } finally {
            if (trendRequestController === controller) {
                trendRequestController = null;
                trendCharts.setAttribute('aria-busy', 'false');
            }
        }
    };

    trendModeInputs.forEach((input) => input.addEventListener('change', () => {
        updateTrendControls();
        loadTrendData();
    }));
    trendMonth.addEventListener('change', () => {
        updateWeekOptions();
        loadTrendData();
    });
    trendWeek.addEventListener('change', loadTrendData);
    updateWeekOptions();
    updateTrendControls();
}
<?php endif; ?>
const readingIntervalUnitInput = document.getElementById('reading-interval-unit');
if (readingIntervalUnitInput) {
    const readingIntervalValueInput = document.getElementById('reading-interval-value');
    const updateReadingIntervalBounds = () => {
        readingIntervalValueInput.min = readingIntervalUnitInput.value === 'minutes' ? '1' : '5';
        readingIntervalValueInput.max = readingIntervalUnitInput.value === 'minutes' ? '60' : '3600';
    };
    readingIntervalUnitInput.addEventListener('change', updateReadingIntervalBounds);
    updateReadingIntervalBounds();
}
let secondsSincePairedDeviceReading = <?= json_encode($devicePresence['age_seconds']) ?>;
let pairedDeviceIsConfigured = <?= json_encode($devicePresence['paired']) ?>;
let pairedDeviceHasReported = <?= json_encode($devicePresence['reading_matches_device']) ?>;
function renderDeviceStatus() {
    const status = document.getElementById('monitor-device-status');
    const lastSeen = document.getElementById('monitor-last-seen');
    const online = pairedDeviceIsConfigured
        && pairedDeviceHasReported
        && secondsSincePairedDeviceReading !== null
        && secondsSincePairedDeviceReading >= 0
        && secondsSincePairedDeviceReading <= <?= $devicePresence['offline_after_seconds'] ?>;
    status.textContent = online ? 'Online' : 'Offline';
    status.className = `chip ${online ? 'chip-success' : 'chip-danger'}`;
    if (secondsSincePairedDeviceReading === null) {
        lastSeen.textContent = 'No report received from the paired device.';
    } else {
        lastSeen.textContent = `Last paired-device report: ${pairedDeviceReportedAt}`;
    }
}
let pairedDeviceReportedAt = <?= json_encode($devicePresence['last_seen']) ?>;
window.setInterval(() => {
    if (!document.hidden && secondsSincePairedDeviceReading !== null) {
        secondsSincePairedDeviceReading += 1;
        renderDeviceStatus();
    }
}, 1000);
const monitoringRefreshButton = document.querySelector('[data-monitoring-refresh]');
if (monitoringRefreshButton) {
    const monitoringRefreshStatus = document.getElementById('monitoring-refresh-status');
    const monitoringRefreshMeta = document.getElementById('monitoring-refresh-meta');
    const monitoringTrendForm = document.getElementById('monitoring-trend-form');
    const refreshInterval = 30000;
    let refreshTimer = null;
    let refreshController = null;

    const updateRefreshTime = () => {
        const time = new Intl.DateTimeFormat(undefined, {
            hour: 'numeric',
            minute: '2-digit',
            second: '2-digit'
        }).format(new Date());
        monitoringRefreshMeta.textContent = `Auto-refreshes every 30 seconds · Last updated ${time}`;
    };
    const createCell = (value) => {
        const cell = document.createElement('td');
        cell.textContent = String(value);
        return cell;
    };
    const createEmptyTableRow = (message) => {
        const row = document.createElement('tr');
        const cell = document.createElement('td');
        cell.colSpan = 5;
        cell.className = 'text-center text-muted py-5';
        cell.textContent = message;
        row.append(cell);
        return row;
    };
    const renderRecentReadings = (readings, heatThreshold) => {
        const body = document.getElementById('monitoring-readings-body');
        body.replaceChildren();
        if (readings.length === 0) {
            body.append(createEmptyTableRow('No sensor readings yet.'));
            return;
        }
        readings.forEach((reading) => {
            const temperatureHigh = Number(reading.temperature) > heatThreshold;
            const humidityHigh = Number(reading.humidity) > 80;
            const statusLabel = temperatureHigh && humidityHigh
                ? 'High temperature + humidity'
                : (temperatureHigh ? 'High temperature' : (humidityHigh ? 'High humidity' : 'Safe'));
            const row = document.createElement('tr');
            row.dataset.tablePageItem = '';
            row.append(
                createCell(reading.recorded_at),
                createCell(reading.device_id),
                createCell(`${reading.temperature}°C`),
                createCell(`${reading.humidity}%`)
            );
            const statusCell = document.createElement('td');
            const statusChip = document.createElement('span');
            statusChip.className = `chip ${temperatureHigh || humidityHigh ? 'chip-danger' : 'chip-success'}`;
            statusChip.textContent = statusLabel;
            statusCell.append(statusChip);
            row.append(statusCell);
            body.append(row);
        });
    };
    const renderHighReadings = (readings, heatThreshold) => {
        const body = document.getElementById('monitoring-high-readings-body');
        body.replaceChildren();
        if (readings.length === 0) {
            body.append(createEmptyTableRow('No high sensor readings recorded.'));
            return;
        }
        readings.forEach((reading) => {
            const temperatureHigh = Number(reading.temperature) > heatThreshold;
            const humidityHigh = Number(reading.humidity) > 80;
            const row = document.createElement('tr');
            row.dataset.tablePageItem = '';
            row.append(
                createCell(reading.recorded_at),
                createCell(reading.device_id),
                createCell(`${reading.temperature}°C`),
                createCell(`${reading.humidity}%`)
            );
            const statusCell = document.createElement('td');
            const statusChip = document.createElement('span');
            statusChip.className = 'chip chip-danger';
            statusChip.textContent = temperatureHigh && humidityHigh
                ? 'Temperature + humidity'
                : (temperatureHigh ? 'Temperature' : 'Humidity');
            statusCell.append(statusChip);
            row.append(statusCell);
            body.append(row);
        });
    };
    const renderMonitoringData = (data) => {
        if (!Array.isArray(data.readings) || !Array.isArray(data.recent_readings) || !Array.isArray(data.high_readings)) {
            throw new Error('Monitoring response did not contain valid readings.');
        }
        const threshold = Number(data.heat_threshold);
        const latest = data.latest;
        const temperature = latest ? Number(latest.temperature) : null;
        const humidity = latest ? Number(latest.humidity) : null;
        document.getElementById('monitor-heat-threshold').textContent = String(data.heat_threshold);
        document.getElementById('high-readings-threshold').textContent = String(data.heat_threshold);
        document.getElementById('recent-readings-note').textContent = `Latest ${data.recent_readings.length} of 30 entries from sensor_logs`;
        document.getElementById('high-readings-count').textContent = `Latest ${data.high_readings.length} of 30 readings exceeding the `;

        const temperatureValue = document.getElementById('monitor-temp');
        const humidityValue = document.getElementById('monitor-humidity');
        temperatureValue.textContent = Number.isFinite(temperature) ? `${temperature} °C` : '—';
        humidityValue.textContent = Number.isFinite(humidity) ? `${humidity} %` : '—';
        document.getElementById('monitor-temp-bar').style.width = Number.isFinite(temperature)
            ? `${Math.min(100, Math.max(0, temperature / 60 * 100))}%`
            : '0%';
        document.getElementById('monitor-humid-bar').style.width = Number.isFinite(humidity)
            ? `${Math.min(100, Math.max(0, humidity))}%`
            : '0%';

        const latestAlert = !latest
            ? 'No readings'
            : (temperature > threshold
                ? 'Heat stress'
                : (humidity < 60 ? 'Low humidity' : (humidity > 80 ? 'High humidity' : 'Safe')));
        const alertStatus = document.getElementById('monitor-alert-status');
        alertStatus.textContent = latestAlert;
        alertStatus.className = `chip ${latestAlert === 'Safe' ? 'chip-success' : (latestAlert === 'No readings' ? 'chip-neutral' : 'chip-warning')}`;

        renderRecentReadings(data.recent_readings, threshold);
        renderHighReadings(data.high_readings, threshold);
        if (window.refreshTablePagination) window.refreshTablePagination();

        const history = data.readings.slice().reverse();
        chartLabels = history.map((reading) => reading.recorded_at);
        temperatureHistoryChart.data.labels = chartLabels;
        temperatureHistoryChart.data.datasets[0].data = history.map((reading) => Number(reading.temperature));
        humidityHistoryChart.data.labels = chartLabels;
        humidityHistoryChart.data.datasets[0].data = history.map((reading) => Number(reading.humidity));
        temperatureHistoryChart.update('none');
        humidityHistoryChart.update('none');
        const historySummary = `Last ${history.length} readings · newest saved: ${data.latest_reading_label || 'none'}`;
        document.getElementById('temperature-history-summary').textContent = historySummary;
        document.getElementById('humidity-history-summary').textContent = historySummary;

        const device = data.device;
        document.getElementById('monitor-device-name').textContent = data.paired_device_name
            || (latest ? latest.device_id : 'No paired device');
        pairedDeviceIsConfigured = Boolean(device.paired);
        pairedDeviceHasReported = Boolean(device.reading_matches_device);
        secondsSincePairedDeviceReading = device.age_seconds === null ? null : Number(device.age_seconds);
        pairedDeviceReportedAt = device.last_seen;
        renderDeviceStatus();

        const currentPeriod = monitoringTrendForm
            ? monitoringTrendForm.querySelector('[name="period"]:checked').value
            : null;
        const currentMonth = monitoringTrendForm ? monitoringTrendForm.querySelector('[name="month"]').value : null;
        const currentWeek = monitoringTrendForm ? monitoringTrendForm.querySelector('[name="week"]').value : null;
        const trendSelectionMatches = monitoringTrendForm
            && data.trend_selection
            && data.trend_selection.period === currentPeriod
            && data.trend_selection.month === currentMonth
            && data.trend_selection.week === currentWeek;
        if (data.trend && refreshTrendCharts && trendSelectionMatches) refreshTrendCharts(data.trend);
    };
    const buildRefreshUrl = () => {
        const url = new URL(window.location.href);
        url.search = '';
        url.hash = '';
        url.searchParams.set('monitoring_data', '1');
        if (monitoringTrendForm) {
            url.searchParams.set('period', monitoringTrendForm.querySelector('[name="period"]:checked').value);
            url.searchParams.set('month', monitoringTrendForm.querySelector('[name="month"]').value);
            url.searchParams.set('week', monitoringTrendForm.querySelector('[name="week"]').value);
        }
        return url;
    };
    const scheduleRefresh = () => {
        if (refreshTimer !== null) window.clearTimeout(refreshTimer);
        refreshTimer = null;
        if (!document.hidden) {
            refreshTimer = window.setTimeout(() => {
                refreshTimer = null;
                refreshMonitoringData(false);
            }, refreshInterval);
        }
    };
    const refreshMonitoringData = async (manual) => {
        if (document.hidden) return;
        if (refreshTimer !== null) {
            window.clearTimeout(refreshTimer);
            refreshTimer = null;
        }
        if (refreshController) refreshController.abort();
        const controller = new AbortController();
        refreshController = controller;
        monitoringRefreshButton.disabled = true;
        monitoringRefreshButton.setAttribute('aria-busy', 'true');
        if (manual) monitoringRefreshStatus.textContent = 'Refreshing monitoring data…';
        try {
            const response = await fetch(buildRefreshUrl(), {
                cache: 'no-store',
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                signal: controller.signal
            });
            const data = await response.json();
            if (!response.ok) throw new Error(data.error || `Monitoring refresh failed (${response.status}).`);
            renderMonitoringData(data);
            updateRefreshTime();
            monitoringRefreshStatus.textContent = manual ? 'Monitoring data refreshed.' : '';
        } catch (error) {
            if (error.name !== 'AbortError' && refreshController === controller) {
                console.error('Unable to refresh monitoring data:', error);
                monitoringRefreshStatus.textContent = 'Unable to refresh monitoring data. Try again.';
            }
        } finally {
            if (refreshController === controller) {
                refreshController = null;
                monitoringRefreshButton.disabled = false;
                monitoringRefreshButton.removeAttribute('aria-busy');
                scheduleRefresh();
            }
        }
    };

    monitoringRefreshButton.addEventListener('click', () => refreshMonitoringData(true));
    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            if (refreshTimer !== null) window.clearTimeout(refreshTimer);
            refreshTimer = null;
            if (refreshController) refreshController.abort();
        } else {
            refreshMonitoringData(false);
        }
    });
    updateRefreshTime();
    scheduleRefresh();
}
</script>
<?php require __DIR__ . '/../includes/footer.php'; ?>
