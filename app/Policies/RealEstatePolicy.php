<?php

namespace App\Policies;

use App\Models\RealEstate;
use App\Models\User;

class RealEstatePolicy
{
    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, RealEstate $realEstate): bool
    {
        return $user->id === $realEstate->user_id || $user->isStaff();
    }

    public function delete(User $user, RealEstate $realEstate): bool
    {
        return $this->update($user, $realEstate);
    }
}
