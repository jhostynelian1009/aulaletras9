<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\User;

class AcademicPolicy
{
    public function manage(User $authUser): bool
    {
        return $authUser->role === UserRole::ADMIN;
    }
}
