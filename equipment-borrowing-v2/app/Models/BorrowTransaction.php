<?php

namespace App\Models;

use App\Enums\BorrowStatus;
use App\Exceptions\BorrowingException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BorrowTransaction extends Model
{
    protected $fillable = ['reference', 'borrower_id', 'processed_by', 'status', 'purpose', 'due_at', 'remarks'];

    protected $casts = [
        'status' => BorrowStatus::class,
        'due_at' => 'date',
        'approved_at' => 'datetime',
        'issued_at' => 'datetime',
        'returned_at' => 'datetime',
    ];

    public function borrower(): BelongsTo
    {
        return $this->belongsTo(User::class, 'borrower_id');
    }

    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(BorrowItem::class);
    }

    public function penalties(): HasMany
    {
        return $this->hasMany(Penalty::class);
    }

    /** The only way to change status: invalid jumps are rejected. */
    public function transitionTo(BorrowStatus $to): void
    {
        if (! $this->status->canTransitionTo($to)) {
            throw new BorrowingException("A {$this->status->value} transaction cannot become {$to->value}.");
        }

        $this->status = $to;
    }

    public function totalQuantity(): int
    {
        return (int) $this->items->sum('quantity');
    }

    public function daysLate(): int
    {
        $due = $this->due_at->copy()->startOfDay();
        $today = now()->startOfDay();

        return $today->greaterThan($due) ? (int) $due->diffInDays($today) : 0;
    }
}
