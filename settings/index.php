<?php
require __DIR__ . '/../includes/auth.php';
require_role('admin');
require __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/dashboard-data.php';
require_once __DIR__ . '/../includes/sensor-device-status.php';

$pageTitle = 'Settings';
$profile = dashboard_profile($pdo);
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
$readingIntervalSeconds = sensor_reading_interval_seconds($pdo);
$deviceStatement = $pdo->query('SELECT device_name, device_token FROM device_settings WHERE setting_id = 1');
$device = $deviceStatement->fetch() ?: ['device_name' => '', 'device_token' => ''];
$pairedDeviceName = trim((string) $device['device_token']) !== '' ? (string) $device['device_name'] : null;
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
$currentUser = ['username' => (string) ($_SESSION['username'] ?? '')];
$profileError = null;
$credentialError = null;
$deviceError = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (($_POST['action'] ?? '') === 'device_unpair') {
        try {
            $pdo->exec('DELETE FROM device_settings WHERE setting_id = 1');
            flash('success', 'Device unpaired. It can no longer submit readings until it is paired again.');
            redirect('settings/index.php');
        } catch (PDOException $exception) {
            error_log('SwinoTech device unpairing failed: ' . $exception->getMessage());
            $deviceError = 'Unable to unpair the device.';
        }
    } elseif (($_POST['action'] ?? '') === 'device_pair') {
        $deviceName = trim((string) ($_POST['device_name'] ?? ''));
        if ($deviceName === '' || strlen($deviceName) > 100) {
            $deviceError = 'Device name is required and must be 100 characters or fewer.';
        } else {
            try {
                $deviceToken = bin2hex(random_bytes(24));
                $statement = $pdo->prepare('INSERT INTO device_settings (setting_id, device_name, device_token) VALUES (1, :device_name, :device_token) ON DUPLICATE KEY UPDATE device_name = VALUES(device_name), device_token = VALUES(device_token)');
                $statement->execute(['device_name' => $deviceName, 'device_token' => $deviceToken]);
                flash('success', 'Device paired. Copy the displayed token into the device configuration.');
                redirect('settings/index.php');
            } catch (PDOException | \Random\RandomException $exception) {
                error_log('SwinoTech device pairing failed: ' . $exception->getMessage());
                $deviceError = 'Unable to pair the device.';
            }
        }
    } elseif (($_POST['action'] ?? '') === 'device') {
        $device = [
            'device_name' => trim((string) ($_POST['device_name'] ?? '')),
            'device_token' => trim((string) ($_POST['device_token'] ?? '')),
        ];
        if ($device['device_name'] === '' || strlen($device['device_name']) > 100) {
            $deviceError = 'Device name is required and must be 100 characters or fewer.';
        } elseif (strlen($device['device_token']) < 16 || strlen($device['device_token']) > 255) {
            $deviceError = 'The device token must be between 16 and 255 characters.';
        } elseif (!preg_match('/^[A-Za-z0-9._:-]+$/', $device['device_token'])) {
            $deviceError = 'The device token may contain only letters, numbers, dots, underscores, colons, and hyphens.';
        } else {
            try {
                $statement = $pdo->prepare('INSERT INTO device_settings (setting_id, device_name, device_token) VALUES (1, :device_name, :device_token) ON DUPLICATE KEY UPDATE device_name = VALUES(device_name), device_token = VALUES(device_token)');
                $statement->execute($device);
                flash('success', 'Device integration settings updated.');
                redirect('settings/index.php');
            } catch (PDOException $exception) {
                $deviceError = 'Unable to update the device integration settings.';
            }
        }
    } elseif (($_POST['action'] ?? '') === 'credentials') {
        $currentUser['username'] = trim((string) ($_POST['username'] ?? ''));
        $currentPassword = (string) ($_POST['current_password'] ?? '');
        $newPassword = (string) ($_POST['new_password'] ?? '');
        $confirmPassword = (string) ($_POST['confirm_password'] ?? '');
        $userStatement = $pdo->prepare('SELECT username, password FROM users WHERE user_id = :user_id');
        $userStatement->execute(['user_id' => (int) $_SESSION['user_id']]);
        $user = $userStatement->fetch();

        if ($currentUser['username'] === '' || !preg_match('/^[A-Za-z0-9._-]{3,100}$/', $currentUser['username'])) {
            $credentialError = 'Username must be 3–100 characters and use only letters, numbers, dots, underscores, or hyphens.';
        } elseif (!$user || !password_verify($currentPassword, $user['password'])) {
            $credentialError = 'Enter your current password to confirm this change.';
        } elseif ($newPassword !== '' && strlen($newPassword) < 8) {
            $credentialError = 'The new password must be at least 8 characters.';
        } elseif ($newPassword !== $confirmPassword) {
            $credentialError = 'The new password and confirmation do not match.';
        } else {
            try {
                $fields = ['username = :username'];
                $parameters = ['username' => $currentUser['username'], 'user_id' => (int) $_SESSION['user_id']];
                if ($newPassword !== '') {
                    $fields[] = 'password = :password';
                    $parameters['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
                }
                $statement = $pdo->prepare('UPDATE users SET ' . implode(', ', $fields) . ' WHERE user_id = :user_id');
                $statement->execute($parameters);
                $_SESSION['username'] = $currentUser['username'];
                flash('success', 'User credentials updated.');
                redirect('settings/index.php');
            } catch (PDOException $exception) {
                $credentialError = $exception->getCode() === '23000' ? 'That username is already in use.' : 'Unable to update the user credentials.';
            }
        }
    } else {
        $profile = [
            'farm_name' => trim((string) ($_POST['farm_name'] ?? '')),
            'owner_name' => trim((string) ($_POST['owner_name'] ?? '')),
            'location' => trim((string) ($_POST['location'] ?? '')),
            'heat_threshold' => trim((string) ($_POST['heat_threshold'] ?? '')),
            'due_soon_days' => trim((string) ($_POST['due_soon_days'] ?? '')),
        ];

        if ($profile['farm_name'] === '' || $profile['owner_name'] === '' || $profile['location'] === '') {
            $profileError = 'Farm name, owner name, and location are required.';
        } elseif (!is_numeric($profile['heat_threshold']) || (float) $profile['heat_threshold'] < 0 || (float) $profile['heat_threshold'] > 100) {
            $profileError = 'Heat threshold must be between 0 and 100°C.';
        } elseif (filter_var($profile['due_soon_days'], FILTER_VALIDATE_INT) === false || (int) $profile['due_soon_days'] < 1 || (int) $profile['due_soon_days'] > 30) {
            $profileError = 'Due-soon days must be a whole number between 1 and 30.';
        } else {
            try {
                $statement = $pdo->prepare('INSERT INTO farm_profile (profile_id, farm_name, owner_name, location, heat_threshold, due_soon_days) VALUES (1, :farm_name, :owner_name, :location, :heat_threshold, :due_soon_days) ON DUPLICATE KEY UPDATE farm_name = VALUES(farm_name), owner_name = VALUES(owner_name), location = VALUES(location), heat_threshold = VALUES(heat_threshold), due_soon_days = VALUES(due_soon_days)');
                $statement->execute([
                    'farm_name' => $profile['farm_name'],
                    'owner_name' => $profile['owner_name'],
                    'location' => $profile['location'],
                    'heat_threshold' => (float) $profile['heat_threshold'],
                    'due_soon_days' => (int) $profile['due_soon_days'],
                ]);
                flash('success', 'Farm profile updated.');
                redirect('settings/index.php');
            } catch (PDOException $exception) {
                $profileError = 'Unable to update the farm profile.';
            }
        }

        $profile['heat_threshold'] = (string) $profile['heat_threshold'];
        $profile['due_soon_days'] = (string) $profile['due_soon_days'];
    }
}

