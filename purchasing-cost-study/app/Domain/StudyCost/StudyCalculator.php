<?php

namespace App\Domain\StudyCost;

final class StudyCalculator
{
    public function calculate(array $document): array
    {
        $parts = [];
        $totals = [];
        $quantities = [];
        $target = 0;
        $awardTarget = 0;
        $awardPrice = 0;
        $awarded = 0;

        foreach ($document['parts'] as $part) {
            $budget = array_sum(array_column($part['operations'], 'target'));
            $target += $budget;
            $offers = [];

            foreach ($document['suppliers'] as $supplier) {
                $id = $supplier['id'];
                $status = $part['offers'][$id]['status'] ?? 'quoted';
                $offer = $this->comparePart($part, $id, $status, $budget);
                $offers[$id] = $offer;

                if ($offer->price === null) {
                    continue;
                }
                $total = $totals[$id] ?? new Comparison(0, 0);
                $totals[$id] = new Comparison(
                    $total->target + $offer->target,
                    $total->price + $offer->price,
                    $total->complete && $offer->complete,
                );

                if (($part['award'] ?? null) === $id && $offer->complete && $status === 'quoted') {
                    $awardTarget += $budget;
                    $awardPrice += $offer->price;
                    $awarded++;
                    $quantities[$id] = ($quantities[$id] ?? 0) + $part['award_count'];
                }
            }
            $parts[] = ['target' => $budget, 'offers' => $offers];
        }

        return [
            'parts' => $parts, 'suppliers' => $totals, 'target' => $target,
            'award' => new Comparison($awarded ? $awardTarget : null, $awarded ? $awardPrice : null),
            'awarded' => $awarded, 'quantities' => $quantities,
        ];
    }

    public function line(array $operation, string $supplier): Comparison
    {
        $target = $operation['target'] ?? null;
        if ($target === null && $operation['kind'] === 'additional') {
            $target = 0;
        }

        return new Comparison($target, $operation['prices'][$supplier] ?? null);
    }

    /** The reference sheet labels an unbudgeted additional charge as −100%. */
    public function lineRate(array $operation, Comparison $line): ?float
    {
        if ($operation['kind'] === 'additional' && $operation['target'] === null && $line->price > 0) {
            return -100.0;
        }

        return $line->percent();
    }

    private function comparePart(array $part, string $id, string $status, int $budget): Comparison
    {
        if ($status === 'inactive') {
            return new Comparison(null, null, false);
        }
        if ($status === 'included') {
            return new Comparison($budget, 0);
        }

        $target = 0;
        $sum = null;
        $complete = true;
        foreach ($part['operations'] as $operation) {
            $line = $this->line($operation, $id);
            if ($operation['kind'] === 'standard' && ($line->price === null || $line->target === null)) {
                $complete = false;
            }
            if ($line->price !== null) {
                $sum = ($sum ?? 0) + $line->price;
                $target += $line->target ?? 0;
            } elseif ($line->target > 0) {
                $complete = false;
            }
        }

        return new Comparison($target, $sum, $complete);
    }
}
