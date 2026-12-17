<?php

namespace App\Policies;

use App\Models\AssetUnit;
use App\Models\User;

class AssetUnitPolicy
{
    public function viewAny(User $user): bool
    {
        return (bool) $user->is_active;
    }

    public function view(User $user, AssetUnit $assetUnit): bool
    {
        return (bool) $user->is_active;
    }

    public function updateCondition(User $user, AssetUnit $assetUnit): bool
    {
        return $user->canOperate();
    }
}
