<?php

namespace App\Policies;

use App\Models\PurchaseRequest;
use App\Models\User;

class PurchaseRequestPolicy
{
    /** The farmer owning the listing may respond to a request. */
    public function respond(User $user, PurchaseRequest $request): bool
    {
        return $user->isFarmer() && $request->listing->user_id === $user->id;
    }

    /** The buyer who created a request may cancel it. */
    public function cancel(User $user, PurchaseRequest $request): bool
    {
        return $user->isBuyer() && $request->buyer_id === $user->id;
    }

    public function view(User $user, PurchaseRequest $request): bool
    {
        return $request->buyer_id === $user->id
            || $request->listing->user_id === $user->id;
    }
}
