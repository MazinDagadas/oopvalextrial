<?php

namespace Tests\Feature;

use App\Enums\BorrowerType;
use App\Enums\BorrowStatus;
use App\Enums\EquipmentCondition;
use App\Enums\EquipmentStatus;
use App\Enums\UserRole;
use App\Exceptions\BorrowingException;
use App\Models\AuditLog;
use App\Models\BorrowTransaction;
use App\Models\Equipment;
use App\Models\EquipmentCategory;
use App\Models\Penalty;
use App\Models\User;
use App\Services\BorrowingService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BorrowingBusinessRulesTest extends TestCase
{
    use RefreshDatabase;

    private BorrowingService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->service = app(BorrowingService::class);
    }

    private function makeUser(UserRole $role = UserRole::Borrower, ?BorrowerType $type = BorrowerType::Student): User
    {
        return User::factory()->create(['role' => $role, 'borrower_type' => $type, 'is_active' => true]);
    }

    private function makeEquipment(array $overrides = []): Equipment
    {
        $category = EquipmentCategory::firstOrCreate(['name' => 'Laptops']);

        return Equipment::register($overrides + [
            'equipment_category_id' => $category->id,
            'name' => 'Test Laptop '.uniqid(),
            'asset_tag' => 'TAG-'.uniqid(),
            'quantity_total' => 5,
            'replacement_value' => 1000,
        ]);
    }

    private function due(int $days = 2): Carbon
    {
        return Carbon::today()->addDays($days);
    }

    public function test_cannot_borrow_equipment_that_is_under_maintenance_or_damaged(): void
    {
        $borrower = $this->makeUser();
        $maintenance = $this->makeEquipment(['status' => EquipmentStatus::Maintenance->value]);
        $damaged = $this->makeEquipment(['condition' => EquipmentCondition::Damaged->value]);

        foreach ([$maintenance, $damaged] as $item) {
            try {
                $this->service->request($borrower, [$item->id => 1], $this->due());
                $this->fail('Expected a BorrowingException.');
            } catch (BorrowingException) {
                $this->assertSame(0, BorrowTransaction::count());
            }
        }
    }

    public function test_cannot_request_more_than_available_stock(): void
    {
        $item = $this->makeEquipment(['quantity_total' => 2]);

        $this->expectException(BorrowingException::class);
        $this->service->request($this->makeUser(), [$item->id => 3], $this->due());
    }

    public function test_borrow_limit_depends_on_borrower_type(): void
    {
        $item = $this->makeEquipment(['quantity_total' => 20]);

        // Students: max 3 items.
        try {
            $this->service->request($this->makeUser(), [$item->id => 4], $this->due(2));
            $this->fail('Student exceeded the limit.');
        } catch (BorrowingException) {
            $this->addToAssertionCount(1);
        }

        // Faculty: up to 10 items for 14 days.
        $transaction = $this->service->request($this->makeUser(type: BorrowerType::Faculty), [$item->id => 4], $this->due(10));
        $this->assertSame(BorrowStatus::Pending, $transaction->status);
    }

    public function test_loan_duration_limit_is_enforced(): void
    {
        $item = $this->makeEquipment();

        $this->expectException(BorrowingException::class);
        $this->service->request($this->makeUser(), [$item->id => 1], $this->due(10)); // student max is 3 days
    }

    public function test_borrower_with_unpaid_penalty_cannot_borrow(): void
    {
        $borrower = $this->makeUser();
        $item = $this->makeEquipment();
        $old = BorrowTransaction::create([
            'reference' => 'OLD-1', 'borrower_id' => $borrower->id,
            'status' => BorrowStatus::Returned, 'due_at' => Carbon::today()->subDays(5),
        ]);
        Penalty::create(['borrow_transaction_id' => $old->id, 'type' => 'late', 'amount' => 100, 'reason' => 'Late']);

        $this->expectException(BorrowingException::class);
        $this->service->request($borrower, [$item->id => 1], $this->due());
    }

    public function test_borrower_with_overdue_equipment_cannot_borrow(): void
    {
        $borrower = $this->makeUser();
        $item = $this->makeEquipment();
        BorrowTransaction::create([
            'reference' => 'OVD-1', 'borrower_id' => $borrower->id,
            'status' => BorrowStatus::Overdue, 'due_at' => Carbon::today()->subDay(),
        ]);

        $this->expectException(BorrowingException::class);
        $this->service->request($borrower, [$item->id => 1], $this->due());
    }

    public function test_deactivated_account_cannot_borrow(): void
    {
        $borrower = $this->makeUser();
        $borrower->update(['is_active' => false]);

        $this->expectException(BorrowingException::class);
        $this->service->request($borrower, [$this->makeEquipment()->id => 1], $this->due());
    }

    public function test_stock_is_deducted_on_issue_and_restored_on_return(): void
    {
        $staff = $this->makeUser(UserRole::Staff, null);
        $item = $this->makeEquipment(['quantity_total' => 5]);
        $transaction = $this->service->request($this->makeUser(), [$item->id => 2], $this->due());

        $this->assertSame(5, $item->fresh()->quantity_available, 'Requesting must not touch stock.');

        $this->service->approve($transaction, $staff);
        $this->assertSame(5, $item->fresh()->quantity_available, 'Approval must not touch stock.');

        $this->service->issue($transaction->fresh(), $staff);
        $this->assertSame(3, $item->fresh()->quantity_available);

        $this->service->receiveReturn($transaction->fresh(), $staff);
        $this->assertSame(5, $item->fresh()->quantity_available);
        $this->assertSame(BorrowStatus::Returned, $transaction->fresh()->status);
    }

    public function test_status_transitions_cannot_be_skipped(): void
    {
        $staff = $this->makeUser(UserRole::Staff, null);
        $transaction = $this->service->request($this->makeUser(), [$this->makeEquipment()->id => 1], $this->due());

        $this->expectException(BorrowingException::class);
        $this->service->issue($transaction, $staff); // pending -> issued is not allowed
    }

    public function test_issued_transaction_cannot_be_cancelled_but_pending_can(): void
    {
        $staff = $this->makeUser(UserRole::Staff, null);
        $item = $this->makeEquipment();
        $borrower = $this->makeUser();

        $pending = $this->service->request($borrower, [$item->id => 1], $this->due());
        $this->service->cancel($pending, $borrower);
        $this->assertSame(BorrowStatus::Cancelled, $pending->fresh()->status);
        $this->assertSame(5, $item->fresh()->quantity_available);

        $issued = $this->service->request($borrower, [$item->id => 1], $this->due());
        $this->service->approve($issued, $staff);
        $this->service->issue($issued->fresh(), $staff);

        $this->expectException(BorrowingException::class);
        $this->service->cancel($issued->fresh(), $borrower);
    }

    public function test_late_return_creates_penalty_from_days_overdue(): void
    {
        $staff = $this->makeUser(UserRole::Staff, null);
        $item = $this->makeEquipment();
        $transaction = $this->service->request($this->makeUser(), [$item->id => 2], $this->due());
        $this->service->approve($transaction, $staff);
        $this->service->issue($transaction->fresh(), $staff);

        $transaction->forceFill(['due_at' => Carbon::today()->subDays(3)])->save();
        $this->service->receiveReturn($transaction->fresh(), $staff);

        $penalty = $transaction->penalties()->first();
        $this->assertSame('late', $penalty->type);
        $this->assertEquals(120.00, (float) $penalty->amount); // 3 days x 2 units x 20.00
    }

    public function test_damaged_return_writes_off_units_and_charges_a_penalty(): void
    {
        $staff = $this->makeUser(UserRole::Staff, null);
        $item = $this->makeEquipment(['quantity_total' => 4, 'replacement_value' => 1000]);
        $transaction = $this->service->request($this->makeUser(), [$item->id => 1], $this->due());
        $this->service->approve($transaction, $staff);
        $this->service->issue($transaction->fresh(), $staff);

        $borrowItem = $transaction->items()->first();
        $this->service->receiveReturn($transaction->fresh(), $staff, [$borrowItem->id => 'damaged']);

        $fresh = $item->fresh();
        $this->assertSame(3, $fresh->quantity_total);
        $this->assertSame(3, $fresh->quantity_available);
        $this->assertEquals(500.00, (float) $transaction->penalties()->where('type', 'damage')->first()->amount);
    }

    public function test_important_events_are_written_to_the_audit_trail(): void
    {
        $staff = $this->makeUser(UserRole::Staff, null);
        $transaction = $this->service->request($this->makeUser(), [$this->makeEquipment()->id => 1], $this->due());
        $this->service->approve($transaction, $staff);

        $this->assertTrue(AuditLog::where('action', 'borrow.requested')->exists());
        $this->assertTrue(AuditLog::where('action', 'borrow.approved')->exists());
    }

    public function test_flag_overdue_marks_late_issued_transactions(): void
    {
        $borrower = $this->makeUser();
        $transaction = BorrowTransaction::create([
            'reference' => 'LATE-1', 'borrower_id' => $borrower->id,
            'status' => BorrowStatus::Issued, 'due_at' => Carbon::today()->subDay(),
        ]);

        $this->assertSame(1, $this->service->flagOverdue());
        $this->assertSame(BorrowStatus::Overdue, $transaction->fresh()->status);
    }

    public function test_borrower_cannot_approve_but_staff_can(): void
    {
        $borrower = $this->makeUser();
        $staff = $this->makeUser(UserRole::Staff, null);
        $transaction = $this->service->request($borrower, [$this->makeEquipment()->id => 1], $this->due());

        $this->actingAs($borrower)->post(route('borrowings.approve', $transaction))->assertForbidden();
        $this->assertSame(BorrowStatus::Pending, $transaction->fresh()->status);

        $this->actingAs($staff)->post(route('borrowings.approve', $transaction))->assertRedirect();
        $this->assertSame(BorrowStatus::Approved, $transaction->fresh()->status);
    }

    public function test_borrower_cannot_view_someone_elses_transaction(): void
    {
        $owner = $this->makeUser();
        $other = $this->makeUser();
        $transaction = $this->service->request($owner, [$this->makeEquipment()->id => 1], $this->due());

        $this->actingAs($other)->get(route('borrowings.show', $transaction))->assertForbidden();
        $this->actingAs($owner)->get(route('borrowings.show', $transaction))->assertOk();
    }

    public function test_only_admins_manage_users_and_only_staff_see_reports(): void
    {
        $borrower = $this->makeUser();
        $staff = $this->makeUser(UserRole::Staff, null);
        $admin = $this->makeUser(UserRole::Admin, null);

        $this->actingAs($borrower)->get(route('reports.show', 'activity'))->assertForbidden();
        $this->actingAs($staff)->get(route('reports.show', 'activity'))->assertOk();
        $this->actingAs($staff)->get(route('users.index'))->assertForbidden();
        $this->actingAs($admin)->get(route('users.index'))->assertOk();
    }

    public function test_reports_respect_date_filters(): void
    {
        $staff = $this->makeUser(UserRole::Staff, null);
        $borrower = $this->makeUser();
        $item = $this->makeEquipment();
        $this->service->request($borrower, [$item->id => 1], $this->due());

        $today = Carbon::today()->toDateString();
        $tomorrow = Carbon::tomorrow()->toDateString();

        $this->actingAs($staff)->get(route('reports.show', ['type' => 'activity', 'from' => $today, 'to' => $today]))
            ->assertOk()->assertSee($borrower->name);
        $this->actingAs($staff)->get(route('reports.show', ['type' => 'activity', 'from' => $tomorrow, 'to' => $tomorrow]))
            ->assertOk()->assertDontSee($borrower->name)->assertSee('No records for this period');
    }
}
