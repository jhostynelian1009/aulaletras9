<?php

namespace Database\Factories;

use App\Enums\SubmissionStatus;
use App\Models\Activity;
use App\Models\AssignmentSubmission;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AssignmentSubmissionFactory extends Factory
{
    protected $model = AssignmentSubmission::class;

    public function definition(): array
    {
        return [
            'activity_id' => Activity::factory(),
            'student_id' => User::factory()->student(),
            'text_answer' => fake()->paragraphs(2, true),
            'file_path' => null,
            'status' => SubmissionStatus::GRADED,
            'score' => 9.00,
            'feedback' => fake()->sentence(),
            'graded_by' => User::factory()->teacher(),
            'submitted_at' => now()->subDay(),
            'graded_at' => now(),
        ];
    }
}
