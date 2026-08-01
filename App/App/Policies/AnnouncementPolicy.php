<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Announcement;
use App\Models\Enrollment;
use App\Models\TeachingAssignment;
use App\Models\User;

class AnnouncementPolicy
{
    public function view(User $user, Announcement $announcement): bool
    {
        if ($user->role === UserRole::ADMIN || $user->role === UserRole::RECTOR) {
            return true;
        }

        $now = now();

        if ($user->role === UserRole::TEACHER) {
            if ($announcement->parallel_id === null) {
                return true;
            }

            return TeachingAssignment::where('teacher_id', $user->id)
                ->where('parallel_id', $announcement->parallel_id)
                ->exists();
        }

        if ($user->role === UserRole::STUDENT) {
            // Must be published and not expired
            if ($announcement->published_at && $now->lt($announcement->published_at)) {
                return false;
            }
            if ($announcement->expires_at && $now->gt($announcement->expires_at)) {
                return false;
            }

            // Global or assigned parallel
            if ($announcement->parallel_id === null) {
                return true;
            }

            return Enrollment::where('student_id', $user->id)
                ->where('parallel_id', $announcement->parallel_id)
                ->where('status', 'active')
                ->exists();
        }

        return false;
    }

    public function create(User $user, ?int $parallelId): bool
    {
        if ($user->role === UserRole::ADMIN || $user->role === UserRole::RECTOR) {
            return true;
        }

        if ($user->role === UserRole::TEACHER) {
            if ($parallelId === null) {
                return false; // Teacher cannot publish global announcements
            }

            return TeachingAssignment::where('teacher_id', $user->id)
                ->where('parallel_id', $parallelId)
                ->exists();
        }

        return false;
    }

    public function delete(User $user, Announcement $announcement): bool
    {
        if ($user->role === UserRole::ADMIN || $user->role === UserRole::RECTOR) {
            return true;
        }

        return $user->role === UserRole::TEACHER && $announcement->author_id === $user->id;
    }
}
