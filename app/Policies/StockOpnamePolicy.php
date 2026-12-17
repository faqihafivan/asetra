<?php

namespace App\Policies;

use App\Models\StockOpname;
use App\Models\User;

class StockOpnamePolicy
{
    public function viewAny(User $user): bool
    {
        return (bool) $user->is_active;
    }

    public function view(User $user, StockOpname $stockOpname): bool
    {
        return (bool) $user->is_active;
    }

    public function create(User $user): bool
    {
        return $user->canOperate();
    }

    public function update(User $user, StockOpname $stockOpname): bool
    {
        return $user->canOperate() && $stockOpname->status !== 'finalized';
    }
}
