<?php

namespace App\Domain\Eligibility;

use App\Enums\BorrowerType;
use App\Models\User;

class EligibilityRuleResolver
{
    public function for(User $borrower): BorrowerEligibilityRule
    {
        return match ($borrower->borrower_type) {
            BorrowerType::Faculty => new FacultyEligibility(),
            default => new StudentEligibility(),
        };
    }
}
