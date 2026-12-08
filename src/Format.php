<?php

declare(strict_types=1);

namespace Twispr\Production;

final class Format
{
    public static function duration(int $minutes): string
    {
        if ($minutes < 60) {
            return $minutes.' min';
        }

        return sprintf('%d h %02d min', intdiv($minutes, 60), $minutes % 60);
    }

    public static function number(int $n): string
    {
        return number_format($n, 0, '.', ',');
    }

    public static function percent(float $value): string
    {
        return number_format($value, 2, '.', ',').'%';
    }
}
