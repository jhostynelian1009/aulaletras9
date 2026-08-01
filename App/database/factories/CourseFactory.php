<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

class CourseFactory extends Factory
{
    protected $model = Course::class;

    public function definition(): array
    {
        return [
            'name' => 'Noveno de EGB '.fake()->unique()->word(),
            'level' => '9',
            'active' => true,
        ];
    }
}
