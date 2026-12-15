<?php
declare(strict_types=1);

require_once __DIR__ . '/../core/sys/QueueSchedule.cls.php';

use Core\Sys\QueueSchedule;

function same(mixed $actual, mixed $expected, string $description): void
{
    if ($actual !== $expected) {
        throw new RuntimeException($description . ' Expected ' . var_export($expected, true) . ', got ' . var_export($actual, true));
    }
}

$utc = new DateTimeZone('UTC');
$ny = new DateTimeZone('America/New_York');
$start = strtotime('2026-03-07T12:00:00Z');
$policy = QueueSchedule::fromInput(['type' => 'interval', 'interval' => '5 min'], $utc, $start);
same(QueueSchedule::first($policy, $start), $start + 300, 'First interval');
same(QueueSchedule::after($policy, $start, $start + 641), $start + 900, 'Missed intervals do not drift');
same(QueueSchedule::after($policy, $start, $start + 600), $start + 900, 'Future slot must be strictly later than now');
foreach (QueueSchedule::MINUTES as $frequency => $minutes) {
    $legacy = QueueSchedule::fromInput(['type' => 'interval', 'interval' => $frequency], $utc, $start);
    same(QueueSchedule::first($legacy, $start), $start + $minutes * 60, 'Existing duration ' . $frequency);
}
$calendar = QueueSchedule::fromInput(['type' => 'calendar', 'time' => '02:30', 'weekday' => '0'], $ny, $start);
$next = QueueSchedule::first($calendar, $start);
same($next, strtotime('2026-03-08T07:30:00Z'), 'Spring DST moves the nonexistent time forward');
same(QueueSchedule::after($calendar, $next, $next + 70), strtotime('2026-03-09T06:30:00Z'), 'Daily schedule returns to local wall clock');
$calendar = QueueSchedule::fromInput(['type' => 'calendar', 'time' => '01:30', 'weekday' => '7'], $ny, $start);
$fall = QueueSchedule::first($calendar, strtotime('2026-10-31T12:00:00Z'));
same(QueueSchedule::after($calendar, $fall, $fall), strtotime('2026-11-08T06:30:00Z'), 'Fall DST produces one weekly slot');
$once = QueueSchedule::fromInput(['type' => 'once', 'once' => '2026-03-09T10:15'], $ny, $start);
same(QueueSchedule::first($once, $start), strtotime('2026-03-09T14:15:00Z'), 'One-time input uses installation timezone');
same(QueueSchedule::after($once, $start, $start), null, 'One-time schedules never repeat');
same(QueueSchedule::first(['type' => 'manual'], $start), null, 'Manual jobs have no automatic slot');
same(QueueSchedule::after($policy, QueueSchedule::LAST_TIMESTAMP, QueueSchedule::LAST_TIMESTAMP), null, 'Database timestamp upper bound');
foreach ([
    ['type' => 'interval', 'interval' => '5'],
    ['type' => 'calendar', 'time' => '24:00'],
    ['type' => 'calendar', 'time' => '09:30', 'weekday' => '8'],
    ['type' => 'once', 'once' => '2026-03-08T02:30'],
    ['type' => 'once', 'once' => '2027-02-30T08:00'],
    ['type' => 'manual', 'retries' => 4],
    ['type' => 'manual', 'timeout' => 46],
] as $input) {
    try {
        QueueSchedule::fromInput($input, $ny, $start);
    } catch (InvalidArgumentException) {
        continue;
    }
    throw new RuntimeException('Accepted an invalid schedule: ' . json_encode($input));
}
echo "Queue scheduling accuracy checks passed.\n";
