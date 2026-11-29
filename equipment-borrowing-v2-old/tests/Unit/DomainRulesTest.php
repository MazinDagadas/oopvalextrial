<?php

namespace Tests\Unit;

use App\Domain\Eligibility\FacultyEligibility;
use App\Domain\Eligibility\StudentEligibility;
use App\Domain\Penalties\DamagePenalty;
use App\Domain\Penalties\LateReturnPenalty;
use App\Enums\BorrowStatus;
use App\Exceptions\BorrowingException;
use App\Models\Equipment;
use Carbon\Carbon;
use PHPUnit\Framework\TestCase;

class DomainRulesTest extends TestCase
{
    public function test_late_penalty_is_days_times_units_times_rate(): void
    {
        $this->assertSame(120.0, (new LateReturnPenalty(3, 2))->amount());
        $this->assertSame(0.0, (new LateReturnPenalty(0, 2))->amount());
    }

    public function test_damage_penalty_is_a_percentage_of_replacement_value(): void
    {
        $this->assertSame(1000.0, (new DamagePenalty('Camera', 2000, 2, 25))->amount());
        $this->assertSame('damage', (new DamagePenalty('Camera', 2000, 1))->type());
    }

    public function test_eligibility_rules_behave_differently_behind_one_contract(): void
    {
        $dueIn5Days = Carbon::today()->addDays(5);

        $this->assertNotEmpty((new StudentEligibility())->violations(1, 0, $dueIn5Days));
        $this->assertEmpty((new FacultyEligibility())->violations(1, 0, $dueIn5Days));
        $this->assertNotEmpty((new StudentEligibility())->violations(2, 2, Carbon::today()->addDay()));
    }

    public function test_status_machine_only_allows_the_documented_transitions(): void
    {
        $this->assertTrue(BorrowStatus::Pending->canTransitionTo(BorrowStatus::Approved));
        $this->assertTrue(BorrowStatus::Overdue->canTransitionTo(BorrowStatus::Returned));
        $this->assertFalse(BorrowStatus::Pending->canTransitionTo(BorrowStatus::Issued));
        $this->assertFalse(BorrowStatus::Returned->canTransitionTo(BorrowStatus::Issued));
        $this->assertSame([], BorrowStatus::Cancelled->allowedTransitions());
    }

    public function test_equipment_rejects_negative_or_excess_stock_changes(): void
    {
        $equipment = new Equipment();

        foreach ([0, -1] as $qty) {
            try {
                $equipment->decreaseStock($qty);
                $this->fail('Expected BorrowingException');
            } catch (BorrowingException) {
                $this->addToAssertionCount(1);
            }
        }

        $equipment->quantity_total = 2;
        $equipment->quantity_available = 2;
        $this->expectException(BorrowingException::class);
        $equipment->increaseStock(1); // would exceed total
    }
}
