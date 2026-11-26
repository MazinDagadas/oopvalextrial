<?php

namespace App\Models\Concerns;

use App\Enums\BorrowerType;
use App\Enums\UserRole;
use App\Models\BorrowTransaction;
use App\Models\Penalty;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

/**
 * Add `use HasBorrowingProfile;` to App\Models\User. Eloquent calls
 * initializeHasBorrowingProfile() automatically, so nothing else must change.
 */
trait HasBorrowingProfile
{
    public function initializeHasBorrowingProfile(): void
    {
        $this->mergeFillable(['role', 'borrower_type', 'phone', 'is_active']);
        $this->mergeCasts([
            'role' => UserRole::class,
            'borrower_type' => BorrowerType::class,
            'is_active' => 'boolean',
        ]);
    }

    public function roleOrDefault(): UserRole
    {
        return $this->role ?? UserRole::Borrower;
    }

    public function isAdmin(): bool
    {
        return $this->roleOrDefault() === UserRole::Admin;
    }

    /** Admins and staff can approve, issue and receive equipment. */
    public function canManageBorrowing(): bool
    {
        return in_array($this->roleOrDefault(), [UserRole::Admin, UserRole::Staff], true);
    }

    public function isActive(): bool
    {
        return $this->is_active ?? true;
    }

    public function borrowTransactions(): HasMany
    {
        return $this->hasMany(BorrowTransaction::class, 'borrower_id');
    }

    public function penalties(): HasManyThrough
    {
        return $this->hasManyThrough(Penalty::class, BorrowTransaction::class, 'borrower_id');
    }
}
