<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Enrollment;
use App\Models\Forum;
use App\Models\User;

class ForumPolicy
{
    public function view(User $user, Forum $forum): bool
    {
        if ($user->role === UserRole::ADMIN || $user->role === UserRole::RECTOR) {
            return true;
        }

        $unit = $forum->unit;

        if ($user->role === UserRole::TEACHER) {
            return $unit->teachingAssignment->teacher_id === $user->id;
        }

        if ($user->role === UserRole::STUDENT) {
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

    public function post(User $user, Forum $forum): bool
    {
        if ($user->role === UserRole::ADMIN || $user->role === UserRole::RECTOR) {
            return true;
        }

        $unit = $forum->unit;

        if ($user->role === UserRole::TEACHER) {
            return $unit->teachingAssignment->teacher_id === $user->id;
        }

        if ($user->role === UserRole::STUDENT) {
            if ($forum->locked) {
                return false; // Students cannot post in locked forums
            }

            return Enrollment::where('student_id', $user->id)
                ->where('parallel_id', $unit->teachingAssignment->parallel_id)
                ->where('status', 'active')
                ->exists();
        }

        return false;
    }

    public function manage(User $user, Forum $forum): bool
    {
        return $user->role === UserRole::TEACHER && $forum->unit->teachingAssignment->teacher_id === $user->id;
    }
}
