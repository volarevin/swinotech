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
$settings = $pdo->query('SELECT refresh_interval_seconds FROM monitoring_settings WHERE setting_id = 1')->fetch();
$refreshIntervalSeconds = (int) ($settings['refresh_interval_seconds'] ?? 10);
$refreshIntervalUnit = $refreshIntervalSeconds >= 60 && $refreshIntervalSeconds % 60 === 0 ? 'minutes' : 'seconds';
$refreshIntervalValue = (string) ($refreshIntervalUnit === 'minutes' ? $refreshIntervalSeconds / 60 : $refreshIntervalSeconds);
$intervalError = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_role('admin');
    verify_csrf();

    $rawInterval = $_POST['refresh_interval_value'] ?? '';
    $refreshIntervalValue = is_scalar($rawInterval) ? trim((string) $rawInterval) : '';
    $rawUnit = $_POST['refresh_interval_unit'] ?? '';
    $refreshIntervalUnit = is_scalar($rawUnit) ? (string) $rawUnit : '';
    $minimum = $refreshIntervalUnit === 'minutes' ? 1 : 5;
    $maximum = $refreshIntervalUnit === 'minutes' ? 60 : 3600;
    $parsedInterval = preg_match('/^\d+$/D', $refreshIntervalValue) ? (int) $refreshIntervalValue : false;

    if (!in_array($refreshIntervalUnit, ['seconds', 'minutes'], true) || $parsedInterval === false || $parsedInterval < $minimum || $parsedInterval > $maximum) {
        $intervalError = 'Enter a whole number from 5 to 3,600 seconds or 1 to 60 minutes.';
    } else {
        $candidateIntervalSeconds = $parsedInterval * ($refreshIntervalUnit === 'minutes' ? 60 : 1);
        try {
            $statement = $pdo->prepare(
                'INSERT INTO monitoring_settings (setting_id, refresh_interval_seconds)
                 VALUES (1, :interval_seconds)
                 ON DUPLICATE KEY UPDATE refresh_interval_seconds = VALUES(refresh_interval_seconds)'
            );
            $statement->execute(['interval_seconds' => $candidateIntervalSeconds]);
            flash('success', 'Monitoring refresh interval updated.');
            redirect('monitoring/index.php');
        } catch (PDOException $exception) {
            error_log('Unable to update Monitoring refresh interval: ' . $exception->getMessage());
            $intervalError = 'Unable to save the refresh interval. The existing setting is unchanged.';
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
$devicePresence = sensor_device_status($presenceReading, $pairedDeviceName);
$highReadingsStatement = $pdo->prepare(
    'SELECT * FROM sensor_logs
     WHERE temperature > :heat_threshold OR humidity > 80
     ORDER BY recorded_at DESC, log_id DESC
     LIMIT 50'
);
$highReadingsStatement->execute(['heat_threshold' => (float) $profile['heat_threshold']]);
$highReadings = $highReadingsStatement->fetchAll();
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
$isAdmin = ($_SESSION['role'] ?? '') === 'admin';
require __DIR__ . '/../includes/header.php';
?>
<div class="page-heading monitoring-page-heading">
    <div><p class="eyebrow">IoT environmental monitoring</p><h2>Barn climate</h2><p>ESP32 + DHT22 readings. High temperature is above <?= e($profile['heat_threshold']) ?>°C; high humidity is above 80%. Online status is inferred from a report by the paired device in the last <?= SENSOR_DEVICE_OFFLINE_AFTER_SECONDS ?> seconds.</p></div>
    <div class="monitoring-heading-controls">
        <?php if ($isAdmin): ?>
            <form method="post" class="monitoring-refresh-form" aria-labelledby="refresh-interval-title">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <label class="monitoring-refresh-label" id="refresh-interval-title" for="refresh-interval-value">Refresh every</label>
                <div class="monitoring-refresh-fields">
                    <input class="form-control" id="refresh-interval-value" name="refresh_interval_value" type="number" min="<?= $refreshIntervalUnit === 'minutes' ? 1 : 5 ?>" max="<?= $refreshIntervalUnit === 'minutes' ? 60 : 3600 ?>" step="1" value="<?= e($refreshIntervalValue) ?>" aria-describedby="refresh-interval-help<?= $intervalError ? ' refresh-interval-error' : '' ?>" required>
                    <label class="visually-hidden" for="refresh-interval-unit">Refresh interval unit</label>
                    <select class="form-select" id="refresh-interval-unit" name="refresh_interval_unit" aria-describedby="refresh-interval-help<?= $intervalError ? ' refresh-interval-error' : '' ?>">
                        <option value="seconds" <?= $refreshIntervalUnit === 'seconds' ? 'selected' : '' ?>>Seconds</option>
                        <option value="minutes" <?= $refreshIntervalUnit === 'minutes' ? 'selected' : '' ?>>Minutes</option>
                    </select>
                    <button class="btn btn-outline-secondary" type="submit">Save interval</button>
                </div>
                <span class="visually-hidden" id="refresh-interval-help">Choose 5 to 3,600 seconds or 1 to 60 minutes. This changes page refresh only, not device transmission frequency.</span>
            </form>
            <?php if ($intervalError): ?><div class="alert alert-danger monitoring-interval-error" id="refresh-interval-error" role="alert"><?= e($intervalError) ?></div><?php endif; ?>
        <?php else: ?>
            <span class="section-note">Auto-refresh: every <?= e($refreshIntervalValue) ?> <?= e($refreshIntervalUnit) ?></span>
        <?php endif; ?>
        <div class="monitoring-page-buttons">
            <a class="btn btn-outline-secondary" href="export.php"><i data-lucide="download" aria-hidden="true"></i> Export CSV</a>
            <button class="btn btn-outline-secondary" type="button" onclick="location.reload()">↻ Refresh</button>
        </div>
    </div>
</div>
<div class="row g-3 mb-3 monitoring-summary">
    <div class="col-md-4"><div class="card stat-card dashboard-stat"><div class="stat-top"><span class="metric-icon metric-warning"><i data-lucide="thermometer" aria-hidden="true"></i></span><span class="stat-label">Temperature</span></div><div class="stat-value" id="monitor-temp"><?= e($latest['temperature'] ?? '—') ?><?= $latest ? ' °C' : '' ?></div><div class="environment-track mt-3"><span class="environment-fill temperature" id="monitor-temp-bar" style="width: <?= $latest ? min(100, max(0, ((float) $latest['temperature'] / 60) * 100)) : 0 ?>%"></span></div><div class="stat-note">Heat-stress threshold: above <?= e($profile['heat_threshold']) ?>°C</div></div></div>
    <div class="col-md-4"><div class="card stat-card dashboard-stat"><div class="stat-top"><span class="metric-icon metric-brand"><i data-lucide="droplets" aria-hidden="true"></i></span><span class="stat-label">Air humidity</span></div><div class="stat-value" id="monitor-humidity"><?= e($latest['humidity'] ?? '—') ?><?= $latest ? ' %' : '' ?></div><div class="environment-track mt-3"><span class="environment-fill humidity" id="monitor-humid-bar" style="width: <?= $latest ? min(100, max(0, (float) $latest['humidity'])) : 0 ?>%"></span></div><div class="stat-note">Comfortable range 60–80%</div></div></div>
    <div class="col-md-4"><div class="card stat-card dashboard-stat"><div class="stat-top"><span class="metric-icon metric-success"><i data-lucide="server" aria-hidden="true"></i></span><span class="stat-label">Device</span></div><div class="stat-value fs-3"><?= e($pairedDeviceName ?? ($latest['device_id'] ?? 'No paired device')) ?></div><div class="d-flex align-items-center gap-2 mt-2"><span class="chip <?= $devicePresence['online'] ? 'chip-success' : 'chip-danger' ?>" id="monitor-device-status"><?= $devicePresence['online'] ? 'Online' : 'Offline' ?></span><span class="chip <?= $latestAlert === 'Safe' ? 'chip-success' : ($latestAlert === 'No readings' ? 'chip-neutral' : 'chip-warning') ?>" id="monitor-alert-status"><?= e($latestAlert) ?></span></div><div class="stat-note" id="monitor-last-seen"><?= $devicePresence['last_seen'] ? 'Last paired-device report: ' . e($devicePresence['last_seen']) : 'No report received from the paired device.' ?></div></div></div>
</div>
<div class="row g-3 mb-3">
    <div class="col-xl-6"><div class="card monitoring-chart-card"><div class="d-flex justify-content-between align-items-start"><div><h3 class="section-title">Temperature history</h3><div class="section-note">Last <?= count($chartReadings) ?> readings</div></div><span class="chip chip-warning">°C</span></div><div class="monitoring-chart-wrap"><canvas id="temperature-history" aria-label="Temperature history chart"></canvas></div></div></div>
    <div class="col-xl-6"><div class="card monitoring-chart-card"><div class="d-flex justify-content-between align-items-start"><div><h3 class="section-title">Humidity history</h3><div class="section-note">Last <?= count($chartReadings) ?> readings</div></div><span class="chip chip-brand">%</span></div><div class="monitoring-chart-wrap"><canvas id="humidity-history" aria-label="Humidity history chart"></canvas></div></div></div>
</div>
<div class="row g-3">
    <div class="col-xl-8">
        <div class="card mb-3">
            <h3 class="section-title" id="recent-readings-title">Recent sensor readings</h3>
            <div class="section-note mb-3">Latest <?= count($readings) ?> of 50 entries from sensor_logs</div>
            <div class="table-responsive monitoring-table-scroll" tabindex="0" role="region" aria-labelledby="recent-readings-title">
                <table class="table"><thead><tr><th scope="col">Recorded at</th><th scope="col">Device</th><th scope="col">Temperature</th><th scope="col">Humidity</th><th scope="col">Status</th></tr></thead><tbody>
                    <?php foreach ($readings as $reading): $temperatureHigh = (float) $reading['temperature'] > (float) $profile['heat_threshold']; $humidityHigh = (float) $reading['humidity'] > 80; ?>
                        <tr><td><?= e($reading['recorded_at']) ?></td><td><?= e($reading['device_id']) ?></td><td><?= e($reading['temperature']) ?>°C</td><td><?= e($reading['humidity']) ?>%</td><td><span class="chip <?= $temperatureHigh || $humidityHigh ? 'chip-danger' : 'chip-success' ?>"><?= $temperatureHigh && $humidityHigh ? 'High temperature + humidity' : ($temperatureHigh ? 'High temperature' : ($humidityHigh ? 'High humidity' : 'Safe')) ?></span></td></tr>
                    <?php endforeach; ?>
                    <?php if (!$readings): ?><tr><td colspan="5" class="text-center text-muted py-5">No sensor readings yet.</td></tr><?php endif; ?>
                </tbody></table>
            </div>
        </div>
        <div class="card">
            <h3 class="section-title" id="high-readings-title">High sensor readings</h3>
            <div class="section-note mb-3">Latest <?= count($highReadings) ?> of 50 readings exceeding the <?= e($profile['heat_threshold']) ?>°C temperature threshold or 80% humidity threshold.</div>
            <div class="table-responsive monitoring-table-scroll" tabindex="0" role="region" aria-labelledby="high-readings-title">
                <table class="table"><thead><tr><th scope="col">Recorded at</th><th scope="col">Device</th><th scope="col">Temperature</th><th scope="col">Humidity</th><th scope="col">High reading</th></tr></thead><tbody>
                    <?php foreach ($highReadings as $reading): $temperatureHigh = (float) $reading['temperature'] > (float) $profile['heat_threshold']; $humidityHigh = (float) $reading['humidity'] > 80; ?>
                        <tr><td><?= e($reading['recorded_at']) ?></td><td><?= e($reading['device_id']) ?></td><td><?= e($reading['temperature']) ?>°C</td><td><?= e($reading['humidity']) ?>%</td><td><span class="chip chip-danger"><?= $temperatureHigh && $humidityHigh ? 'Temperature + humidity' : ($temperatureHigh ? 'Temperature' : 'Humidity') ?></span></td></tr>
                    <?php endforeach; ?>
                    <?php if (!$highReadings): ?><tr><td colspan="5" class="text-center text-muted py-5">No high sensor readings recorded.</td></tr><?php endif; ?>
                </tbody></table>
            </div>
        </div>
    </div>
    <div class="col-xl-4"><div class="card"><h3 class="section-title">Integration notes</h3><p class="section-note">POST readings to <code>/api/sensor-data.php</code> with the <code>X-Device-Token</code> header. Dashboard polling is read-only and does not expose the device token. Pair and unpair the device in Admin Settings. Online status is inferred from recent reports, not a direct network ping.</p></div></div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
const chartLabels = <?= json_encode($chartLabels, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
const temperatureData = <?= json_encode($temperatures) ?>;
const humidityData = <?= json_encode($humidities) ?>;
const chartColors = { grid: getComputedStyle(document.documentElement).getPropertyValue('--chart-grid').trim() || '#e9ebef', ink: getComputedStyle(document.documentElement).getPropertyValue('--muted').trim() || '#737982' };
const chartOptions = (label, color, min, max) => ({ responsive: true, maintainAspectRatio: false, interaction: { intersect: false, mode: 'index' }, plugins: { legend: { display: false }, tooltip: { callbacks: { label: (context) => `${label}: ${context.parsed.y}` } } }, scales: { x: { grid: { display: false }, ticks: { color: chartColors.ink, maxTicksLimit: 6 } }, y: { min, max, grid: { color: chartColors.grid }, ticks: { color: chartColors.ink } } } });
new Chart(document.getElementById('temperature-history'), { type: 'line', data: { labels: chartLabels, datasets: [{ data: temperatureData, borderColor: '#c63a48', backgroundColor: '#c63a4826', fill: true, tension: .35, pointRadius: 2, pointHoverRadius: 4 }] }, options: chartOptions('Temperature', '#c63a48', 0, 60) });
new Chart(document.getElementById('humidity-history'), { type: 'line', data: { labels: chartLabels, datasets: [{ data: humidityData, borderColor: '#3276c4', backgroundColor: '#3276c426', fill: true, tension: .35, pointRadius: 2, pointHoverRadius: 4 }] }, options: chartOptions('Humidity', '#3276c4', 0, 100) });
const refreshIntervalUnitInput = document.getElementById('refresh-interval-unit');
if (refreshIntervalUnitInput) {
    const refreshIntervalValueInput = document.getElementById('refresh-interval-value');
    const updateRefreshIntervalBounds = () => {
        refreshIntervalValueInput.min = refreshIntervalUnitInput.value === 'minutes' ? '1' : '5';
        refreshIntervalValueInput.max = refreshIntervalUnitInput.value === 'minutes' ? '60' : '3600';
    };
    refreshIntervalUnitInput.addEventListener('change', updateRefreshIntervalBounds);
    updateRefreshIntervalBounds();
}
let secondsSincePairedDeviceReading = <?= json_encode($devicePresence['age_seconds']) ?>;
let pairedDeviceIsConfigured = <?= json_encode($devicePresence['paired']) ?>;
let pairedDeviceHasReported = <?= json_encode($devicePresence['reading_matches_device']) ?>;
let presenceUnavailable = false;
function renderDeviceStatus() {
    const status = document.getElementById('monitor-device-status');
    const lastSeen = document.getElementById('monitor-last-seen');
    if (presenceUnavailable) {
        status.textContent = 'Unavailable';
        status.className = 'chip chip-neutral';
        return;
    }
    const online = pairedDeviceIsConfigured
        && pairedDeviceHasReported
        && secondsSincePairedDeviceReading !== null
        && secondsSincePairedDeviceReading >= 0
        && secondsSincePairedDeviceReading <= <?= SENSOR_DEVICE_OFFLINE_AFTER_SECONDS ?>;
    status.textContent = online ? 'Online' : 'Offline';
    status.className = `chip ${online ? 'chip-success' : 'chip-danger'}`;
    if (secondsSincePairedDeviceReading === null) {
        lastSeen.textContent = 'No report received from the paired device.';
    } else {
        lastSeen.textContent = `Last paired-device report: ${pairedDeviceReportedAt}`;
    }
}
let pairedDeviceReportedAt = <?= json_encode($devicePresence['last_seen']) ?>;
async function refresh() {
    const response = await fetch('/SwinoTech/api/sensor-data.php');
    if (!response.ok) throw new Error(`Sensor request failed with status ${response.status}`);
    const reading = await response.json();
    window.dispatchEvent(new CustomEvent('swinotech:sensor-status', { detail: reading }));
    presenceUnavailable = false;
    pairedDeviceIsConfigured = reading.device_paired === true;
    pairedDeviceHasReported = reading.device_reading_matches === true;
    secondsSincePairedDeviceReading = reading.device_age_seconds === null ? null : Number(reading.device_age_seconds);
    pairedDeviceReportedAt = reading.device_last_seen;
    renderDeviceStatus();
    if (reading.temperature === null) return;
    document.getElementById('monitor-temp').textContent = `${reading.temperature} °C`;
    document.getElementById('monitor-humidity').textContent = `${reading.humidity} %`;
    document.getElementById('monitor-temp-bar').style.width = `${Math.min(100, Math.max(0, (Number(reading.temperature) / 60) * 100))}%`;
    document.getElementById('monitor-humid-bar').style.width = `${Math.min(100, Math.max(0, Number(reading.humidity)))}%`;
    const alertStatus = reading.alert
        ? (Number(reading.temperature) > Number(reading.heat_threshold) ? 'Heat stress' : reading.humidity_status)
        : 'Safe';
    const alertElement = document.getElementById('monitor-alert-status');
    alertElement.textContent = alertStatus;
    alertElement.className = `chip ${alertStatus === 'Safe' ? 'chip-success' : 'chip-warning'}`;
}
const refreshIntervalMs = <?= json_encode($refreshIntervalSeconds * 1000) ?>;
let refreshTimer = null;
let refreshInProgress = false;
function scheduleRefresh() {
    if (refreshTimer !== null) {
        window.clearTimeout(refreshTimer);
        refreshTimer = null;
    }
    if (!document.hidden && !refreshInProgress) {
        refreshTimer = window.setTimeout(() => {
            refreshTimer = null;
            pollAndSchedule();
        }, refreshIntervalMs);
    }
}
async function pollAndSchedule() {
    if (refreshInProgress) return;
    refreshInProgress = true;
    try {
        await refresh();
    } catch (error) {
        console.error('Unable to refresh monitoring data:', error);
        window.dispatchEvent(new CustomEvent('swinotech:sensor-status-error'));
        presenceUnavailable = true;
        renderDeviceStatus();
    } finally {
        refreshInProgress = false;
        scheduleRefresh();
    }
}
document.addEventListener('visibilitychange', scheduleRefresh);
window.setInterval(() => {
    if (secondsSincePairedDeviceReading !== null) {
        secondsSincePairedDeviceReading += 1;
        renderDeviceStatus();
    }
}, 1000);
scheduleRefresh();
</script>
<?php require __DIR__ . '/../includes/footer.php'; ?>
