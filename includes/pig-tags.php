<?php
declare(strict_types=1);

function next_pig_number(PDO $pdo, string $prefix): int
{
    $statement = $pdo->prepare('SELECT tag_number FROM pigs WHERE tag_number LIKE :prefix');
    $statement->execute(['prefix' => $prefix . '-%']);
    $highest = 0;
    foreach ($statement->fetchAll(PDO::FETCH_COLUMN) as $tag) {
        if (preg_match('/^' . preg_quote($prefix, '/') . '-(\d+)$/i', (string) $tag, $match)) {
            $highest = max($highest, (int) $match[1]);
        }
    }

    $number = $highest + 1;
    do {
        $tag = $prefix . '-' . str_pad((string) $number, 3, '0', STR_PAD_LEFT);
        $check = $pdo->prepare('SELECT COUNT(*) FROM pigs WHERE tag_number = :tag');
        $check->execute(['tag' => $tag]);
        $number++;
    } while ((int) $check->fetchColumn() > 0);

    return $number - 1;
}
