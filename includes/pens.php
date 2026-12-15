<?php
declare(strict_types=1);

const PEN_ALMOST_FULL_PERCENT = 80;

function normalize_pen_number(string $penNumber): ?string
{
    $penNumber = trim($penNumber);
    if (
        $penNumber === ''
        || strlen($penNumber) > 50
        || preg_match('/^[0-9]+$/D', $penNumber) !== 1
        || trim($penNumber, '0') === ''
    ) {
        return null;
    }

    return $penNumber;
}

function normalize_pen_label(string $penLabel): ?string
{
    $penLabel = trim($penLabel);

    return preg_match('/\A[^\r\n]{0,100}\z/u', $penLabel) === 1 ? $penLabel : null;
}

function pen_display_name(?string $penName, ?string $penLabel = null): string
{
    $penName = trim((string) $penName);
    if ($penName === '') {
        return 'Unassigned';
    }
    if (preg_match('/^Pen\s+([0-9]+)$/i', $penName, $matches) === 1) {
        $penName = $matches[1];
    }

    $displayName = ctype_digit($penName) ? 'Pen ' . $penName : $penName;
    $penLabel = trim((string) $penLabel);

    return $penLabel === '' ? $displayName : $displayName . ' · ' . $penLabel;
}

function pen_capacity_state(int $occupancy, int $capacity): string
{
    if ($capacity < 1 || $occupancy >= $capacity) {
        return 'full';
    }

    return $occupancy * 100 >= $capacity * PEN_ALMOST_FULL_PERCENT
        ? 'almost_full'
        : 'available';
}

function pen_summaries(PDO $pdo): array
{
    $statement = $pdo->query(
        "SELECT pen.pen_id, pen.pen_name, pen.pen_label, pen.capacity, pen.is_active,
                COUNT(CASE WHEN pig.status = 'active' THEN 1 END) AS occupancy
         FROM pens pen
         LEFT JOIN pigs pig ON pig.pen_id = pen.pen_id
         GROUP BY pen.pen_id, pen.pen_name, pen.pen_label, pen.capacity, pen.is_active
         ORDER BY pen.is_active DESC, CAST(pen.pen_name AS UNSIGNED), pen.pen_name"
    );
    $pens = $statement->fetchAll();

    foreach ($pens as &$pen) {
        $pen['pen_id'] = (int) $pen['pen_id'];
        $pen['capacity'] = (int) $pen['capacity'];
        $pen['occupancy'] = (int) $pen['occupancy'];
        $pen['is_active'] = (bool) $pen['is_active'];
        $pen['display_name'] = pen_display_name((string) $pen['pen_name'], (string) $pen['pen_label']);
        $pen['occupancy_percent'] = min(100, round($pen['occupancy'] / max(1, $pen['capacity']) * 100, 1));
        $pen['state'] = pen_capacity_state($pen['occupancy'], $pen['capacity']);
        $pen['available_slots'] = max(0, $pen['capacity'] - $pen['occupancy']);
    }
    unset($pen);

    return $pens;
}

function pen_capacity_stats(PDO $pdo): array
{
    $stats = [
        'active_pens' => 0,
        'archived_pens' => 0,
        'available_pens' => 0,
        'occupied' => 0,
        'capacity' => 0,
        'available_spaces' => 0,
        'almost_full' => 0,
        'full' => 0,
        'unassigned_pigs' => 0,
        'occupancy_percent' => 0.0,
    ];

    foreach (pen_summaries($pdo) as $pen) {
        if (!$pen['is_active']) {
            $stats['archived_pens']++;
            continue;
        }

        $stats['active_pens']++;
        $stats['occupied'] += $pen['occupancy'];
        $stats['capacity'] += $pen['capacity'];
        $stats['available_spaces'] += $pen['available_slots'];
        if ($pen['state'] === 'available') {
            $stats['available_pens']++;
        } elseif ($pen['state'] === 'almost_full') {
            $stats['almost_full']++;
        } elseif ($pen['state'] === 'full') {
            $stats['full']++;
        }
    }

    $unassignedStatement = $pdo->query(
        "SELECT COUNT(*) FROM pigs WHERE status = 'active' AND pen_id IS NULL"
    );
    $stats['unassigned_pigs'] = (int) $unassignedStatement->fetchColumn();
    $stats['occupancy_percent'] = $stats['capacity'] > 0
        ? min(100, round($stats['occupied'] / $stats['capacity'] * 100, 1))
        : 0.0;

    return $stats;
}

function pen_summary(PDO $pdo, int $penId): ?array
{
    foreach (pen_summaries($pdo) as $pen) {
        if ($pen['pen_id'] === $penId) {
            return $pen;
        }
    }

    return null;
}

function pen_lock_and_validate_capacity(
    PDO $pdo,
    int $penId,
    int $incomingCount = 1,
    array $excludedPigIds = [],
    bool $allowInactive = false
): array {
    if (!$pdo->inTransaction()) {
        throw new LogicException('Pen capacity must be checked inside a transaction.');
    }
    if ($penId < 1 || $incomingCount < 0) {
        throw new InvalidArgumentException('Choose a valid pen.');
    }

    $penStatement = $pdo->prepare(
        'SELECT pen_id, pen_name, pen_label, capacity, is_active
         FROM pens
         WHERE pen_id = :pen_id
         FOR UPDATE'
    );
    $penStatement->execute(['pen_id' => $penId]);
    $pen = $penStatement->fetch();
    if (!$pen) {
        throw new InvalidArgumentException('The selected pen no longer exists.');
    }
    if (!(bool) $pen['is_active'] && !$allowInactive) {
        throw new InvalidArgumentException('The selected pen is archived and cannot receive pigs.');
    }

    $parameters = ['pen_id' => $penId];
    $excludedPigIds = array_values(array_unique(array_filter(
        array_map('intval', $excludedPigIds),
        static fn (int $id): bool => $id > 0
    )));
    $excludeClause = '';
    if ($excludedPigIds) {
        $placeholders = [];
        foreach ($excludedPigIds as $index => $excludedPigId) {
            $key = 'excluded_pig_' . $index;
            $placeholders[] = ':' . $key;
            $parameters[$key] = $excludedPigId;
        }
        $excludeClause = ' AND pig_id NOT IN (' . implode(', ', $placeholders) . ')';
    }

    $occupancyStatement = $pdo->prepare(
        "SELECT COUNT(*)
         FROM pigs
         WHERE pen_id = :pen_id AND status = 'active'{$excludeClause}"
    );
    $occupancyStatement->execute($parameters);
    $occupancy = (int) $occupancyStatement->fetchColumn();
    $capacity = (int) $pen['capacity'];
    if ($capacity < 1 || $occupancy + $incomingCount > $capacity) {
        $remaining = max(0, $capacity - $occupancy);
        throw new InvalidArgumentException(
            $remaining === 0
                ? pen_display_name((string) $pen['pen_name'], (string) $pen['pen_label']) . ' is full. Choose a pen with available capacity.'
                : pen_display_name((string) $pen['pen_name'], (string) $pen['pen_label']) . ' has room for only ' . $remaining . ' more pig' . ($remaining === 1 ? '' : 's') . '.'
        );
    }

    return [
        'pen_id' => (int) $pen['pen_id'],
        'pen_name' => (string) $pen['pen_name'],
        'pen_label' => (string) $pen['pen_label'],
        'display_name' => pen_display_name((string) $pen['pen_name'], (string) $pen['pen_label']),
        'capacity' => $capacity,
        'occupancy' => $occupancy,
        'is_active' => (bool) $pen['is_active'],
    ];
}
