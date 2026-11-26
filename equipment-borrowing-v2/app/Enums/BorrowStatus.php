<?php

namespace App\Enums;

/**
 * Lifecycle of a borrow transaction. The allowed state transitions live here so
 * that no controller or service can skip a step.
 *
 * pending -> approved -> issued -> returned
 *                          \-> overdue -> returned
 * pending -> rejected | cancelled      approved -> cancelled
 */
enum BorrowStatus: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Issued = 'issued';
    case Overdue = 'overdue';
    case Returned = 'returned';
    case Rejected = 'rejected';
    case Cancelled = 'cancelled';

    /** @return list<self> */
    public function allowedTransitions(): array
    {
        return match ($this) {
            self::Pending => [self::Approved, self::Rejected, self::Cancelled],
            self::Approved => [self::Issued, self::Cancelled],
            self::Issued => [self::Returned, self::Overdue],
            self::Overdue => [self::Returned],
            default => [],
        };
    }

    public function canTransitionTo(self $to): bool
    {
        return in_array($to, $this->allowedTransitions(), true);
    }

    /** Statuses that still count against a borrower's limit. */
    public static function openValues(): array
    {
        return [self::Pending->value, self::Approved->value, self::Issued->value, self::Overdue->value];
    }

    public function label(): string
    {
        return ucfirst($this->value);
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Pending => 'bg-amber-100 text-amber-900',
            self::Approved => 'bg-sky-100 text-sky-900',
            self::Issued => 'bg-teal-100 text-teal-900',
            self::Overdue => 'bg-red-100 text-red-900',
            self::Returned => 'bg-emerald-100 text-emerald-900',
            self::Rejected, self::Cancelled => 'bg-stone-200 text-stone-700',
        };
    }
}
