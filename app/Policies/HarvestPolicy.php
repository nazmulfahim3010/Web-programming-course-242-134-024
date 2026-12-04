<?php

namespace App\Policies;

use App\Models\Harvest;
use App\Models\User;

class HarvestPolicy
{
    public function update(User $user, Harvest $harvest): bool
    {
        return $harvest->user_id === $user->id;
    }

    public function delete(User $user, Harvest $harvest): bool
    {
        return $harvest->user_id === $user->id;
    }
}
