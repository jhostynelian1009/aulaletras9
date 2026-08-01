<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\Parallel;
use Illuminate\Database\Eloquent\Factories\Factory;

class ParallelFactory extends Factory
{
    protected $model = Parallel::class;

    public function definition(): array
    {
        return [
            'academic_year_id' => AcademicYear::factory(),
            'course_id' => Course::factory(),
            'name' => fake()->randomElement(['A', 'B', 'C']),
            'active' => true,
        ];
    }
}
