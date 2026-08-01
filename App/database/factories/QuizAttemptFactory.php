<?php

namespace Database\Factories;

use App\Enums\QuizAttemptStatus;
use App\Models\Activity;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class QuizAttemptFactory extends Factory
{
    protected $model = QuizAttempt::class;

    public function definition(): array
    {
        return [
            'activity_id' => Activity::factory(),
            'student_id' => User::factory()->student(),
            'number' => 1,
            'status' => QuizAttemptStatus::COMPLETED,
            'score' => 8.50,
            'submitted_at' => now(),
        ];
    }
}
