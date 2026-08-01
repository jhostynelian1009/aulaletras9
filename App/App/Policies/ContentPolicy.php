<?php

namespace App\Policies;

use App\Enums\UnitStatus;
use App\Enums\UserRole;
use App\Models\Content;
use App\Models\Enrollment;
use App\Models\User;

class ContentPolicy
{
    public function view(User $user, Content $content): bool
    {
        if ($user->role === UserRole::ADMIN || $user->role === UserRole::RECTOR) {
            return true;
        }

        $unit = $content->unit;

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

    public function create(User $user, Content $content): bool
    {
        return $user->role === UserRole::TEACHER && $content->unit->teachingAssignment->teacher_id === $user->id;
    }

    public function update(User $user, Content $content): bool
    {
        return $user->role === UserRole::TEACHER && $content->unit->teachingAssignment->teacher_id === $user->id;
    }

    public function delete(User $user, Content $content): bool
    {
        return $user->role === UserRole::TEACHER && $content->unit->teachingAssignment->teacher_id === $user->id;
    }
}
