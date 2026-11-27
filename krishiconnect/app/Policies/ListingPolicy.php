<?php

namespace App\Policies;

use App\Models\Listing;
use App\Models\User;

class ListingPolicy
{
    /** FR-PROD-02: farmers may modify only their own listings. */
    public function update(User $user, Listing $listing): bool
    {
        return $user->isFarmer() && $listing->user_id === $user->id;
    }

    public function delete(User $user, Listing $listing): bool
    {
        return $this->update($user, $listing);
    }

    /** Anyone may view an active listing; owner and admin may view any status. */
    public function view(?User $user, Listing $listing): bool
    {
        if ($listing->isActive()) {
            return true;
        }

        return $user && ($user->isAdmin() || $listing->user_id === $user->id);
    }

    /** Users may report others' listings only (farmers cannot report their own). */
    public function report(User $user, Listing $listing): bool
    {
        return ! $user->isAdmin() && $listing->user_id !== $user->id;
    }
}
