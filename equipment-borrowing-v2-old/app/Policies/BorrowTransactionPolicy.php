<?php

namespace App\Policies;

use App\Models\BorrowTransaction;
use App\Models\User;

class BorrowTransactionPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, BorrowTransaction $transaction): bool
    {
        return $user->canManageBorrowing() || $transaction->borrower_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isActive();
    }

    public function approve(User $user, BorrowTransaction $transaction): bool
    {
        return $user->canManageBorrowing();
    }

    public function reject(User $user, BorrowTransaction $transaction): bool
    {
        return $user->canManageBorrowing();
    }

    public function issue(User $user, BorrowTransaction $transaction): bool
    {
        return $user->canManageBorrowing();
    }

    public function processReturn(User $user, BorrowTransaction $transaction): bool
    {
        return $user->canManageBorrowing();
    }

    public function cancel(User $user, BorrowTransaction $transaction): bool
    {
        return $user->canManageBorrowing() || $transaction->borrower_id === $user->id;
    }

    public function managePenalties(User $user, BorrowTransaction $transaction): bool
    {
        return $user->canManageBorrowing();
    }

    public function viewReports(User $user): bool
    {
        return $user->canManageBorrowing();
    }
}
