<?php

namespace App\Domain\Eligibility;

use Carbon\Carbon;

/** INHERITANCE + ABSTRACTION: shared checking logic; subclasses only supply limits. */
abstract class AbstractEligibilityRule implements BorrowerEligibilityRule
{
    public function violations(int $requestedQty, int $activeQty, Carbon $dueDate): array
    {
        $problems = [];
        $due = $dueDate->copy()->startOfDay();

        if ($requestedQty + $activeQty > $this->maxItems()) {
            $problems[] = sprintf(
                '%s borrowers may hold at most %d item(s) at a time (you already have %d active).',
                $this->label(), $this->maxItems(), $activeQty
            );
        }

        if ($due->lt(Carbon::today())) {
            $problems[] = 'The due date cannot be in the past.';
        } elseif ((int) Carbon::today()->diffInDays($due) > $this->maxLoanDays()) {
            $problems[] = sprintf('%s borrowers may keep equipment for at most %d day(s).', $this->label(), $this->maxLoanDays());
        }

        return $problems;
    }
}
