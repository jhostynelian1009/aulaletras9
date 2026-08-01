<?php

namespace Database\Factories;

use App\Enums\EnrollmentStatus;
use App\Models\Enrollment;
use App\Models\Parallel;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class EnrollmentFactory extends Factory
{
    protected $model = Enrollment::class;

    public function definition(): array
    {
        return [
            'student_id' => User::factory()->student(),
            'parallel_id' => Parallel::factory(),
            'status' => EnrollmentStatus::ACTIVE,
            'enrolled_at' => now(),
        ];
    }
}
