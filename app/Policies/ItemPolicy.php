<?php

namespace App\Policies;

use App\Models\Item;
use App\Models\User;

class ItemPolicy
{
    public function viewAny(User $user): bool
    {
        return (bool) $user->is_active;
    }

    public function view(User $user, Item $item): bool
    {
        return (bool) $user->is_active;
    }

    public function create(User $user): bool
    {
        return $user->canOperate();
    }

    public function update(User $user, Item $item): bool
    {
        return $user->canOperate();
    }

    public function delete(User $user, Item $item): bool
    {
        return $user->canOperate();
    }
}
