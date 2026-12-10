<?php

namespace App\Domain\Tooling;

use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;

final class ToolingTotals
{
    public readonly BigDecimal $cny;
    public readonly BigDecimal $idr;
    public readonly array $converted;
    public readonly array $quantities;

    public function __construct(array $lines, string $rate)
    {
        $sum = BigDecimal::zero();
        $converted = [];
        $quantities = ['dies' => 0, 'jig' => 0, 'cf' => 0];

        foreach ($lines as $line) {
            foreach ($quantities as $key => $quantity) {
                $quantities[$key] += (int) ($line[$key] ?? 0);
            }
            $price = $line['price'] ?? null;
            if ($price === null || $price === '') {
                $converted[] = null;
                continue;
            }
            $amount = BigDecimal::of($price);
            $sum = $sum->plus($amount);
            $converted[] = $amount->multipliedBy($rate);
        }

        $this->converted = $converted;
        $this->quantities = $quantities;
        $this->cny = $sum;
        $this->idr = $sum->multipliedBy($rate);
    }

    public static function display(BigDecimal|string|null $amount, int $decimals = 2): string
    {
        if ($amount === null) {
            return '—';
        }
        $number = (string) BigDecimal::of($amount)->toScale($decimals, RoundingMode::HalfUp);
        [$whole, $fraction] = array_pad(explode('.', $number), 2, '');
        $grouped = preg_replace('/\B(?=(\d{3})+(?!\d))/', '.', $whole);

        return $grouped.($fraction !== '' ? ','.$fraction : '');
    }
}
