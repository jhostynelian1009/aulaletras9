<?php

namespace App\Policies;

use App\Enums\ActivityStatus;
use App\Enums\UserRole;
use App\Models\Activity;
use App\Models\Enrollment;
use App\Models\QuizAttempt;
use App\Models\User;

class QuizAttemptPolicy
{
    public function view(User $user, QuizAttempt $attempt): bool
    {
        if ($user->role === UserRole::ADMIN || $user->role === UserRole::RECTOR) {
            return true;
        }

        if ($user->role === UserRole::TEACHER) {
            return $attempt->activity->unit->teachingAssignment->teacher_id === $user->id;
        }

        if ($user->role === UserRole::STUDENT) {
            return $attempt->student_id === $user->id;
        }

        return false;
    }

    public function start(User $user, Activity $activity): bool
    {
        if ($user->role !== UserRole::STUDENT) {
            return false;
        }

        if ($activity->status !== ActivityStatus::PUBLISHED) {
            return false;
        }

        return Enrollment::where('student_id', $user->id)
            ->where('parallel_id', $activity->unit->teachingAssignment->parallel_id)
            ->where('status', 'active')
            ->exists();
    }
}
