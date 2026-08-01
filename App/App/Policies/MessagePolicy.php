<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Enrollment;
use App\Models\Message;
use App\Models\TeachingAssignment;
use App\Models\User;

class MessagePolicy
{
    public function view(User $user, Message $message): bool
    {
        return $user->id === $message->sender_id || $user->id === $message->recipient_id;
    }

    public function send(User $user, User $recipient): bool
    {
        if (! $recipient->active) {
            return false;
        }

        if ($user->role === UserRole::ADMIN || $user->role === UserRole::RECTOR) {
            return true;
        }

        if ($user->role === UserRole::STUDENT) {
            if ($recipient->role !== UserRole::TEACHER) {
                return false;
            }

            $studentParallelIds = Enrollment::where('student_id', $user->id)
                ->where('status', 'active')
                ->pluck('parallel_id');

            return TeachingAssignment::where('teacher_id', $recipient->id)
                ->whereIn('parallel_id', $studentParallelIds)
                ->exists();
        }

        if ($user->role === UserRole::TEACHER) {
            if ($recipient->role !== UserRole::STUDENT) {
                return false;
            }

            $teacherParallelIds = TeachingAssignment::where('teacher_id', $user->id)
                ->pluck('parallel_id');

            return Enrollment::where('student_id', $recipient->id)
                ->whereIn('parallel_id', $teacherParallelIds)
                ->where('status', 'active')
                ->exists();
        }

        return false;
    }
}
