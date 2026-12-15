<?php
declare(strict_types=1);

namespace Core\Sys;

final class QueueSchedule
{
    public const MINUTES = [
        '1 min' => 1, '5 min' => 5, '15 min' => 15, '30 min' => 30, '1 h' => 60,
        '2h' => 120, '4h' => 240, '6h' => 360, '8h' => 480, '12h' => 720,
        '1d' => 1440, '1w' => 10080, '2w' => 20160, '1m' => 43200, '2m' => 86400,
        '3m' => 129600, '4m' => 172800, '6m' => 259200, '1y' => 525600,
    ];

    // Use the common range of existing MySQL/MariaDB TIMESTAMP columns.
    public const LAST_TIMESTAMP = 2147483647;

    public static function fromInput(array $input, \DateTimeZone $timezone, int $now, ?int $existingOnce = null): array
    {
        $type = (string)($input['type'] ?? '');
        $policy = ['type' => $type];
        switch ($type) {
            case 'interval':
                $interval = (string)($input['interval'] ?? '');
                if (!isset(self::MINUTES[$interval])) {
                    throw new \InvalidArgumentException('Select a supported interval.');
                }
                $policy['interval'] = $interval;
                break;
            case 'calendar':
                $time = (string)($input['time'] ?? '');
                $weekday = filter_var($input['weekday'] ?? 0, FILTER_VALIDATE_INT);
                if (!preg_match('/^(?:[01][0-9]|2[0-3]):[0-5][0-9]$/D', $time)
                    || $weekday === false || $weekday < 0 || $weekday > 7) {
                    throw new \InvalidArgumentException('Enter a calendar time and select a day.');
                }
                $policy += ['time' => $time, 'weekday' => $weekday, 'timezone' => $timezone->getName()];
                break;
            case 'once':
                $value = (string)($input['once'] ?? '');
                $date = \DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $value, $timezone);
                if (!$date || $date->format('Y-m-d\TH:i') !== $value
                    || ($date->getTimestamp() <= $now && $date->getTimestamp() !== $existingOnce)
                    || $date->getTimestamp() > self::LAST_TIMESTAMP) {
                    throw new \InvalidArgumentException('Enter a valid future date and time within the database timestamp range.');
                }
                $policy['at'] = $date->getTimestamp();
                break;
            case 'manual':
                break;
            default:
                throw new \InvalidArgumentException('Select a schedule type.');
        }
        $timeout = filter_var($input['timeout'] ?? 20, FILTER_VALIDATE_INT);
        $retries = filter_var($input['retries'] ?? 0, FILTER_VALIDATE_INT);
        if ($timeout === false || $timeout < 1 || $timeout > 45 || $retries === false || $retries < 0 || $retries > 3) {
            throw new \InvalidArgumentException('Set a timeout of 1–45 seconds and 0–3 retries.');
        }
        return $policy + ['timeout' => $timeout, 'retries' => $retries];
    }

    public static function first(array $policy, int $now): ?int
    {
        return match ($policy['type']) {
            'once' => $policy['at'],
            'interval', 'calendar' => self::after($policy, $now, $now),
            default => null,
        };
    }

    public static function after(array $policy, int $scheduled, int $now): ?int
    {
        $next = match ($policy['type']) {
            'interval' => self::afterInterval($policy['interval'], $scheduled, $now),
            'calendar' => self::afterCalendar($policy, max($scheduled, $now)),
            default => null,
        };
        return $next !== null && $next <= self::LAST_TIMESTAMP ? $next : null;
    }

    private static function afterInterval(string $interval, int $scheduled, int $now): int
    {
        $seconds = self::MINUTES[$interval] * 60;
        return $scheduled + (intdiv(max(0, $now - $scheduled), $seconds) + 1) * $seconds;
    }

    private static function afterCalendar(array $policy, int $cursor): int
    {
        $timezone = new \DateTimeZone($policy['timezone']);
        // Iterate calendar dates in UTC so DST shifts cannot skip or duplicate a date.
        $date = (new \DateTimeImmutable('@' . $cursor))->setTimezone($timezone)->format('Y-m-d');
        $day = new \DateTimeImmutable($date . ' UTC');
        while (true) {
            if ($policy['weekday'] === 0 || (int)$day->format('N') === $policy['weekday']) {
                $slot = new \DateTimeImmutable($day->format('Y-m-d') . ' ' . $policy['time'], $timezone);
                if ($slot->getTimestamp() > $cursor) {
                    return $slot->getTimestamp();
                }
            }
            $day = $day->modify('+1 day');
        }
    }

    public static function describe(array $policy): string
    {
        return match ($policy['type']) {
            'interval' => 'Every ' . $policy['interval'],
            'calendar' => ($policy['weekday'] === 0 ? 'Daily' : ['','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'][$policy['weekday']])
                . ' at ' . $policy['time'] . ' (' . $policy['timezone'] . ')',
            'once' => 'One time',
            default => 'Manual only',
        };
    }
}
