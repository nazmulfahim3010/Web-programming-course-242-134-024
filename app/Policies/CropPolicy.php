<?php

namespace App\Policies;

use App\Models\Crop;
use App\Models\User;

class CropPolicy
{
    public function view(User $user, Crop $crop): bool
    {
        return $crop->user_id === $user->id;
    }

    public function update(User $user, Crop $crop): bool
    {
        return $crop->user_id === $user->id;
    }

    public function delete(User $user, Crop $crop): bool
    {
        return $crop->user_id === $user->id;
    }
}
