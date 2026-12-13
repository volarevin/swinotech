<?php
declare(strict_types=1);

function pig_category_prefix(string $category): string
{
    $prefixes = [
        'boar' => 'B',
        'fattener' => 'F',
        'sow' => 'S',
        'piglet' => 'P',
    ];

    if (!isset($prefixes[$category])) {
        throw new InvalidArgumentException('Choose a valid pig category.');
    }

    return $prefixes[$category];
}

function pig_tag(int $number, string $category): string
{
    return pig_category_prefix($category) . '-' . str_pad((string) $number, 3, '0', STR_PAD_LEFT);
}

function reserve_pig_number(PDO $pdo, ?int $requestedNumber = null, ?int $exceptPigId = null): int
{
    if (!$pdo->inTransaction()) {
        throw new LogicException('Pig tag numbers must be reserved inside a transaction.');
    }

    $counterStatement = $pdo->query(
        'SELECT last_number FROM pig_tag_counter WHERE counter_id = 1 FOR UPDATE'
    );
    $lastNumber = $counterStatement->fetchColumn();
    if ($lastNumber === false) {
        throw new RuntimeException('The pig tag counter has not been initialized.');
    }
    $lastNumber = (int) $lastNumber;

    if ($requestedNumber === null) {
        if ($lastNumber >= 999999) {
            throw new RuntimeException('The available pig tag numbers have been exhausted.');
        }
        $number = $lastNumber + 1;
    } else {
        if ($requestedNumber < 1 || $requestedNumber > 999999) {
            throw new InvalidArgumentException('Tag number must be a whole number between 1 and 999999.');
        }

        $sql = 'SELECT COUNT(*) FROM pigs WHERE tag_sequence = :sequence';
        $parameters = ['sequence' => $requestedNumber];
        if ($exceptPigId !== null) {
            $sql .= ' AND pig_id <> :pig_id';
            $parameters['pig_id'] = $exceptPigId;
        }
        $check = $pdo->prepare($sql);
        $check->execute($parameters);
        if ((int) $check->fetchColumn() > 0) {
            throw new InvalidArgumentException('That tag number is already in use. Choose another number.');
        }
        $number = $requestedNumber;
    }

    if ($number > $lastNumber) {
        $updateCounter = $pdo->prepare(
            'UPDATE pig_tag_counter SET last_number = :last_number WHERE counter_id = 1'
        );
        $updateCounter->execute(['last_number' => $number]);
        if ($updateCounter->rowCount() !== 1) {
            throw new RuntimeException('Unable to reserve the next pig tag number.');
        }
    }

    return $number;
}

function valid_pig_birth_date(string $birthDate): bool
{
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/D', $birthDate)) {
        return false;
    }

    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $birthDate);
    return $date !== false
        && $date->format('Y-m-d') === $birthDate
        && $birthDate <= (new DateTimeImmutable('today'))->format('Y-m-d');
}
