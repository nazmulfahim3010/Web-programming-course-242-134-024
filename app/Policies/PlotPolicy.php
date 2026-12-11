<?php

namespace App\Policies;

use App\Models\Plot;
use App\Models\User;

class PlotPolicy
{
    /** A farmer can only see and change their own plots. */
    public function view(User $user, Plot $plot): bool
    {
        return $plot->user_id === $user->id;
    }

    public function update(User $user, Plot $plot): bool
    {
        return $plot->user_id === $user->id;
    }

    public function delete(User $user, Plot $plot): bool
    {
        return $plot->user_id === $user->id;
    }
}
