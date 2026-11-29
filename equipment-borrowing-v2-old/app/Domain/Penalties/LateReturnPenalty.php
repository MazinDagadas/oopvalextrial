<?php

namespace App\Domain\Penalties;

/** Fee per day, per unit, for every day equipment is kept past its due date. */
class LateReturnPenalty extends PenaltyCalculator
{
    public const DEFAULT_RATE_PER_DAY = 20.0;

    public function __construct(
        private readonly int $daysLate,
        private readonly int $units,
        private readonly float $ratePerDay = self::DEFAULT_RATE_PER_DAY,
    ) {
    }

    public function type(): string
    {
        return 'late';
    }

    public function amount(): float
    {
        if ($this->daysLate <= 0 || $this->units <= 0) {
            return 0.0;
        }

        return round($this->daysLate * $this->units * $this->ratePerDay, 2);
    }

    public function reason(): string
    {
        return "Returned {$this->daysLate} day(s) late ({$this->units} unit(s) at ₱".number_format($this->ratePerDay, 2).' per day)';
    }
}
