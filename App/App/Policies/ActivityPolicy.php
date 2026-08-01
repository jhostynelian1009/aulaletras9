<?php

namespace App\Policies;

use App\Enums\ActivityStatus;
use App\Enums\UserRole;
use App\Models\Activity;
use App\Models\Enrollment;
use App\Models\User;

class ActivityPolicy
{
    public function view(User $user, Activity $activity): bool
    {
        if ($user->role === UserRole::ADMIN || $user->role === UserRole::RECTOR) {
            return true;
        }

        $unit = $activity->unit;

        if ($user->role === UserRole::TEACHER) {
            return $unit->teachingAssignment->teacher_id === $user->id;
        }

        if ($user->role === UserRole::STUDENT) {
            if ($activity->status === ActivityStatus::DRAFT) {
                return false;
            }

            return Enrollment::where('student_id', $user->id)
                ->where('parallel_id', $unit->teachingAssignment->parallel_id)
                ->where('status', 'active')
                ->exists();
        }

        return false;
    }

    public function create(User $user, int $unitTeacherId): bool
    {
        return $user->role === UserRole::TEACHER && $user->id === $unitTeacherId;
    }

    public function update(User $user, Activity $activity): bool
    {
        return $user->role === UserRole::TEACHER && $activity->unit->teachingAssignment->teacher_id === $user->id;
    }

    public function delete(User $user, Activity $activity): bool
    {
        return $user->role === UserRole::TEACHER && $activity->unit->teachingAssignment->teacher_id === $user->id;
    }
}
