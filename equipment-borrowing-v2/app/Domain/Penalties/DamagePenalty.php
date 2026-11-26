<?php

namespace App\Domain\Penalties;

/** A percentage of the replacement value, per damaged unit. */
class DamagePenalty extends PenaltyCalculator
{
    public const DEFAULT_PERCENTAGE = 50.0;

    public function __construct(
        private readonly string $equipmentName,
        private readonly float $replacementValue,
        private readonly int $units,
        private readonly float $percentage = self::DEFAULT_PERCENTAGE,
    ) {
    }

    public function type(): string
    {
        return 'damage';
    }

    public function amount(): float
    {
        if ($this->units <= 0 || $this->replacementValue <= 0) {
            return 0.0;
        }

        return round($this->replacementValue * $this->units * ($this->percentage / 100), 2);
    }

    public function reason(): string
    {
        return "{$this->units} damaged unit(s) of {$this->equipmentName} ({$this->percentage}% of replacement value)";
    }
}
