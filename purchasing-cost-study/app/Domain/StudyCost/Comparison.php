<?php

namespace App\Domain\StudyCost;

/** Integer IDR values stay exact. A missing quote is distinct from an offer of Rp0. */
final readonly class Comparison
{
    public function __construct(
        public ?int $target,
        public ?int $price,
        public bool $complete = true,
    ) {}

    public function gap(): ?int
    {
        return $this->target !== null && $this->price !== null ? $this->target - $this->price : null;
    }

    public function percent(): ?float
    {
        $gap = $this->gap();

        return $gap !== null && $this->target > 0 ? 100 * $gap / $this->target : null;
    }
}
