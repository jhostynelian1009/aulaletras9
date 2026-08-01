<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\User;

class UserPolicy
{
    public function viewAny(User $authUser): bool
    {
        return $authUser->role === UserRole::ADMIN;
    }

    public function create(User $authUser): bool
    {
        return $authUser->role === UserRole::ADMIN;
    }

    public function update(User $authUser, User $model): bool
    {
        return $authUser->role === UserRole::ADMIN || $authUser->id === $model->id;
    }

    public function deactivate(User $authUser, User $model): bool
    {
        if ($authUser->role !== UserRole::ADMIN) {
            return false;
        }

        // Cannot deactivate sole active admin
        if ($model->role === UserRole::ADMIN && $model->active) {
            $activeAdminCount = User::where('role', UserRole::ADMIN->value)
                ->where('active', true)
                ->count();

            if ($activeAdminCount <= 1) {
                return false;
            }
        }

        return true;
    }
}
