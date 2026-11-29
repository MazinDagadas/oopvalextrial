<?php

namespace App\Policies;

use App\Models\User;

class EquipmentPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->canManageBorrowing();
    }

    public function update(User $user): bool
    {
        return $user->canManageBorrowing();
    }

    public function delete(User $user): bool
    {
        return $user->isAdmin();
    }
}
