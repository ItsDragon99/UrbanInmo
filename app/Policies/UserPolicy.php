<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isStaff();
    }

    public function view(User $user, User $model): bool
    {
        return $user->is($model) || $user->isStaff();
    }

    public function update(User $user, User $model): bool
    {
        if ($user->is($model) || $user->isAdmin()) {
            return true;
        }

        return $user->isStaff() && ! $model->isAdmin();
    }

    public function changeRole(User $user, User $model): bool
    {
        return $user->isAdmin() && ! $user->is($model);
    }

    public function delete(User $user, User $model): bool
    {
        return $user->isAdmin() && ! $user->is($model);
    }
}
