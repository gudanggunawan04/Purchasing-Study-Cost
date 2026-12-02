<?php

namespace App\Domain\StudyCost;

use DateTimeImmutable;

final class Display
{
    public static function money(?int $value): string
    {
        if ($value === null) {
            return '—';
        }

        return ($value < 0 ? '−Rp ' : 'Rp ').number_format(abs($value), 0, ',', '.');
    }

    public static function percent(?float $value, int $decimals = 0): string
    {
        return $value === null ? '—' : number_format($value, $decimals, ',', '.').'%';
    }

    public static function date(?string $value): string
    {
        if (!$value) {
            return '';
        }

        $date = new DateTimeImmutable($value);
        $months = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];

        return $date->format('d').' '.$months[(int) $date->format('n') - 1].' '.$date->format('Y');
    }

    public static function image(?string $value): ?string
    {
        if (!$value) {
            return null;
        }

        return str_starts_with($value, 'parts/') ? asset('images/'.$value) : $value;
    }
}
