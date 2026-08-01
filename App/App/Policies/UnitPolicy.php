<?php

namespace App\Policies;

use App\Enums\UnitStatus;
use App\Enums\UserRole;
use App\Models\Enrollment;
use App\Models\Unit;
use App\Models\User;

class UnitPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Unit $unit): bool
    {
        if ($user->role === UserRole::ADMIN || $user->role === UserRole::RECTOR) {
            return true;
        }

        if ($user->role === UserRole::TEACHER) {
            return $unit->teachingAssignment->teacher_id === $user->id;
        }

        if ($user->role === UserRole::STUDENT) {
            if ($unit->status !== UnitStatus::PUBLISHED) {
                return false;
            }

            return Enrollment::where('student_id', $user->id)
                ->where('parallel_id', $unit->teachingAssignment->parallel_id)
                ->where('status', 'active')
                ->exists();
        }

        return false;
    }

    public function create(User $user, int $teachingAssignmentTeacherId): bool
    {
        return $user->role === UserRole::TEACHER && $user->id === $teachingAssignmentTeacherId;
    }

    public function update(User $user, Unit $unit): bool
    {
        return $user->role === UserRole::TEACHER && $unit->teachingAssignment->teacher_id === $user->id;
    }

    public function delete(User $user, Unit $unit): bool
    {
        return $user->role === UserRole::TEACHER && $unit->teachingAssignment->teacher_id === $user->id;
    }
}
