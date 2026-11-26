<?php

namespace App\Services;

use App\Domain\Eligibility\EligibilityRuleResolver;
use App\Domain\Penalties\DamagePenalty;
use App\Domain\Penalties\LateReturnPenalty;
use App\Enums\BorrowStatus;
use App\Enums\EquipmentCondition;
use App\Exceptions\BorrowingException;
use App\Models\BorrowItem;
use App\Models\BorrowTransaction;
use App\Models\Equipment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/** All borrowing business rules live here, not in controllers. */
class BorrowingService
{
    public function __construct(
        private readonly AuditLogger $audit,
        private readonly PenaltyService $penalties,
        private readonly EligibilityRuleResolver $rules,
    ) {
    }

    /**
     * @param  array<int,int>  $items  equipment_id => quantity
     */
    public function request(User $borrower, array $items, Carbon $dueDate, ?string $purpose = null): BorrowTransaction
    {
        $items = collect($items)->map(fn ($q) => (int) $q)->filter(fn ($q) => $q > 0);
        if ($items->isEmpty()) {
            throw new BorrowingException('Select at least one piece of equipment.');
        }

        $this->assertBorrowerMayBorrow($borrower);

        $problems = $this->rules->for($borrower)->violations($items->sum(), $this->activeQuantity($borrower), $dueDate);
        if ($problems) {
            throw new BorrowingException(implode(' ', $problems));
        }

        $equipment = Equipment::whereIn('id', $items->keys())->get()->keyBy('id');
        foreach ($items as $equipmentId => $qty) {
            $item = $equipment->get($equipmentId) ?? throw new BorrowingException('Selected equipment does not exist.');
            if (! $item->canLend($qty)) {
                throw new BorrowingException("{$item->name} is not available in the quantity requested.");
            }
        }

        return DB::transaction(function () use ($borrower, $items, $dueDate, $purpose) {
            $transaction = BorrowTransaction::create([
                'reference' => 'BRW-'.now()->format('Ymd').'-'.strtoupper(Str::random(5)),
                'borrower_id' => $borrower->id,
                'status' => BorrowStatus::Pending,
                'purpose' => $purpose,
                'due_at' => $dueDate->copy()->startOfDay(),
            ]);

            foreach ($items as $equipmentId => $qty) {
                $transaction->items()->create(['equipment_id' => $equipmentId, 'quantity' => $qty]);
            }

            $this->audit->log('borrow.requested', $transaction, "{$borrower->name} requested {$items->sum()} item(s) ({$transaction->reference}).");

            return $transaction;
        });
    }

    public function assertBorrowerMayBorrow(User $borrower): void
    {
        if (! $borrower->isActive()) {
            throw new BorrowingException('This account is deactivated and cannot borrow equipment.');
        }
        if ($this->penalties->hasUnpaid($borrower)) {
            throw new BorrowingException('Settle your unpaid penalties before borrowing again.');
        }
        $hasOverdue = BorrowTransaction::where('borrower_id', $borrower->id)
            ->where('status', BorrowStatus::Overdue->value)->exists();
        if ($hasOverdue) {
            throw new BorrowingException('Return your overdue equipment before borrowing again.');
        }
    }

    public function activeQuantity(User $borrower): int
    {
        return (int) BorrowItem::whereHas('transaction', fn ($q) => $q
            ->where('borrower_id', $borrower->id)
            ->whereIn('status', BorrowStatus::openValues()))->sum('quantity');
    }

    public function approve(BorrowTransaction $transaction, User $actor): void
    {
        $transaction->transitionTo(BorrowStatus::Approved);
        $transaction->forceFill(['approved_at' => now(), 'processed_by' => $actor->id])->save();
        $this->audit->log('borrow.approved', $transaction, "{$transaction->reference} approved by {$actor->name}.");
    }

    public function reject(BorrowTransaction $transaction, User $actor, ?string $reason = null): void
    {
        $transaction->transitionTo(BorrowStatus::Rejected);
        $transaction->forceFill(['processed_by' => $actor->id, 'remarks' => $reason])->save();
        $this->audit->log('borrow.rejected', $transaction, "{$transaction->reference} rejected by {$actor->name}.", ['reason' => $reason]);
    }

    public function cancel(BorrowTransaction $transaction, User $actor): void
    {
        $transaction->transitionTo(BorrowStatus::Cancelled);
        $transaction->save();
        $this->audit->log('borrow.cancelled', $transaction, "{$transaction->reference} cancelled by {$actor->name}.");
    }

    /** Stock is deducted here, only after the request has been approved. */
    public function issue(BorrowTransaction $transaction, User $actor): void
    {
        DB::transaction(function () use ($transaction, $actor) {
            $transaction->transitionTo(BorrowStatus::Issued);

            foreach ($transaction->items()->get() as $item) {
                Equipment::lockForUpdate()->findOrFail($item->equipment_id)->decreaseStock($item->quantity);
            }

            $transaction->forceFill(['issued_at' => now(), 'processed_by' => $actor->id])->save();
            $this->audit->log('borrow.issued', $transaction, "{$transaction->reference} issued by {$actor->name}.");
        });
    }

    /**
     * @param  array<int,string>  $conditions  borrow_item_id => good|fair|damaged
     */
    public function receiveReturn(BorrowTransaction $transaction, User $actor, array $conditions = []): void
    {
        DB::transaction(function () use ($transaction, $actor, $conditions) {
            $transaction->transitionTo(BorrowStatus::Returned);
            $daysLate = $transaction->daysLate();
            $units = 0;
            $total = 0.0;

            foreach ($transaction->items()->get() as $item) {
                $equipment = Equipment::lockForUpdate()->findOrFail($item->equipment_id);
                $condition = EquipmentCondition::tryFrom($conditions[$item->id] ?? '') ?? EquipmentCondition::Good;
                $units += $item->quantity;

                $item->update(['return_condition' => $condition]);

                if ($condition === EquipmentCondition::Damaged) {
                    $equipment->writeOffUnits($item->quantity);
                    $penalty = $this->penalties->record($transaction, new DamagePenalty(
                        $equipment->name, (float) $equipment->replacement_value, $item->quantity
                    ));
                    $total += (float) $penalty?->amount;
                } else {
                    $equipment->increaseStock($item->quantity);
                }
            }

            $late = $this->penalties->record($transaction, new LateReturnPenalty($daysLate, $units));
            $total += (float) $late?->amount;

            $transaction->forceFill(['returned_at' => now(), 'processed_by' => $actor->id])->save();
            $this->audit->log('borrow.returned', $transaction, "{$transaction->reference} returned ({$daysLate} day(s) late, penalties ₱".number_format($total, 2).').');
        });
    }

    /** Flags issued transactions that passed their due date. Returns how many changed. */
    public function flagOverdue(): int
    {
        $count = 0;
        BorrowTransaction::where('status', BorrowStatus::Issued->value)
            ->whereDate('due_at', '<', Carbon::today())
            ->each(function (BorrowTransaction $transaction) use (&$count) {
                $transaction->transitionTo(BorrowStatus::Overdue);
                $transaction->save();
                $this->audit->log('borrow.overdue', $transaction, "{$transaction->reference} is now overdue.");
                $count++;
            });

        return $count;
    }
}
