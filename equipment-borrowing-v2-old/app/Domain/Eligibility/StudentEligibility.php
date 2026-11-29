<?php

namespace App\Domain\Eligibility;

class StudentEligibility extends AbstractEligibilityRule
{
    public function label(): string
    {
        return 'Student';
    }

    public function maxItems(): int
    {
        return 3;
    }

    public function maxLoanDays(): int
    {
        return 3;
    }
}
