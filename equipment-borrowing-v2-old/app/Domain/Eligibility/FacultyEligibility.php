<?php

namespace App\Domain\Eligibility;

class FacultyEligibility extends AbstractEligibilityRule
{
    public function label(): string
    {
        return 'Faculty';
    }

    public function maxItems(): int
    {
        return 10;
    }

    public function maxLoanDays(): int
    {
        return 14;
    }
}
