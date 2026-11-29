<?php

namespace App\Domain\Eligibility;

use Carbon\Carbon;

/** POLYMORPHISM: each borrower type enforces its own limits behind one contract. */
interface BorrowerEligibilityRule
{
    public function label(): string;

    public function maxItems(): int;

    public function maxLoanDays(): int;

    /** @return list<string> human-readable reasons the request is not allowed (empty = eligible) */
    public function violations(int $requestedQty, int $activeQty, Carbon $dueDate): array;
}
