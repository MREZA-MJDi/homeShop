<?php

namespace App\Support\Storefront;

use DateTimeInterface;

final class Display
{
    public static function digits(string|int|float|null $value): string
    {
        $digits = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];

        return preg_replace_callback(
            '/[0-9]/',
            static fn (array $match): string => $digits[(int) $match[0]],
            (string) $value
        );
    }

    public static function price(int|float|null $amount, string $unit = 'تومان'): string
    {
        return self::digits(number_format((float) ($amount ?? 0), 0, '.', ',')).' '.$unit;
    }

    public static function jalali(DateTimeInterface|string|null $date, bool $withTime = false): string
    {
        if (!$date) {
            return '—';
        }

        $date = $date instanceof DateTimeInterface
            ? $date
            : new \DateTimeImmutable($date);

        [$jy, $jm, $jd] = self::gregorianToJalali(
            (int) $date->format('Y'),
            (int) $date->format('n'),
            (int) $date->format('j')
        );

        $result = sprintf('%04d/%02d/%02d', $jy, $jm, $jd);
        if ($withTime) {
            $result .= ' - '.$date->format('H:i');
        }

        return self::digits($result);
    }

    /** Gregorian to Jalali conversion; Gregorian dates remain stored in the database. */
    private static function gregorianToJalali(int $gy, int $gm, int $gd): array
    {
        $gDaysInMonth = [0, 31, self::isLeap($gy) ? 29 : 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];
        $jDaysInMonth = [0, 31, 31, 31, 31, 31, 31, 30, 30, 30, 30, 30, 29];

        $gy2 = $gm > 2 ? $gy + 1 : $gy;
        $days = 355666 + (365 * $gy)
            + intdiv($gy2 + 3, 4)
            - intdiv($gy2 + 99, 100)
            + intdiv($gy2 + 399, 400)
            + $gd;

        for ($i = 1; $i < $gm; $i++) {
            $days += $gDaysInMonth[$i];
        }

        $jy = -1595 + 33 * intdiv($days, 12053);
        $days %= 12053;
        $jy += 4 * intdiv($days, 1461);
        $days %= 1461;

        if ($days > 365) {
            $jy += intdiv($days - 1, 365);
            $days = ($days - 1) % 365;
        }

        for ($jm = 1; $jm <= 12 && $days >= $jDaysInMonth[$jm]; $jm++) {
            $days -= $jDaysInMonth[$jm];
        }

        return [$jy, $jm, $days + 1];
    }

    private static function isLeap(int $year): bool
    {
        return ($year % 4 === 0 && $year % 100 !== 0) || $year % 400 === 0;
    }
}
