<?php

namespace Database\Factories;

use App\Models\Parallel;
use App\Models\Subject;
use App\Models\TeachingAssignment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TeachingAssignmentFactory extends Factory
{
    protected $model = TeachingAssignment::class;

    public function definition(): array
    {
        return [
            'teacher_id' => User::factory()->teacher(),
            'parallel_id' => Parallel::factory(),
            'subject_id' => Subject::factory(),
        ];
    }
}
