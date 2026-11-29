<?php

namespace App\Services;

use App\Domain\Penalties\PenaltyCalculator;
use App\Models\BorrowTransaction;
use App\Models\Penalty;
use App\Models\User;

class PenaltyService
{
    public function __construct(private readonly AuditLogger $audit)
    {
    }

    /** Persist a penalty from any calculator; zero amounts are ignored. */
    public function record(BorrowTransaction $transaction, PenaltyCalculator $calculator): ?Penalty
    {
        $amount = $calculator->amount();
        if ($amount <= 0) {
            return null;
        }

        $penalty = $transaction->penalties()->create([
            'type' => $calculator->type(),
            'amount' => $amount,
            'reason' => $calculator->reason(),
        ]);

        $this->audit->log('penalty.created', $penalty, "Penalty of ₱{$amount} on {$transaction->reference}: {$penalty->reason}");

        return $penalty;
    }

    public function markPaid(Penalty $penalty): void
    {
        $penalty->forceFill(['is_paid' => true, 'paid_at' => now()])->save();
        $this->audit->log('penalty.paid', $penalty, "Penalty #{$penalty->id} marked as paid (₱{$penalty->amount}).");
    }

    public function unpaidTotal(User $user): float
    {
        return (float) Penalty::where('is_paid', false)
            ->whereHas('transaction', fn ($q) => $q->where('borrower_id', $user->id))
            ->sum('amount');
    }

    public function hasUnpaid(User $user): bool
    {
        return $this->unpaidTotal($user) > 0;
    }
}