require __DIR__ . '/../includes/header.php';
?>
<div class="page-heading"><div><p class="eyebrow">Administration</p><h2>Settings</h2><p>Manage the farm profile and device integration settings.</p></div></div>
<?php if ($profileError): ?><div class="alert alert-danger"><?= e($profileError) ?></div><?php endif; ?>
<?php if ($credentialError): ?><div class="alert alert-danger"><?= e($credentialError) ?></div><?php endif; ?>
<?php if ($deviceError): ?><div class="alert alert-danger"><?= e($deviceError) ?></div><?php endif; ?>
<div class="row g-3 settings-card-row">
    <div class="col-xl-6 d-flex">
        <div class="card settings-card w-100">
            <div class="settings-card-heading"><h3 class="section-title">Farm profile</h3><span class="metric-icon metric-brand"><i data-lucide="building-2" aria-hidden="true"></i></span></div>
            <div class="section-note mb-3">These values are stored in the farm profile and used by the dashboard and alerts.</div>
            <form method="post" class="row g-3 settings-form">
                <input type="hidden" name="action" value="profile">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <div class="col-12"><label class="form-label">Farm name<input class="form-control" name="farm_name" required value="<?= e($profile['farm_name']) ?>"></label></div>
                <div class="col-md-6"><label class="form-label">Owner name<input class="form-control" name="owner_name" required value="<?= e($profile['owner_name']) ?>"></label></div>
                <div class="col-md-6"><label class="form-label">Location<input class="form-control" name="location" required value="<?= e($profile['location']) ?>"></label></div>
                <div class="col-md-6"><label class="form-label">Heat threshold (°C)<input class="form-control" type="number" name="heat_threshold" min="0" max="100" step=".01" required value="<?= e($profile['heat_threshold']) ?>"></label></div>
                <div class="col-md-6"><label class="form-label">Due soon (days)<input class="form-control" type="number" name="due_soon_days" min="1" max="30" step="1" required value="<?= e($profile['due_soon_days']) ?>"></label></div>
                <div class="col-12 settings-actions"><button class="btn btn-primary primary-action">Save changes</button></div>
            </form>
        </div>
    </div>
    <div class="col-xl-6 d-flex">
        <div class="card settings-card w-100">
                <div class="settings-card-heading"><h3 class="section-title">User credentials</h3><span class="metric-icon metric-clay"><i data-lucide="user-round-cog" aria-hidden="true"></i></span></div>
                <div class="section-note mb-3">Update the signed-in administrator account. Your current password is required for verification.</div>
                <form method="post" class="row g-3 settings-form">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="credentials">
                    <div class="col-12"><label class="form-label">Username<input class="form-control" name="username" maxlength="100" autocomplete="username" required value="<?= e($currentUser['username']) ?>"></label></div>
                    <div class="col-12"><label class="form-label">Current password<input class="form-control" type="password" name="current_password" autocomplete="current-password" required></label></div>
                    <div class="col-md-6"><label class="form-label">New password <span class="text-muted fw-normal">(optional)</span><input class="form-control" type="password" name="new_password" minlength="8" autocomplete="new-password"></label></div>
                    <div class="col-md-6"><label class="form-label">Confirm new password<input class="form-control" type="password" name="confirm_password" minlength="8" autocomplete="new-password"></label></div>
                    <div class="col-12"><div class="form-text">Leave the new password fields blank if you only want to change the username.</div></div>
                    <div class="col-12 settings-actions"><button class="btn btn-primary primary-action">Update credentials</button></div>
                </form>
            </div>
        </div>
    <div class="col-12">
        <div class="card">
            <div class="settings-card-heading"><h3 class="section-title">Device integration</h3><span class="metric-icon metric-success"><i data-lucide="cpu" aria-hidden="true"></i></span></div>
            <div class="section-note mb-3">A saved token means the device is paired, not necessarily online. Online status requires a report within the last <?= $devicePresence['offline_after_seconds'] ?> seconds, based on the saved ESP32 reading interval.</div>
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <span class="chip <?= $devicePresence['paired'] ? 'chip-success' : 'chip-neutral' ?>" id="settings-device-pair-status"><?= $devicePresence['paired'] ? 'Paired' : 'Not paired' ?></span>
                <span class="chip <?= $devicePresence['online'] ? 'chip-success' : 'chip-danger' ?>" id="settings-device-connection-status"><?= $devicePresence['online'] ? 'Online' : 'Offline' ?></span>
            </div>
            <div class="section-note mb-3" id="settings-device-last-seen"><?= $devicePresence['last_seen'] ? 'Last paired-device report: ' . e($devicePresence['last_seen']) : 'No report received from the paired device.' ?></div>
            <form id="device-settings-form" method="post" class="row g-3">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <div class="col-md-5"><label class="form-label" for="device-name">Device name</label><input class="form-control" id="device-name" name="device_name" maxlength="100" required value="<?= e($device['device_name']) ?>"></div>
                <div class="col-md-7">
                    <label class="form-label" for="device-token">Pairing token</label>
                    <div class="input-group">
                        <input class="form-control" id="device-token" name="device_token" type="text" maxlength="255" pattern="[A-Za-z0-9._:-]*" value="<?= e($device['device_token']) ?>" aria-describedby="device-token-help device-token-copy-status">
                        <button class="btn btn-outline-secondary" type="button" id="copy-device-token">Copy token</button>
                        <button class="btn btn-outline-secondary" type="submit" name="action" value="device_pair">Pair / rotate</button>
                    </div>
                    <div class="form-text" id="device-token-help">The token is shown for copying and sent in the <code>X-Device-Token</code> header to <code>/SwinoTech/api/sensor-data.php</code>.</div>
                    <div class="form-text" id="device-token-copy-status" role="status" aria-live="polite"></div>
                </div>
            </form>
            <?php if ($devicePresence['paired']): ?>
                <form id="device-unpair-form" method="post" aria-label="Unpair device">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="device_unpair">
                </form>
            <?php endif; ?>
            <div class="d-flex flex-wrap gap-2 mt-3">
                <button class="btn btn-primary primary-action" type="submit" form="device-settings-form" name="action" value="device">Save device settings</button>
                <?php if ($devicePresence['paired']): ?>
                    <button class="btn btn-danger primary-action" type="submit" form="device-unpair-form" data-confirm-dialog="Unpair this device? It will no longer be able to submit readings.">Unpair device</button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<script>
