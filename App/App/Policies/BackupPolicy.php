<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Backup;
use App\Models\User;

class BackupPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === UserRole::ADMIN;
    }

    public function create(User $user): bool
    {
        return $user->role === UserRole::ADMIN;
    }

    public function download(User $user, Backup $backup): bool
    {
        return $user->role === UserRole::ADMIN;
    }
}
