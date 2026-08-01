<?php

namespace App\Policies;

use App\Enums\ActivityStatus;
use App\Enums\UserRole;
use App\Models\Activity;
use App\Models\AssignmentSubmission;
use App\Models\Enrollment;
use App\Models\User;

class AssignmentSubmissionPolicy
{
    public function view(User $user, AssignmentSubmission $submission): bool
    {
        if ($user->role === UserRole::ADMIN || $user->role === UserRole::RECTOR) {
            return true;
        }

        if ($user->role === UserRole::TEACHER) {
            return $submission->activity->unit->teachingAssignment->teacher_id === $user->id;
        }

        if ($user->role === UserRole::STUDENT) {
            return $submission->student_id === $user->id;
        }

        return false;
    }

    public function submit(User $user, Activity $activity): bool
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

    public function grade(User $user, AssignmentSubmission $submission): bool
    {
        if ($user->role !== UserRole::TEACHER) {
            return false; // Admin and Rector CANNOT perform teacher grading
        }

        return $submission->activity->unit->teachingAssignment->teacher_id === $user->id;
    }
}