const tokenInput = document.getElementById('device-token');
const copyTokenButton = document.getElementById('copy-device-token');
const copyTokenStatus = document.getElementById('device-token-copy-status');
copyTokenButton.addEventListener('click', async () => {
    if (tokenInput.value === '') {
        copyTokenStatus.textContent = 'There is no pairing token to copy.';
        return;
    }
    try {
        await navigator.clipboard.writeText(tokenInput.value);
        copyTokenStatus.textContent = 'Pairing token copied.';
    } catch (error) {
        console.error('Unable to copy the device token:', error);
        copyTokenStatus.textContent = 'Copy failed. Select the token and copy it manually.';
        tokenInput.focus();
        tokenInput.select();
    }
});

const pairStatus = document.getElementById('settings-device-pair-status');
const connectionStatus = document.getElementById('settings-device-connection-status');
const lastSeenStatus = document.getElementById('settings-device-last-seen');
let secondsSincePairedDeviceReading = <?= json_encode($devicePresence['age_seconds']) ?>;
let pairedDeviceIsConfigured = <?= json_encode($devicePresence['paired']) ?>;
let pairedDeviceHasReported = <?= json_encode($devicePresence['reading_matches_device']) ?>;
let pairedDeviceReportedAt = <?= json_encode($devicePresence['last_seen']) ?>;
let deviceOfflineAfterSeconds = <?= json_encode($devicePresence['offline_after_seconds']) ?>;
let statusUnavailable = false;
let statusTimer = null;
let statusRequestInProgress = false;
function renderDeviceStatus() {
    if (statusUnavailable) {
        connectionStatus.textContent = 'Unavailable';
        connectionStatus.className = 'chip chip-neutral';
        lastSeenStatus.textContent = 'Unable to check the latest device report.';
        return;
    }
    const isOnline = pairedDeviceIsConfigured
        && pairedDeviceHasReported
        && secondsSincePairedDeviceReading !== null
        && secondsSincePairedDeviceReading >= 0
        && secondsSincePairedDeviceReading <= deviceOfflineAfterSeconds;
    pairStatus.textContent = pairedDeviceIsConfigured ? 'Paired' : 'Not paired';
    pairStatus.className = `chip ${pairedDeviceIsConfigured ? 'chip-success' : 'chip-neutral'}`;
    connectionStatus.textContent = isOnline ? 'Online' : 'Offline';
    connectionStatus.className = `chip ${isOnline ? 'chip-success' : 'chip-danger'}`;
    lastSeenStatus.textContent = pairedDeviceReportedAt
        ? `Last paired-device report: ${pairedDeviceReportedAt}`
        : 'No report received from the paired device.';
}
async function refreshDeviceStatus() {
    if (document.hidden || statusRequestInProgress) return;
    statusRequestInProgress = true;
    try {
        const response = await fetch('/SwinoTech/api/sensor-data.php');
        if (!response.ok) throw new Error(`Sensor request failed with status ${response.status}`);
        const reading = await response.json();
        statusUnavailable = false;
        pairedDeviceIsConfigured = reading.device_paired === true;
        pairedDeviceHasReported = reading.device_reading_matches === true;
        secondsSincePairedDeviceReading = reading.device_age_seconds === null ? null : Number(reading.device_age_seconds);
        pairedDeviceReportedAt = reading.device_last_seen;
        if (Number.isInteger(reading.device_offline_after_seconds) && reading.device_offline_after_seconds > 0) {
            deviceOfflineAfterSeconds = reading.device_offline_after_seconds;
        }
        renderDeviceStatus();
    } catch (error) {
        console.error('Unable to refresh device status:', error);
        statusUnavailable = true;
        renderDeviceStatus();
    } finally {
        statusRequestInProgress = false;
        if (!document.hidden) statusTimer = window.setTimeout(refreshDeviceStatus, 10000);
    }
}
document.addEventListener('visibilitychange', () => {
    if (document.hidden && statusTimer !== null) {
        window.clearTimeout(statusTimer);
        statusTimer = null;
    } else if (!document.hidden && statusTimer === null) {
        refreshDeviceStatus();
    }
});
window.setInterval(() => {
    if (secondsSincePairedDeviceReading !== null) {
        secondsSincePairedDeviceReading += 1;
        renderDeviceStatus();
    }
}, 1000);
statusTimer = window.setTimeout(refreshDeviceStatus, 10000);
</script>
<?php require __DIR__ . '/../includes/footer.php'; ?>
