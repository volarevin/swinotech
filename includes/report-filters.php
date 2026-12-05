<?php
declare(strict_types=1);

function report_date_range(array $input): array
{
    $from = report_filter_date($input['from'] ?? '', 'start date');
    $to = report_filter_date($input['to'] ?? '', 'end date');

    if ($from !== null && $to !== null && $from > $to) {
        throw new InvalidArgumentException('The start date must not be after the end date.');
    }

    return ['from' => $from, 'to' => $to];
}

function report_filter_date(mixed $value, string $label): ?string
{
    if (!is_scalar($value)) {
        throw new InvalidArgumentException('Choose a valid ' . $label . '.');
    }

    $value = trim((string) $value);
    if ($value === '') {
        return null;
    }
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/D', $value)) {
        throw new InvalidArgumentException('Choose a valid ' . $label . '.');
    }

    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
    $dateErrors = DateTimeImmutable::getLastErrors();
    $hasErrors = $dateErrors !== false
        && ($dateErrors['warning_count'] > 0 || $dateErrors['error_count'] > 0);
    if ($date === false || $hasErrors || $date->format('Y-m-d') !== $value) {
        throw new InvalidArgumentException('Choose a valid ' . $label . '.');
    }

    return $value;
}

function report_month_range(mixed $value): ?array
{
    if (!is_scalar($value)) {
        throw new InvalidArgumentException('Choose a valid month.');
    }

    $value = trim((string) $value);
    if ($value === '') {
        return null;
    }
    if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/D', $value)) {
        throw new InvalidArgumentException('Choose a valid month.');
    }

    $month = DateTimeImmutable::createFromFormat('!Y-m', $value);
    $dateErrors = DateTimeImmutable::getLastErrors();
    $hasErrors = $dateErrors !== false
        && ($dateErrors['warning_count'] > 0 || $dateErrors['error_count'] > 0);
    if ($month === false || $hasErrors || $month->format('Y-m') !== $value) {
        throw new InvalidArgumentException('Choose a valid month.');
    }

    return [
        'month' => $value,
        'from' => $month->format('Y-m-01'),
        'to_exclusive' => $month->modify('+1 month')->format('Y-m-01'),
    ];
}

function report_year_range(mixed $value): ?array
{
    if (!is_scalar($value)) {
        throw new InvalidArgumentException('Choose a valid year.');
    }

    $value = trim((string) $value);
    if ($value === '') {
        return null;
    }
    if (!preg_match('/^(?!0000)\d{4}$/D', $value)) {
        throw new InvalidArgumentException('Choose a valid year.');
    }

    $year = DateTimeImmutable::createFromFormat('!Y-m-d', $value . '-01-01');
    $dateErrors = DateTimeImmutable::getLastErrors();
    $hasErrors = $dateErrors !== false
        && ($dateErrors['warning_count'] > 0 || $dateErrors['error_count'] > 0);
    if ($year === false || $hasErrors || $year->format('Y') !== $value) {
        throw new InvalidArgumentException('Choose a valid year.');
    }

    return [
        'year' => $value,
        'from' => $year->format('Y-m-d'),
        'to_exclusive' => $year->modify('+1 year')->format('Y-m-d'),
    ];
}

function report_filter_sql(string $column, array $dateRange, ?array $periodRange = null): array
{
    if (!preg_match('/^(?:[A-Za-z_][A-Za-z0-9_]*\.)?[A-Za-z_][A-Za-z0-9_]*$/D', $column)) {
        throw new InvalidArgumentException('Invalid report date column.');
    }

    $conditions = [];
    $parameters = [];
    if ($dateRange['from'] !== null) {
        $conditions[] = $column . ' >= :date_from';
        $parameters['date_from'] = $dateRange['from'];
    }
    if ($dateRange['to'] !== null) {
        $toDate = DateTimeImmutable::createFromFormat('!Y-m-d', $dateRange['to']);
        $conditions[] = $column . ' < :date_to_exclusive';
        $parameters['date_to_exclusive'] = $toDate->modify('+1 day')->format('Y-m-d');
    }
    if ($periodRange !== null) {
        $conditions[] = $column . ' >= :period_from';
        $conditions[] = $column . ' < :period_to_exclusive';
        $parameters['period_from'] = $periodRange['from'];
        $parameters['period_to_exclusive'] = $periodRange['to_exclusive'];
    }

    return [
        'sql' => $conditions ? ' WHERE ' . implode(' AND ', $conditions) : '',
        'parameters' => $parameters,
    ];
}
